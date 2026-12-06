<?php

namespace App\Services\Payments;

interface PaymentHandlerInterface
{
    public function key(): string;

    public function label(): string;

    public function requiresReference(): bool;
}
