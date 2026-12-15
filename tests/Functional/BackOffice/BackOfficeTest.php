<?php

declare(strict_types=1);

namespace Phil\RedirectsBundle\Tests\Functional\BackOffice;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Schema\Schema;
use Override;
use Phil\RedirectsBundle\Infrastructure\Doctrine\RedirectTables;
use PHPUnit\Framework\Attributes\CoversNothing;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Routing\RouterInterface;

/**
 * The administration grafted on an EasyAdmin dashboard, followed as an editor uses it: the menu's links, a path of the
 * 404 log turned into a redirect, the redirect disabled then deleted, the import and the export, every link and
 * redirection staying on the dashboard's routes.
 */
#[CoversNothing]
final class BackOfficeTest extends WebTestCase
{
    private const array EDITOR = ['HTTP_X_ROLES' => 'ROLE_EDITOR', 'HTTP_USER_AGENT' => 'Mozilla/5.0 (Macintosh) Firefox/140.0'];

    private KernelBrowser $client;

    #[Override]
    protected static function getKernelClass(): string
    {
        return BackOfficeKernel::class;
    }

    #[Override]
    protected function setUp(): void
    {
        $this->client = self::createClient();
        $this->client->disableReboot();

        $connection = $this->connection();
        $schemaManager = $connection->createSchemaManager();

        foreach ([RedirectTables::REDIRECTS, RedirectTables::NOT_FOUND] as $table) {
            if ($schemaManager->tablesExist([$table])) {
                $schemaManager->dropTable($table);
            }
        }

        foreach (RedirectTables::configure(Schema::editor()->create())->toSql($connection->getDatabasePlatform()) as $sql) {
            $connection->executeStatement($sql);
        }
    }

    public function testThePagesAreGraftedOnTheDashboard(): void
    {
        $router = self::getContainer()->get('router');
        self::assertInstanceOf(RouterInterface::class, $router);
        $routes = $router->getRouteCollection();

        self::assertSame('/admin/redirects', $router->generate('admin_redirects_list'));
        self::assertSame('/admin/redirects/new', $router->generate('admin_redirects_create'));
        self::assertSame('/admin/redirects/7/edit', $router->generate('admin_redirects_edit', ['id' => 7]));
        self::assertSame('/admin/redirects/7/toggle', $router->generate('admin_redirects_toggle', ['id' => 7]));
        self::assertSame('/admin/redirects/7/delete', $router->generate('admin_redirects_delete', ['id' => 7]));
        self::assertSame('/admin/redirects/not-found', $router->generate('admin_redirects_not_found_list'));
        self::assertSame('/admin/redirects/not-found/7/delete', $router->generate('admin_redirects_not_found_delete', ['id' => 7]));
        self::assertSame('/admin/redirects/import', $router->generate('admin_redirects_import'));
        self::assertSame('/admin/redirects/export', $router->generate('admin_redirects_export'));
        self::assertSame(['POST'], $routes->get('admin_redirects_toggle')?->getMethods());
        self::assertSame(['GET', 'POST'], $routes->get('admin_redirects_edit')?->getMethods());
        self::assertSame('[1-9]\d{0,9}', $routes->get('admin_redirects_not_found_delete')?->getRequirement('id'));
        self::assertNull($routes->get('phil_redirects_admin_list'), 'the application imports the routes of the bundle only if it wants them');
    }

