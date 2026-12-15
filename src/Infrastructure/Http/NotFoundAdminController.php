<?php

declare(strict_types=1);

namespace Phil\RedirectsBundle\Infrastructure\Http;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use Phil\RedirectsBundle\Domain\Contract\NotFoundLogRepository;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

/**
 * The 404 log in the administration: the paths not found, the most requested first, each with the button that opens
 * the form of a redirect filled in from it, and the one that removes it from the log. Grafted on the dashboards of
 * EasyAdmin as the redirects are ({@see RedirectAdminController}).
 */
#[AdminRoute(path: '/redirects/not-found', name: 'redirects_not_found')]
final readonly class NotFoundAdminController
{
    public const string LIST_ROUTE = 'phil_redirects_admin_not_found';

    public const string DELETE_ROUTE = 'phil_redirects_admin_not_found_delete';

    public function __construct(
        private AdminGuard $guard,
        private NotFoundLogRepository $log,
    ) {
    }

    #[AdminRoute(path: '/', name: 'list', options: ['methods' => ['GET']])]
    public function list(Request $request, #[MapQueryString(serializationContext: [AbstractNormalizer::SKIP_INVALID_ATTRIBUTES => true])] PageQuery $query): Response
    {
        $this->guard->denyUnlessGranted();
        $search = $this->guard->search($request);
        $page = $query->page;

        return $this->guard->render($request, 'not_found', [
            'entries' => $this->log->page(($page - 1) * RedirectAdminController::PAGE_SIZE, RedirectAdminController::PAGE_SIZE, $search),
            'total' => $this->log->count($search),
            'page' => $page,
            'page_size' => RedirectAdminController::PAGE_SIZE,
            'search' => $search,
            'done' => 'deleted' === $request->query->getString('done') ? 'deleted' : '',
        ]);
    }

    #[AdminRoute(path: '/{id}/delete', name: 'delete', options: ['requirements' => ['id' => RedirectAdminController::ID], 'methods' => ['POST']])]
    public function delete(Request $request, int $id): RedirectResponse
    {
        $this->guard->guardForm($request);

        if (!$this->log->remove($id)) {
            throw new NotFoundHttpException('No such path in the 404 log.');
        }

        return $this->guard->seeOther($request, 'not_found', ['done' => 'deleted']);
    }
}
