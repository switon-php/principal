<?php

declare(strict_types=1);

namespace Switon\Principal;

use Switon\Core\Attribute\Autowired;
use Switon\Core\ContextAware;
use Switon\Core\ContextManagerInterface;
use Switon\Principal\Exception\TenantNotAvailableException;

/**
 * Stores the tenant selected by the application.
 *
 * Guidance: Resolve host or header values in the application before selecting a tenant.
 *
 * Road-signs:
 * - per-service state: TenantContext / ContextManagerInterface
 * - WebSocket connection lifetime: ContextConnScoped
 *
 * @see \Switon\Core\ContextManagerInterface
 * @see \Switon\Core\ContextConnScoped
 * @see \Switon\Principal\TenantInterface
 * @see \Switon\Principal\TenantContext
 * @see \Switon\Principal\Exception\TenantNotAvailableException
 */
class Tenant implements TenantInterface, ContextAware
{
    #[Autowired] protected ContextManagerInterface $contextManager;

    /**
     * Returns the request-local tenant context owned by this service.
     */
    public function getContext(): TenantContext
    {
        return $this->contextManager->getContext($this);
    }

    public function hasTenant(): bool
    {
        return $this->getContext()->id !== null;
    }

    public function getId(): int|string
    {
        $context = $this->getContext();
        if ($context->id === null) {
            TenantNotAvailableException::raise('Cannot get tenant ID: no current tenant is available');
        }

        return $context->id;
    }

    public function getCode(): string
    {
        $context = $this->getContext();
        if ($context->id === null) {
            TenantNotAvailableException::raise('Cannot get tenant code: no current tenant is available');
        }

        return $context->code ?? '';
    }

    public function set(int|string $id, string $code): void
    {
        $context = $this->getContext();
        $context->id = $id;
        $context->code = trim($code);
    }

    public function clear(): void
    {
        $context = $this->getContext();
        $context->id = null;
        $context->code = null;
    }
}
