<?php

declare(strict_types=1);

namespace Phil\RedirectsBundle\Infrastructure\EasyAdmin;

use EasyCorp\Bundle\EasyAdminBundle\Config\Menu\ControllerMenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Context\AdminContextInterface;
use Phil\RedirectsBundle\Infrastructure\Http\NotFoundAdminController;
use Phil\RedirectsBundle\Infrastructure\Http\RedirectAdminController;
use Phil\RedirectsBundle\Infrastructure\Http\TransferAdminController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Translation\TranslatableMessage;

/**
 * The administration of the redirects inside an EasyAdmin back office. When EasyAdminBundle is registered, the bundle
 * grafts its three controllers on every dashboard through `#[AdminRoute]`: the same pages, roles and forms, rendered in
 * the dashboard's layout, under routes EasyAdmin names after the dashboard's — `admin_redirects_list` under a dashboard
 * whose route is `admin`. The dashboard's menu links to them:
 *
 *     public function configureMenuItems(): iterable
 *     {
 *         yield MenuItem::section('Redirects');
 *         yield from RedirectsAdmin::menuItems();
 *     }
 */
final class RedirectsAdmin
{
    /** The request attribute EasyAdmin keeps its context in, on the routes of a dashboard. */
    public const string CONTEXT_ATTRIBUTE = 'easyadmin_context';

    /** The layout of the pages in a back office: EasyAdmin's content page, its main block filled. */
    public const string LAYOUT = '@PhilRedirects/easyadmin/layout.html.twig';

    /** The bundle's route of each page, by the part of its name that `#[AdminRoute]` adds after the dashboard's. */
    public const array ROUTES = [
        'list' => [RedirectAdminController::LIST_ROUTE, '_redirects_list'],
        'create' => [RedirectAdminController::CREATE_ROUTE, '_redirects_create'],
        'edit' => [RedirectAdminController::EDIT_ROUTE, '_redirects_edit'],
        'toggle' => [RedirectAdminController::TOGGLE_ROUTE, '_redirects_toggle'],
        'delete' => [RedirectAdminController::DELETE_ROUTE, '_redirects_delete'],
        'not_found' => [NotFoundAdminController::LIST_ROUTE, '_redirects_not_found_list'],
        'not_found_delete' => [NotFoundAdminController::DELETE_ROUTE, '_redirects_not_found_delete'],
        'import' => [TransferAdminController::IMPORT_ROUTE, '_redirects_import'],
        'export' => [TransferAdminController::EXPORT_ROUTE, '_redirects_export'],
    ];

    private function __construct()
    {
    }

    /**
     * The links to the list of redirects, the 404 log and the import, on the dashboard that renders the menu, labelled
     * in the `phil_redirects` domain.
     *
     * @return list<ControllerMenuItem>
     */
    public static function menuItems(): array
    {
        return [
            MenuItem::linkTo(RedirectAdminController::class, new TranslatableMessage('menu.redirects', [], 'phil_redirects'), 'fa fa-route')->setAction('list'),
            MenuItem::linkTo(NotFoundAdminController::class, new TranslatableMessage('menu.not_found', [], 'phil_redirects'), 'fa fa-circle-question')->setAction('list'),
            MenuItem::linkTo(TransferAdminController::class, new TranslatableMessage('menu.import', [], 'phil_redirects'), 'fa fa-file-import')->setAction('import'),
        ];
    }

    /**
     * The route of the dashboard the request was routed through, or `null` outside a back office.
     */
    public static function dashboardRoute(Request $request): ?string
    {
        $context = $request->attributes->get(self::CONTEXT_ATTRIBUTE);

        return $context instanceof AdminContextInterface ? $context->getDashboardRouteName() : null;
    }

    /**
     * The route of each page for the request: the bundle's, or those of the dashboard it came through.
     *
     * @return array<key-of<self::ROUTES>, string>
     */
    public static function routes(Request $request): array
    {
        $dashboard = self::dashboardRoute($request);

        return array_map(
            static fn (array $route): string => null === $dashboard ? $route[0] : $dashboard.$route[1],
            self::ROUTES,
        );
    }
}
