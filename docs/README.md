# Principal {#principal-package}

`IdentityInterface` answers “Who is calling?” and `TenantInterface` answers “Which
tenant is active?” Both live in `Switon\Principal`. An application may use either alone.

## Installation {#installation}

```bash
composer require switon/principal
```

The package depends on Switon Core. It needs a context manager and has no session,
database or HTTP configuration of its own.

## Quick Start {#quick-start}

Inject `IdentityInterface` as `$identity` and `TenantInterface` as `$tenant`.
In an HTTP application, a `RequestAuthenticating` listener can restore a verified
account from the session. A tenant resolver can set the shop after checking the
host and the caller's access. Both write to injected services.

```php
$identity->set(7, 'Pat', [' editor ', '', 'reviewer']);
$tenant->set(42, ' west ');
```

Later in the same request, a navigation bar can handle either value being absent.

```php
return [
    'greeting' => $identity->isGuest() ? 'Welcome' : 'Welcome, ' . $identity->getName(),
    'roles' => $identity->getRoles(), // ['editor', 'reviewer']
    'shop' => $tenant->hasTenant() ? $tenant->getCode() : null, // 'west'
];
```

## Core Concepts {#core-concepts}

### Identity {#identity}

| Question | API | Guest result |
| --- | --- | --- |
| Can I show a sign-in link? | `isGuest()` | `true` |
| Which roles were supplied? | `getRoles()` | `[]` |
| Who owns this record? | `getId()` | `NotAuthenticatedException` |
| Which name should I display? | `getName()` | `NotAuthenticatedException` |

`set()` replaces all three values. Omitting roles clears any previous roles. The
default implementation trims role names, drops blank entries and keeps their case,
order and duplicates. The user name is preserved exactly as supplied.

Only a null ID marks a guest. Zero, `'0'` and even an empty string count as supplied
IDs. Check the application's ID rules before calling `set()`. An empty role list
alone cannot tell you whether the caller signed in.

### Tenant {#tenant}

`hasTenant()` checks for a non-null ID. `getId()` and `getCode()` both throw
`TenantNotAvailableException` when no tenant is active. The ID keeps its original
type and value. The code is trimmed, so a blank code can coexist with a valid ID.
Use the same string for both when the application has a single tenant identifier.

### How do I restrict a list to the current user and tenant? {#criteria}

With `switon/http` installed, put the attributes on the action that receives `Criteria`.
The application's `OrderRepository` returns `Order` entities.

```php
namespace App\Controller;

use App\Entity\Order;
use App\Repository\OrderRepository;
use Switon\Core\Attribute\Autowired;
use Switon\Http\Attribute\Filters;
use Switon\Http\Attribute\IdentityFilter;
use Switon\Http\Attribute\TenantFilter;
use Switon\Http\Criteria;
use Switon\Routing\Attribute\GetMapping;
use Switon\Routing\Attribute\RequestMapping;

#[RequestMapping('/orders')]
class OrderController
{
    #[Autowired] protected OrderRepository $orderRepository;

    /** @return list<Order> */
    #[GetMapping('mine')]
    #[Filters(['status'])]
    #[IdentityFilter('owner_id')]
    #[TenantFilter]
    public function mineAction(Criteria $criteria): array
    {
        return $this->orderRepository->all($criteria->filters);
    }
}
```

For the values above, `?status=open&tenant_id=99` produces
`['status' => 'open', 'owner_id' => 7, 'tenant_id' => 42]`.
Only `status` comes from public input. `IdentityFilter` and `TenantFilter` supply
the owner and tenant IDs from the current context. Keep the public field list explicit.
An empty `#[Filters]` accepts all nonblank input.
Without a field argument, `IdentityFilter` targets `created_by`. `TenantFilter`
defaults to `tenant_id`. The action must pass the filters to the query.

### Scope {#scope}

Inject the same interfaces that the application populated. A fresh `make(Identity::class)`
owns separate state. For HTTP requests, the next context starts with a guest and no
tenant. The Swoole WebSocket adapter can carry both contexts from open to later
messages on that connection.

## Keep in Mind {#keep-in-mind}

`$identity->clear()` leaves the tenant intact. `$tenant->clear()` leaves the user
and roles intact. Neither changes persistent login data. On logout, clear the current
identity and remove the stored login through the application's authentication layer.

## Next {#next}

- [Diagnose unexpected guest state and missing tenant errors](faq.md)
- [Understand why identity and tenant have separate lifetimes](design.md)
- [Check permissions with Switon Authz](https://github.com/switon-php/authz/blob/main/docs/README.md)
