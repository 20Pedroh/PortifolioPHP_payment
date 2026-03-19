<?php

namespace App\Infrastructure;

use App\Domain\Payment;

class InMemoryPaymentRepository
{
    private array $payments = [];

    public function save(Payment $payment): void
    {
        $this->payments[$payment->id] = $payment;
    }

    public function all(): array
    {
        return array_values($this->payments);
    }
}