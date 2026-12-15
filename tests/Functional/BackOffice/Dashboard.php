<?php

declare(strict_types=1);

namespace Phil\RedirectsBundle\Tests\Functional\BackOffice;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Override;
use Phil\RedirectsBundle\Infrastructure\EasyAdmin\RedirectsAdmin;

/**
 * The back office of the tests: its menu holds the links to the redirects.
 */
#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
final class Dashboard extends AbstractDashboardController
{
    #[Override]
    public function configureMenuItems(): iterable
    {
        yield from RedirectsAdmin::menuItems();
    }
}
