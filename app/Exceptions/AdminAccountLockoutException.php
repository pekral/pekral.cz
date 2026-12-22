<?php

declare(strict_types = 1);

namespace App\Exceptions;

use RuntimeException;

final class AdminAccountLockoutException extends RuntimeException
{

    public static function ownAccount(): self
    {
        return new self(__('admin.own_account_locked'));
    }

}
