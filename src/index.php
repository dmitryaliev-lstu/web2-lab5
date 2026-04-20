<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/controllers/OrderController.php';
require_once __DIR__ . '/controllers/AuthController.php'; 

$router = new Router();
$orderController = new OrderController();
$authController = new AuthController();

$router->get('/login', [$authController, 'index']);
$router->post('/login', [$authController, 'login']);
$router->post('/register', [$authController, 'register']);
$router->get('/logout', [$authController, 'logout']);

$router->get('/init', [$orderController, 'init']);
$router->get('/', [$orderController, 'index']);
$router->post('/order/store', [$orderController, 'store']);
$router->post('/order/status', [$orderController, 'changeStatus']);
$router->post('/order/cancel', [$orderController, 'cancel']);

$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI']
);