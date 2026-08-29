<?php

declare(strict_types=1);

namespace Switon\Principal;

use Switon\Core\Attribute\AiEntry;
use Switon\Principal\Exception\NotAuthenticatedException;

/**
 * Carries the verified caller's ID, name and roles in the current context.
 *
 * Guidance: Use the ID for ownership checks. A signed-in caller can have no roles.
 *
 * Road-signs:
 * - restore login on each request: RequestAuthenticating / IdentityInterface::set()
 * - login session: SessionInterface (switon/session)
 * - permission checks: Authorize / AuthorizationInterface (switon/authz)
 * - owner-scoped HTTP lists: IdentityFilter
 * - active tenant: TenantInterface
 *
 * @see \Switon\Http\Event\RequestAuthenticating
 * @see \Switon\Session\SessionInterface
 * @see \Switon\Http\BearerTokenInterface Extract bearer credentials for token-based login
 * @see \Switon\Authorizing\Attribute\Authorize
 * @see \Switon\Authorizing\AuthorizationInterface
 * @see \Switon\Http\Attribute\IdentityFilter
 * @see \Switon\Principal\TenantInterface
 * @see \Switon\Principal\Identity
 */
#[AiEntry('identity', 'authentication', 'authn', 'auth', 'current-user', 'principal', 'login')]
interface IdentityInterface
{
    /**
     * Return true when no caller is set. The <code>Identity</code> implementation checks only for a null ID.
     */
    public function isGuest(): bool;

    /**
     * Get user ID for auditing and ownership checks.
     *
     * @throws NotAuthenticatedException When the current runtime is still guest
     */
    public function getId(): int|string;

    /**
     * Get the display or principal name supplied by the application.
     *
     * @throws NotAuthenticatedException When the current runtime is still guest
     */
    public function getName(): string;

    /**
     * Read roles without requiring an identity. A signed-in user may also have no roles.
     *
     * @return list<string> Empty array for guests or callers without roles
     */
    public function getRoles(): array;

    /**
     * Replace ID, name and roles together after the caller has been verified.
     * Validate ID and name before calling set(). The <code>Identity</code> implementation
     * preserves both verbatim, trims roles and drops blanks while keeping duplicates, case and order.
     *
     * @param int|string $id Application-supplied subject identifier
     * @param string $name Display name or principal name
     * @param list<string> $roles Role names in application order
     */
    public function set(int|string $id, string $name, array $roles = []): void;

    /**
     * Return to guest state without changing the tenant or deleting a stored session.
     */
    public function clear(): void;
}
