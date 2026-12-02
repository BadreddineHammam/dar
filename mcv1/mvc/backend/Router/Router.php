<?php

class Router
{
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function dispatch(string $method, string $path): void
    {
        $path = rtrim($path, '/') ?: '/';
        $routesForPath = $this->routes[$path] ?? null;

        if ($routesForPath === null) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Route introuvable']);
            return;
        }

        $method = strtoupper($method);
        if (!isset($routesForPath[$method])) {
            header('Allow: ' . implode(', ', array_keys($routesForPath)));
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
            return;
        }

        $routesForPath[$method]();
    }

    private function add(string $method, string $path, callable $handler): void
    {
        $path = rtrim($path, '/') ?: '/';
        $this->routes[$path][$method] = $handler;
    }
}
