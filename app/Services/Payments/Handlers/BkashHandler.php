<?php

namespace App\Services\Payments\Handlers;

use App\Services\Payments\PaymentHandlerInterface;

class BkashHandler implements PaymentHandlerInterface
{
    public function key(): string
    {
        return 'bkash';
    }

    public function label(): string
    {
        return 'bKash (Mock)';
    }

    public function requiresReference(): bool
    {
        return true;
    }
}
