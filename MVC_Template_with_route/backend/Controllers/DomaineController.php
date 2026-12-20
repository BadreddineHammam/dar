<?php

require_once dirname(__DIR__) . '/Services/DomaineService.php';

class DomaineController
{
    private DomaineService $service;

    public function __construct()
    {
        $this->service = new DomaineService();
    }

    public function registerRoutes(Router $router): void
    {
        $router->get('/domaines', [$this, 'listerDomaines']);
        $router->post('/domaines', [$this, 'ajouterDomaine']);
    }

    public function handleRequest(Router $router, string $method, string $path): void
    {
        header('Content-Type: application/json');

        try {
            $router->dispatch($method, $path);
        } catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Erreur MySQL : ' . $e->getMessage()]);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function listerDomaines(): void
    {
        echo json_encode($this->service->listerDomaines());
    }

    public function ajouterDomaine(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        echo json_encode($this->service->ajouterDomaine($input));
    }
}