    public function testAnEditorRedirectsAPathOfThe404LogInTheBackOffice(): void
    {
        $this->client->setServerParameters(self::EDITOR);
        $this->client->request('GET', '/old-page');
        self::assertResponseStatusCodeSame(404);

        $log = $this->client->request('GET', '/admin/redirects/not-found');
        self::assertResponseIsSuccessful();
        self::assertSame('Paths not found', $log->filter('title')->text());
        self::assertSame('Paths not found', $log->filter('#main h1')->text(), 'the page fills the main block of the dashboard');
        self::assertCount(0, $log->filter('.content-header'), 'the page keeps its own heading');
        self::assertCount(1, $log->filter('.ea-sidebar-group-items a[href$="/admin/redirects"]:contains("Redirects")'), 'the menu of the dashboard links to the redirects');
        self::assertCount(1, $log->filter('.ea-sidebar-group-items a[href$="/admin/redirects/not-found"]:contains("404 log")'));
        self::assertCount(1, $log->filter('.ea-sidebar-group-items a[href$="/admin/redirects/import"]:contains("Import")'));
        self::assertCount(1, $log->filter('#main nav a[href="/admin/redirects/export"]'), 'the links of the pages stay on the dashboard');

        $form = $this->client->click($log->filter('#main a:contains("Create a redirect")')->link());
        self::assertResponseIsSuccessful();
        self::assertSame('/old-page', $form->filter('#phil-redirects-source')->attr('value'));

        $this->client->submit($form->filter('#main form[method="post"]')->form(['target' => '/page/new']));
        self::assertResponseRedirects('/admin/redirects?done=created', 303);
        self::assertSame(0, $this->rows('SELECT COUNT(*) FROM phil_redirect_not_found'), 'the path leaves the log once redirected');

        $list = $this->client->followRedirect();
        self::assertSame('The redirect was created.', $list->filter('#main [role="status"]')->text());

        $this->client->submit($list->filter('#main form[action$="/toggle"]')->form());
        self::assertResponseRedirects('/admin/redirects?done=disabled', 303);

        $list = $this->client->followRedirect();
        $this->client->submit($list->filter('#main form[action$="/delete"]')->form());
        self::assertResponseRedirects('/admin/redirects?done=deleted', 303);
        self::assertSame(0, $this->rows('SELECT COUNT(*) FROM phil_redirect'));
    }

    public function testAPathIsRemovedFromTheLogOfTheDashboard(): void
    {
        $this->client->setServerParameters(self::EDITOR);
        $this->client->request('GET', '/gone-page');

        $log = $this->client->request('GET', '/admin/redirects/not-found');

        $this->client->submit($log->filter('#main form[action$="/delete"]')->form());

        self::assertResponseRedirects('/admin/redirects/not-found?done=deleted', 303);
        self::assertSame(0, $this->rows('SELECT COUNT(*) FROM phil_redirect_not_found'));
    }

    public function testTheCsvIsImportedAndExportedInTheBackOffice(): void
    {
        $this->client->setServerParameters(self::EDITOR);
        $file = tempnam(sys_get_temp_dir(), 'redirects');
        self::assertIsString($file);
        file_put_contents($file, "source,target\n/old,/new\n");

        $import = $this->client->request('GET', '/admin/redirects/import');
        self::assertResponseIsSuccessful();
        $this->client->submit($import->filter('#main form')->form(['dry_run' => false, 'file' => $file]));
        self::assertResponseIsSuccessful();
        self::assertSame(1, $this->rows('SELECT COUNT(*) FROM phil_redirect'));

        $this->client->request('GET', '/admin/redirects/export');
        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('Content-Type', 'text/csv; charset=UTF-8');
        self::assertStringContainsString('/old', $this->client->getInternalResponse()->getContent());
        unlink($file);
    }

    public function testThePagesStillNeedTheRole(): void
    {
        $this->client->request('GET', '/admin/redirects', server: ['HTTP_X_ROLES' => 'ROLE_USER']);

        self::assertResponseStatusCodeSame(403);
    }

    private function connection(): Connection
    {
        $connection = self::getContainer()->get('doctrine.dbal.default_connection');
        self::assertInstanceOf(Connection::class, $connection);

        return $connection;
    }

    private function rows(string $sql): int
    {
        $count = $this->connection()->fetchOne($sql);
        self::assertIsNumeric($count);

        return (int) $count;
    }
}
