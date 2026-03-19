<?php

namespace App\Interfaces;

use App\Application\CreatePaymentUseCase;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class CreatePaymentController
{
    public function __construct(
        private CreatePaymentUseCase $useCase
    ) {}

    public function __invoke(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();

        $payment = $this->useCase->execute(
            $data['amount'],
            $data['user_id']
        );

        $response->getBody()->write(json_encode($payment));

        return $response->withHeader('Content-Type', 'application/json');
    }
}