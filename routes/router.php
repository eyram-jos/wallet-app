<?php

require_once __DIR__ . '/../app/Controllers/WalletController.php';

class Router {
    private array $routes = [];

    public function get(string $path, callable $handler): void {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, callable $handler): void {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'];

        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        $baseAppDir = rtrim(dirname($scriptDir), '/');

        if ($scriptDir !== '' && str_starts_with($uri, $scriptDir)) {
            $uri = substr($uri, strlen($scriptDir));
        } elseif ($baseAppDir !== '' && str_starts_with($uri, $baseAppDir)) {
            $uri = substr($uri, strlen($baseAppDir));
        }

        $uri = '/' . ltrim($uri, '/');
        if ($uri !== '/' && str_ends_with($uri, '/')) {
            $uri = rtrim($uri, '/');
        }

        if (isset($this->routes[$method][$uri])) {
            call_user_func($this->routes[$method][$uri]);
        } else {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode([
                'error'  => "Route introuvable : $method $uri",
                'script' => $_SERVER['SCRIPT_NAME'],
                'uri_raw'=> $_SERVER['REQUEST_URI']
            ]);
        }
    }
}

$router     = new Router();
$controller = new WalletController();

$router->get('/',                 [$controller, 'index']);
$router->post('/wallet/creer',    [$controller, 'creer']);
$router->post('/wallet/depot',    [$controller, 'depot']);
$router->post('/wallet/retrait',  [$controller, 'retrait']);
$router->get('/transactions',     [$controller, 'transactions']);

$router->dispatch();
