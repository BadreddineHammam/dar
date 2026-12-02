<?php

require_once dirname(__DIR__) . '/Router/Router.php';
require_once dirname(__DIR__) . '/Controllers/DomaineController.php';

$router = new Router();
$controller = new DomaineController();
$controller->registerRoutes($router);
$controller->handleRequest(
    $router,
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['PATH_INFO'] ?? '/domaines'
);