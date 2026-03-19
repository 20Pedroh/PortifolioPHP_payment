<?php

namespace App\Domain;

class Payment
{
    public function __construct(
        public readonly string $id,
        public readonly float $amount,
        public PaymentStatus $status,
        public readonly string $userId
    ) {}

    public function markAsPaid(): void
    {
        $this->status = PaymentStatus::PAID;
    }
}