<?php

require_once __DIR__ . '/Router.php';
require_once dirname(__DIR__) . '/controllers/DomaineController.php';

$router = new Router();
$controller = new DomaineController();
$controller->registerRoutes($router);
$controller->handleRequest(
    $router,
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['PATH_INFO'] ?? '/domaines'
);