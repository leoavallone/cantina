<?php

namespace App\core;

class App
{
    public function __construct()
    {
        header('Content-Type: application/json; charset=utf-8');

        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = $this->parseURI();

        $route = Router::match($method, $uri);

        if (!$route) {
            http_response_code(404);
            echo json_encode(['error' => 'Rota não encontrada']);
            return;
        }

        [$controllerName, $action, $params] = $route;

        $controllerFile = "app/controllers/{$controllerName}.php";

        if (!file_exists($controllerFile)) {
            http_response_code(500);
            echo json_encode(['error' => 'Controller não encontrado']);
            return;
        }

        require_once $controllerFile;
        $controller = new $controllerName();

        if (!method_exists($controller, $action)) {
            http_response_code(500);
            echo json_encode(['error' => 'Método não encontrado']);
            return;
        }

        $controller->$action($params);
    }

    private function parseURI(): string
    {
        // Remove query string e normaliza barra final
        $uri = strtok($_SERVER['REQUEST_URI'], '?');
        return rtrim($uri, '/') ?: '/';
    }
}
