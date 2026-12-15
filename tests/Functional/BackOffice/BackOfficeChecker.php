<?php

declare(strict_types=1);

namespace Phil\RedirectsBundle\Tests\Functional\BackOffice;

use Override;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Core\Authorization\AccessDecision;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Authorization\GuestAuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Authorization\UserAuthorizationCheckerInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * The roles of the user from the `X-Roles` header, as in the application of the tests; EasyAdmin's own permissions,
 * which its voter grants to anyone when the dashboard sets none, are granted here likewise. SecurityBundle aliases
 * the three checker interfaces to `security.authorization_checker`, so the checker of a given user answers the same.
 */
final readonly class BackOfficeChecker implements AuthorizationCheckerInterface, UserAuthorizationCheckerInterface, GuestAuthorizationCheckerInterface
{
    public function __construct(private RequestStack $requests)
    {
    }

    #[Override]
    public function isGranted(mixed $attribute, mixed $subject = null, ?AccessDecision $accessDecision = null): bool
    {
        if (\is_string($attribute) && str_starts_with($attribute, 'EA_')) {
            return true;
        }

        $roles = explode(',', $this->requests->getCurrentRequest()?->headers->get('X-Roles') ?? '');

        return \in_array($attribute, $roles, true);
    }

    #[Override]
    public function isGrantedForUser(?UserInterface $user, mixed $attribute, mixed $subject = null, ?AccessDecision $accessDecision = null): bool
    {
        return $this->isGranted($attribute, $subject, $accessDecision);
    }
}
