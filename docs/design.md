# Design Rationale {#design-rationale}

## Why keep the shop separate from the user? {#core-problem}

A visitor opens the west shop, signs in, and later signs out. The shop can stay
selected through all three steps. Conversely, a staff member can switch shops
without changing accounts.

A staff member may edit the west shop and only view the east shop. After checking
membership, calling `$tenant->set(43, 'east')` changes the shop but leaves the west
shop’s roles in place. Call `$identity->set($id, $name, $eastRoles)` with the new
shop’s roles before checking permissions.

## Why inject a shared service for request-local data? {#contracts-exist}

A filter and a repository can hold the same service for the lifetime of a worker.
The mutable fields live in `IdentityContext` and `TenantContext`. The context manager
looks up state by service instance in the active runtime context. Resetting that
context lets the same services start the next request empty.

Both contexts implement `ContextConnScoped`. The Swoole WebSocket adapter saves and
restores marked contexts for the connection. The marker alone does not extend the
lifetime of a regular HTTP request.

## Who decides whether an ID is valid? {#outside}

The application knows which identifiers and role names its provider accepts.
Principal stores the resolved values. Its required getters throw when state is
missing, so query code can ask for an owner without silently dropping a condition.
Permission checks and tenant membership remain application or authorization decisions.

## See also {#see-also}

- [Required and optional reads](README.md#core-concepts)
- [Query scoping with HTTP Criteria](README.md#criteria)
