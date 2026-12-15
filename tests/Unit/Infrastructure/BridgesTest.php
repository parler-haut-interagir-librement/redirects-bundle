<?php

declare(strict_types=1);

namespace Phil\RedirectsBundle\Tests\Unit\Infrastructure;

use EasyCorp\Bundle\EasyAdminBundle\Config\Menu\ControllerMenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\Option\EA;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Context\AdminContextInterface;
use Phil\RedirectsBundle\Application\NotFoundHit;
use Phil\RedirectsBundle\Infrastructure\BotDetection\RobotVerdictFilter;
use Phil\RedirectsBundle\Infrastructure\EasyAdmin\RedirectsAdmin;
use Phil\RedirectsBundle\Infrastructure\Http\NotFoundAdminController;
use Phil\RedirectsBundle\Infrastructure\Http\RedirectAdminController;
use Phil\RedirectsBundle\Infrastructure\Http\TransferAdminController;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use stdClass;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Translation\TranslatableMessage;

#[CoversClass(RedirectsAdmin::class)]
#[CoversClass(RobotVerdictFilter::class)]
final class BridgesTest extends TestCase
{
    public function testTheMenuOfAnEasyAdminDashboard(): void
    {
        $items = array_map(static fn (ControllerMenuItem $item): array => [
            $item->getAsDto()->getLabel() instanceof TranslatableMessage ? $item->getAsDto()->getLabel()->getMessage() : '',
            $item->getAsDto()->getLabel() instanceof TranslatableMessage ? $item->getAsDto()->getLabel()->getDomain() : '',
            $item->getAsDto()->getIcon(),
            $item->getAsDto()->getRouteParameters()[EA::CRUD_CONTROLLER_FQCN] ?? null,
            $item->getAsDto()->getRouteParameters()[EA::CRUD_ACTION] ?? null,
        ], RedirectsAdmin::menuItems());

        self::assertSame([
            ['menu.redirects', 'phil_redirects', 'fa fa-route', RedirectAdminController::class, 'list'],
            ['menu.not_found', 'phil_redirects', 'fa fa-circle-question', NotFoundAdminController::class, 'list'],
            ['menu.import', 'phil_redirects', 'fa fa-file-import', TransferAdminController::class, 'import'],
        ], $items);
    }

    public function testOutsideADashboardTheBundlesRoutesAreUsed(): void
    {
        $request = new Request();
        $request->attributes->set(RedirectsAdmin::CONTEXT_ATTRIBUTE, new stdClass());

        self::assertNull(RedirectsAdmin::dashboardRoute($request), 'only an admin context names a dashboard');
        self::assertSame([
            'list' => 'phil_redirects_admin_list',
            'create' => 'phil_redirects_admin_create',
            'edit' => 'phil_redirects_admin_edit',
            'toggle' => 'phil_redirects_admin_toggle',
            'delete' => 'phil_redirects_admin_delete',
            'not_found' => 'phil_redirects_admin_not_found',
            'not_found_delete' => 'phil_redirects_admin_not_found_delete',
            'import' => 'phil_redirects_admin_import',
            'export' => 'phil_redirects_admin_export',
        ], RedirectsAdmin::routes($request));
    }

    public function testOnADashboardItsRoutesAreUsed(): void
    {
        $context = self::createStub(AdminContextInterface::class);
        $context->method('getDashboardRouteName')->willReturn('back_office');
        $request = new Request();
        $request->attributes->set(RedirectsAdmin::CONTEXT_ATTRIBUTE, $context);

        self::assertSame('back_office', RedirectsAdmin::dashboardRoute($request));
        self::assertSame([
            'list' => 'back_office_redirects_list',
            'create' => 'back_office_redirects_create',
            'edit' => 'back_office_redirects_edit',
            'toggle' => 'back_office_redirects_toggle',
            'delete' => 'back_office_redirects_delete',
            'not_found' => 'back_office_redirects_not_found_list',
            'not_found_delete' => 'back_office_redirects_not_found_delete',
            'import' => 'back_office_redirects_import',
            'export' => 'back_office_redirects_export',
        ], RedirectsAdmin::routes($request));
    }

    public function testTheRobotVerdictIsReadStrictly(): void
    {
        $filter = new RobotVerdictFilter();

        self::assertTrue($filter->ignores(new NotFoundHit('h', '/', verdict: 'robot')));
        self::assertFalse($filter->ignores(new NotFoundHit('h', '/', verdict: 'human')));
        self::assertFalse($filter->ignores(new NotFoundHit('h', '/', verdict: 'Robot')));
        self::assertFalse($filter->ignores(new NotFoundHit('h', '/')));
    }
}
