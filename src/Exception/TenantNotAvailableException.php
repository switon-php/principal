<?php

declare(strict_types=1);

namespace Switon\Principal\Exception;

use Switon\Principal\Exception as BaseException;

/**
 * Raised by required tenant reads before resolution or after clear().
 * The default status is inherited from Core (500). Check hasTenant() when absence is expected.
 *
 * @see \Switon\Principal\TenantInterface
 * @see \Switon\Principal\Tenant
 */
class TenantNotAvailableException extends BaseException
{
}
