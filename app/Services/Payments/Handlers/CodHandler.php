<?php

namespace App\Services\Payments\Handlers;

use App\Services\Payments\PaymentHandlerInterface;

class CodHandler implements PaymentHandlerInterface
{
    public function key(): string
    {
        return 'cod';
    }

    public function label(): string
    {
        return 'Cash on Delivery';
    }

    public function requiresReference(): bool
    {
        return false;
    }
}
