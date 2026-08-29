<?php

declare(strict_types=1);

namespace Switon\Principal\Tests\Unit;

use Switon\Core\ContextManagerInterface;
use Switon\Principal\IdentityInterface;
use Switon\Principal\TenantInterface;
use Switon\Principal\Tests\TestCase;

class PrincipalContextTest extends TestCase
{
    public function testGuestCanHaveTenantAndUserCanHaveNoRoles(): void
    {
        $identity = $this->container->get(IdentityInterface::class);
        $tenant = $this->container->get(TenantInterface::class);
        $tenant->set(0, ' shop ');
        $this->assertTrue($identity->isGuest());
        $this->assertTrue($tenant->hasTenant());

        $identity->set(7, 'Pat', ['editor']);
        $identity->set(0, 'Lee');
        $this->assertFalse($identity->isGuest());
        $this->assertSame([], $identity->getRoles());
        $this->assertSame('shop', $tenant->getCode());

        $tenant->clear();
        $this->assertSame(0, $identity->getId());
        $tenant->set(42, 'west');
        $identity->clear();
        $this->assertSame(42, $tenant->getId());
    }

    public function testTenantChangesLeaveIdentityRolesIntact(): void
    {
        $identity = $this->container->get(IdentityInterface::class);
        $tenant = $this->container->get(TenantInterface::class);
        $identity->set(7, 'Pat', ['editor']);
        $tenant->set(42, 'west');

        $tenant->set(43, 'east');
        $this->assertSame(['editor'], $identity->getRoles());

        $tenant->clear();
        $this->assertSame(7, $identity->getId());
        $this->assertSame(['editor'], $identity->getRoles());
    }

    public function testNextRequestStartsEmptyOnTheSameServices(): void
    {
        $identity = $this->container->get(IdentityInterface::class);
        $tenant = $this->container->get(TenantInterface::class);
        $identity->set(7, 'Pat', ['editor']);
        $tenant->set(42, 'west');

        $this->assertSame(7, $this->container->get(IdentityInterface::class)->getId());
        $this->assertSame('west', $this->container->get(TenantInterface::class)->getCode());
        $this->container->get(ContextManagerInterface::class)->reset();

        $this->assertTrue($identity->isGuest());
        $this->assertSame([], $identity->getRoles());
        $this->assertFalse($tenant->hasTenant());
    }
}
