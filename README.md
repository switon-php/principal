# Switon Principal Package

[![Principal CI](https://img.shields.io/github/actions/workflow/status/switon-php/principal/ci.yml?branch=main&label=Principal%20CI)](https://github.com/switon-php/principal/actions/workflows/ci.yml) [![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4)](https://www.php.net/)

## Whose orders should this page show?

A signed-in user can belong to more than one shop. A visitor can browse a shop
before signing in. Switon keeps the current user and the selected tenant independent.

```bash
composer require switon/principal
```

Once the application has verified the user and resolved the shop, it sets the two
shared services for this request.

```php
// IdentityInterface and TenantInterface injected into the application filter.
$this->identity->set(7, 'Pat', ['editor']);
$this->tenant->set(42, 'west');
```

A service can now build the query without knowing whether the caller used a session
or a token.

```php
namespace App\Service;

use Switon\Core\Attribute\Autowired;
use Switon\Principal\IdentityInterface;
use Switon\Principal\TenantInterface;

final class OrderScope
{
    #[Autowired] protected IdentityInterface $identity;
    #[Autowired] protected TenantInterface $tenant;

    /** @return array{owner_id: int|string, tenant_id: int|string} */
    public function filters(): array
    {
        return [
            'owner_id' => $this->identity->getId(),
            'tenant_id' => $this->tenant->getId(),
        ];
    }
}
```

The result is `['owner_id' => 7, 'tenant_id' => 42]`. If either ID is unavailable,
the corresponding getter throws. For an optional greeting, check `isGuest()` first.

## Documentation

Using Switon HTTP? [Declare the same filters directly on an action](docs/README.md#criteria).
For other integrations, see [how state is populated](docs/README.md#quick-start),
[why roles can be empty](docs/faq.md#guest-meaning) and
[how request state is shared](docs/design.md#contracts-exist).

## License

MIT.
