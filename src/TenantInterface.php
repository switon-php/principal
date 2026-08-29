<?php

declare(strict_types=1);

namespace Switon\Principal;

use Switon\Core\Attribute\AiEntry;
use Switon\Principal\Exception\TenantNotAvailableException;

/**
 * Carries the active tenant independently of the current caller.
 *
 * Guidance: Resolve the tenant and check access before setting it. Switching tenants leaves roles unchanged.
 *
 * Road-signs:
 * - caller and roles: IdentityInterface
 * - tenant-scoped HTTP lists: TenantFilter / Criteria
 * - unresolved tenant: TenantNotAvailableException
 *
 * @see \Switon\Principal\IdentityInterface
 * @see \Switon\Http\Attribute\TenantFilter
 * @see \Switon\Http\Criteria
 * @see \Switon\Principal\Exception\TenantNotAvailableException
 * @see \Switon\Principal\Tenant
 */
#[AiEntry('tenant', 'multi-tenant', 'multi-tenancy', 'principal')]
interface TenantInterface
{
    /**
     * Check for a resolved tenant ID independently of the current user.
     */
    public function hasTenant(): bool;

    /**
     * Get internal tenant identifier for data scope and ownership checks.
     *
     * @throws TenantNotAvailableException When the current runtime has no tenant
     */
    public function getId(): int|string;

    /**
     * Get stable public tenant key for routing, logs, and diagnostics.
     *
     * @throws TenantNotAvailableException When the current runtime has no tenant
     */
    public function getCode(): string;

    /**
     * Replace the current resolved tenant.
     *
     * If the application uses only one tenant identifier, <code>$id</code> and <code>$code</code>
     * may carry the same string. Validate required values before calling set().
     * An empty code still leaves the tenant present.
     *
     * @param int|string $id Internal identifier, preserved as supplied
     * @param string $code Public key, trimmed by the <code>Tenant</code> implementation
     */
    public function set(int|string $id, string $code): void;

    /**
     * Remove the current tenant without changing identity or roles.
     */
    public function clear(): void;
}
