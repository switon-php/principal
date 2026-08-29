<?php

declare(strict_types=1);

namespace Switon\Principal;

use Switon\Core\Attribute\Autowired;
use Switon\Core\ContextAware;
use Switon\Core\ContextManagerInterface;
use Switon\Principal\Exception\NotAuthenticatedException;

/**
 * Stores the caller resolved by application authentication code.
 *
 * Guidance: Verify credentials and map provider claims before populating the identity.
 *
 * Road-signs:
 * - per-service state: IdentityContext / ContextManagerInterface
 * - WebSocket connection lifetime: ContextConnScoped
 *
 * @see \Switon\Core\ContextManagerInterface
 * @see \Switon\Core\ContextConnScoped
 * @see \Switon\Principal\IdentityInterface
 * @see \Switon\Principal\IdentityContext
 * @see \Switon\Principal\Exception\NotAuthenticatedException
 */
class Identity implements IdentityInterface, ContextAware
{
    #[Autowired] protected ContextManagerInterface $contextManager;

    /**
     * Returns the request-local identity context owned by this service.
     */
    public function getContext(): IdentityContext
    {
        return $this->contextManager->getContext($this);
    }

    public function isGuest(): bool
    {
        return $this->getContext()->id === null;
    }

    public function getId(): int|string
    {
        $context = $this->getContext();
        if ($context->id === null) {
            NotAuthenticatedException::raise('Cannot get user ID: user is not authenticated');
        }

        return $context->id;
    }

    public function getName(): string
    {
        $context = $this->getContext();
        if ($context->id === null) {
            NotAuthenticatedException::raise('Cannot get user name: user is not authenticated');
        }

        return $context->name ?? '';
    }

    public function getRoles(): array
    {
        $context = $this->getContext();

        return $context->id === null ? [] : $context->roles;
    }

    public function set(int|string $id, string $name, array $roles = []): void
    {
        $normalizedRoles = [];
        foreach ($roles as $role) {
            $role = trim((string)$role);
            if ($role !== '') {
                $normalizedRoles[] = $role;
            }
        }

        $context = $this->getContext();
        $context->id = $id;
        $context->name = $name;
        $context->roles = $normalizedRoles;
    }

    public function clear(): void
    {
        $context = $this->getContext();
        $context->id = null;
        $context->name = null;
        $context->roles = [];
    }
}
