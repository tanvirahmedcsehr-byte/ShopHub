<?php

namespace App\Services\Payments;

use App\Services\Payments\Handlers\BankTransferHandler;
use App\Services\Payments\Handlers\BkashHandler;
use App\Services\Payments\Handlers\CodHandler;
use App\Services\Payments\Handlers\NagadHandler;
use InvalidArgumentException;

class PaymentManager
{
    /** @var array<string, PaymentHandlerInterface> */
    private array $handlers;

    public function __construct()
    {
        $handlers = [
            new CodHandler,
            new BankTransferHandler,
            new BkashHandler,
            new NagadHandler,
        ];

        $this->handlers = [];
        foreach ($handlers as $handler) {
            $this->handlers[$handler->key()] = $handler;
        }
    }

    /** @return array<string, array{label: string, requires_reference: bool}> */
    public function methods(): array
    {
        $methods = [];

        foreach ($this->handlers as $key => $handler) {
            $methods[$key] = [
                'label' => $handler->label(),
                'requires_reference' => $handler->requiresReference(),
            ];
        }

        return $methods;
    }

    public function handler(string $method): PaymentHandlerInterface
    {
        if (! isset($this->handlers[$method])) {
            throw new InvalidArgumentException('Invalid payment method.');
        }

        return $this->handlers[$method];
    }

    public function assertValidMethod(string $method): void
    {
        $this->handler($method);
    }

    public function requiresReference(string $method): bool
    {
        return $this->handler($method)->requiresReference();
    }

    public function label(string $method): string
    {
        return $this->handler($method)->label();
    }
}
