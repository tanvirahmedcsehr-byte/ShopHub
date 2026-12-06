<?php

namespace App\Services\Payments\Handlers;

use App\Services\Payments\PaymentHandlerInterface;

class BankTransferHandler implements PaymentHandlerInterface
{
    public function key(): string
    {
        return 'bank_transfer';
    }

    public function label(): string
    {
        return 'Bank Transfer';
    }

    public function requiresReference(): bool
    {
        return true;
    }
}
