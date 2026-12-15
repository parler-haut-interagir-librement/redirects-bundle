<?php

declare(strict_types=1);

namespace Phil\RedirectsBundle\Infrastructure\Http;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use Phil\RedirectsBundle\Application\Exception\RedirectNotFound;
use Phil\RedirectsBundle\Application\Exception\RedirectRefused;
use Phil\RedirectsBundle\Application\RedirectDraft;
use Phil\RedirectsBundle\Application\Redirects;
use Phil\RedirectsBundle\Domain\Contract\NotFoundLogRepository;
use Phil\RedirectsBundle\Domain\Contract\RedirectRepository;
use Phil\RedirectsBundle\Domain\Enum\MatchKind;
use Phil\RedirectsBundle\Domain\Enum\QueryPolicy;
use Phil\RedirectsBundle\Domain\Enum\RedirectStatus;
use Phil\RedirectsBundle\Domain\Exception\InvalidRedirect;
use Phil\RedirectsBundle\Domain\Model\Redirect;
use Phil\RedirectsBundle\Domain\ValueObject\NotFoundEntry;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

/**
 * The redirects in the administration: the list with its search, the form that creates or changes one — opened from a
 * path of the 404 log, it comes filled in, and the entry leaves the log once the redirect is saved —, and the buttons
 * that enable, disable or remove one. Every change goes through `Redirects`, whose refusals the form shows; a regular
 * expression needs the role of regular expressions on top.
 *
 * The pages answer on the bundle's routes, which the application imports, and, when EasyAdminBundle is registered, on
 * the routes `#[AdminRoute]` grafts on each dashboard.
 */
