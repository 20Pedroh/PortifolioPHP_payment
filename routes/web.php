<?php

use Slim\App;
use App\Interfaces\CreatePaymentController;
use App\Application\CreatePaymentUseCase;
use App\Infrastructure\InMemoryPaymentRepository;

return function (App $app) {

    $repository = new InMemoryPaymentRepository();
    $useCase = new CreatePaymentUseCase($repository);
    $controller = new CreatePaymentController($useCase);

    $app->post('/payments', $controller);
};