<?php

declare(strict_types=1);

require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/controllers/OrderController.php';

$router = new Router();
$orderController = new OrderController();

$router->get('/init', [$orderController, 'init']);

$router->get('/', [$orderController, 'index']);

$router->post('/order/store', [$orderController, 'store']);

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI']
);