#[AdminRoute(path: '/redirects', name: 'redirects')]
final readonly class RedirectAdminController
{
    public const string LIST_ROUTE = 'phil_redirects_admin_list';

    public const string CREATE_ROUTE = 'phil_redirects_admin_create';

    public const string EDIT_ROUTE = 'phil_redirects_admin_edit';

    public const string TOGGLE_ROUTE = 'phil_redirects_admin_toggle';

    public const string DELETE_ROUTE = 'phil_redirects_admin_delete';

    /** The id of a redirect or of an entry of the 404 log, as a route requirement. */
    public const string ID = '[1-9]\d{0,9}';

    public const int PAGE_SIZE = 50;

    /**
     * The outcomes the list reports after a change: one of these, never what a crafted link puts in the query string.
     */
    private const array OUTCOMES = ['created', 'updated', 'deleted', 'enabled', 'disabled'];

    public function __construct(
        private AdminGuard $guard,
        private Redirects $redirects,
        private RedirectRepository $repository,
        private NotFoundLogRepository $notFound,
    ) {
    }

    #[AdminRoute(path: '/', name: 'list', options: ['methods' => ['GET']])]
    public function list(Request $request, #[MapQueryString(serializationContext: [AbstractNormalizer::SKIP_INVALID_ATTRIBUTES => true])] PageQuery $query): Response
    {
        $this->guard->denyUnlessGranted();
        $search = $this->guard->search($request);
        $page = $query->page;
        $done = $request->query->getString('done');

        return $this->guard->render($request, 'list', [
            'redirects' => $this->repository->page(($page - 1) * self::PAGE_SIZE, self::PAGE_SIZE, $search),
            'total' => $this->repository->count($search),
            'page' => $page,
            'page_size' => self::PAGE_SIZE,
            'search' => $search,
            'done' => \in_array($done, self::OUTCOMES, true) ? $done : '',
        ]);
    }

    #[AdminRoute(path: '/new', name: 'create', options: ['methods' => ['GET', 'POST']])]
    public function create(Request $request): Response
    {
        $this->guard->denyUnlessGranted();
        $from = $this->fromLog($request);

        if (!$request->isMethod('POST')) {
            return $this->form($request, new RedirectDraft($from->path ?? '', host: $from->host ?? ''), null, $from);
        }

        $this->guard->guardForm($request);
        $draft = $this->submitted($request);

        try {
            $this->redirects->create($draft->rule($this->redirects->regexMaxLength(), $this->redirects->allowLocalhost()), $draft->enabled, $this->guard->mayWriteRegex());
        } catch (InvalidRedirect|RedirectRefused $refused) {
            return $this->form($request, $draft, null, $from, $refused);
        }

        if ($from instanceof NotFoundEntry) {
            $this->notFound->remove($from->id);
        }

        return $this->guard->seeOther($request, 'list', ['done' => 'created']);
    }

    #[AdminRoute(path: '/{id}/edit', name: 'edit', options: ['requirements' => ['id' => self::ID], 'methods' => ['GET', 'POST']])]
    public function edit(Request $request, int $id): Response
    {
        $this->guard->denyUnlessGranted();
        $redirect = $this->redirect($id);

        if (!$request->isMethod('POST')) {
            return $this->form($request, RedirectDraft::fromRule($redirect->rule(), $redirect->isEnabled()), $id);
        }

        $this->guard->guardForm($request);
        $draft = $this->submitted($request);

        try {
            $this->redirects->update($id, $draft->rule($this->redirects->regexMaxLength(), $this->redirects->allowLocalhost()), $draft->enabled, $this->guard->mayWriteRegex());
        } catch (InvalidRedirect|RedirectRefused $refused) {
            return $this->form($request, $draft, $id, null, $refused);
        }

        return $this->guard->seeOther($request, 'list', ['done' => 'updated']);
    }

    #[AdminRoute(path: '/{id}/toggle', name: 'toggle', options: ['requirements' => ['id' => self::ID], 'methods' => ['POST']])]
    public function toggle(Request $request, int $id): Response
    {
        $this->guard->guardForm($request);
        $enabled = '1' === $request->request->getString('enabled');

        try {
            $this->redirects->enable($id, $enabled, $this->guard->mayWriteRegex());
        } catch (RedirectNotFound $redirectNotFound) {
            throw new NotFoundHttpException($redirectNotFound->getMessage(), $redirectNotFound);
        } catch (RedirectRefused $refused) {
            return $this->form($request, RedirectDraft::fromRule($this->redirect($id)->rule(), $enabled), $id, null, $refused);
        }

        return $this->guard->seeOther($request, 'list', ['done' => $enabled ? 'enabled' : 'disabled']);
    }

    #[AdminRoute(path: '/{id}/delete', name: 'delete', options: ['requirements' => ['id' => self::ID], 'methods' => ['POST']])]
    public function delete(Request $request, int $id): RedirectResponse
    {
        $this->guard->guardForm($request);

        try {
            $this->redirects->delete($id);
        } catch (RedirectNotFound $redirectNotFound) {
            throw new NotFoundHttpException($redirectNotFound->getMessage(), $redirectNotFound);
        }

        return $this->guard->seeOther($request, 'list', ['done' => 'deleted']);
    }

    private function form(Request $request, RedirectDraft $draft, ?int $id, ?NotFoundEntry $from = null, InvalidRedirect|RedirectRefused|null $refused = null): Response
    {
        return $this->guard->render($request, 'form', [
            'draft' => $draft,
            'id' => $id,
            'from' => $from,
            'kinds' => array_map(static fn (MatchKind $kind): string => $kind->value, array_filter(
                MatchKind::cases(),
                fn (MatchKind $kind): bool => MatchKind::Regex !== $kind || ($this->redirects->regexAllowed() && $this->guard->mayWriteRegex()),
            )),
            'statuses' => array_map(static fn (RedirectStatus $status): int => $status->value, RedirectStatus::cases()),
            'queries' => array_map(static fn (QueryPolicy $query): string => $query->value, QueryPolicy::cases()),
            'error' => null === $refused ? null : ['reason' => $refused->reason, 'parameters' => $refused->parameters],
        ], null === $refused ? Response::HTTP_OK : Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    private function redirect(int $id): Redirect
    {
        try {
            return $this->redirects->get($id);
        } catch (RedirectNotFound $redirectNotFound) {
            throw new NotFoundHttpException($redirectNotFound->getMessage(), $redirectNotFound);
        }
    }

    private function fromLog(Request $request): ?NotFoundEntry
    {
        return $request->query->has('from') ? $this->notFound->find($request->query->getInt('from')) : null;
    }

    private function submitted(Request $request): RedirectDraft
    {
        $form = $request->request;

        return new RedirectDraft(
            $form->getString('source'),
            $form->getString('target'),
            $form->getString('status', '301'),
            $form->getString('kind', 'exact'),
            $form->getString('host'),
            $form->getString('query', 'drop'),
            $form->getString('locale'),
            '1' === $form->getString('enabled'),
        );
    }
}
