# Principal FAQ {#principal-faq}

## Identity and permissions {#identity}

### Can I be signed in without roles? {#guest-meaning}

`$identity->set(7, 'Pat')` gives `isGuest() === false` and `getRoles() === []`.
Switon Authz checks the current identity for `Authorize::AUTHENTICATED`. A signed-in
user with no roles passes that check but still needs grants for business permissions.
Call `$authorization->can($operation)` to check the current caller. Passing `[]`
as the second argument simulates a guest.

### Why is the identity empty after a successful login? {#authenticate-users}

Check when the read happens. On the next HTTP request, the application must restore
the identity from its login source. Within one request, verify that the writer and
reader both use the injected `IdentityInterface`. Creating a second instance
with `make()` gives it a separate context.

### Why did a required read redirect the browser? {#inject-identity}

Guest ID and name reads throw `NotAuthenticatedException` with status 401.
Switon HTTP's default unauthorized handler redirects non-JSON requests to login.
JSON requests receive the 401 response.

## Tenant and query scope {#tenant}

### Why does a query still return orders from other shops? {#query-scope}

Check that the action receives `Criteria` and passes `$criteria->filters` to the
repository. Setting a tenant alone does not change queries.
[See the scoped order query](README.md#criteria).

### Why does a missing tenant give a different error? {#tenantless-meaning}

`TenantNotAvailableException` inherits status 500 from Core. Use `hasTenant()`
for pages that also work without a tenant. If an unknown shop should return 404,
handle that decision in the resolver before a required read.

### Can a guest browse a tenant's catalog? {#independent-state}

Yes, if the application's access policy permits it. Setting a tenant leaves the
identity untouched. A public catalog can use `TenantFilter` alone. Adding
`IdentityFilter` requires the selected identity field to be available.
