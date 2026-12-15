<?php

declare(strict_types=1);

namespace Phil\RedirectsBundle\Tests\Functional\BackOffice;

use Override;
use Phil\RedirectsBundle\Tests\Unit\Fixture\ArrayTokenStorage;
use Psr\Log\NullLogger;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;
use Symfony\Component\Security\Csrf\CsrfTokenManager;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

/**
 * An EasyAdmin back office as small as the administration needs: FrameworkBundle, SecurityBundle with an open firewall,
 * TwigBundle with the Twig components and extras EasyAdmin's layout uses, DoctrineBundle on an SQLite file, EasyAdmin
 * with the dashboard `Dashboard` under `/admin`, and the bundle with its administration on. The bundle's own routes are
 * not imported. The roles come from `X-Roles`, and the CSRF tokens are kept in memory.
 */
final class BackOfficeKernel extends Kernel
{
    use MicroKernelTrait;

    #[Override]
    public function getProjectDir(): string
    {
        return __DIR__;
    }

    #[Override]
    public function getCacheDir(): string
    {
        return $this->root().'/cache';
    }

    #[Override]
    public function getShareDir(): string
    {
        return $this->root().'/share';
    }

    #[Override]
    public function getLogDir(): string
    {
        return $this->root().'/log';
    }

    private function root(): string
    {
        return sys_get_temp_dir().'/phil-redirects-bundle-test/'.hash('xxh128', __DIR__);
    }

    private function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'secret' => 'a test secret of sixteen bytes',
            'test' => true,
            'http_method_override' => false,
            'handle_all_throwables' => true,
            'php_errors' => ['log' => true],
            'default_locale' => 'en',
            'translator' => ['fallbacks' => ['en']],
        ]);
        $container->extension('security', [
            'firewalls' => ['main' => ['security' => false]],
        ]);
        $container->extension('twig', ['strict_variables' => true]);
        $container->extension('twig_component', ['anonymous_template_directory' => 'components']);
        $container->extension('doctrine', ['dbal' => ['url' => 'sqlite:///%kernel.cache_dir%/redirects.sqlite'], 'orm' => []]);

        $services = $container->services();
        $services->set('logger', NullLogger::class);
        $services->set('security.authorization_checker', BackOfficeChecker::class)->args([service('request_stack')])->public();
        $services->set(ArrayTokenStorage::class);
        $services->set('security.csrf.token_manager', CsrfTokenManager::class)->args([null, service(ArrayTokenStorage::class)])->public();
        $services->set(Dashboard::class)->autowire()->autoconfigure();

        $container->extension('phil_redirects', [
            'allow_localhost' => true,
            'admin' => ['enabled' => true, 'role' => 'ROLE_EDITOR'],
        ]);
    }

    private function configureRoutes(RoutingConfigurator $routes): void
    {
        $routes->import('.', 'easyadmin.routes');
    }
}
