<?php

namespace App\Services\Payments\Handlers;

use App\Services\Payments\PaymentHandlerInterface;

class NagadHandler implements PaymentHandlerInterface
{
    public function key(): string
    {
        return 'nagad';
    }

    public function label(): string
    {
        return 'Nagad (Mock)';
    }

    public function requiresReference(): bool
    {
        return true;
    }
}
