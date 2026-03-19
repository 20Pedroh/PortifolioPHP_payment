<?php

namespace App\Application;

use App\Domain\Payment;
use App\Domain\PaymentStatus;
use App\Infrastructure\InMemoryPaymentRepository;

class CreatePaymentUseCase
{
    public function __construct(
        private InMemoryPaymentRepository $repository
    ) {}

    public function execute(float $amount, string $userId): Payment
    {
        $payment = new Payment(
            id: uniqid(),
            amount: $amount,
            status: PaymentStatus::PENDING,
            userId: $userId
        );

        $this->repository->save($payment);

        return $payment;
    }
}