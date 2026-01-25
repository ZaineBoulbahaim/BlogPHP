<?php

namespace App\Core;

class Router
{
    protected array $routes = [
        'GET' => [],
        'POST' => []
    ];

    protected array $middlewares = [];
    protected ?string $currentRoute = null;

    /**
     * Registrar ruta GET
     */
    public function get(string $uri, array $action, array $middleware = []): void
    {
        $this->routes['GET'][$uri] = [
            'action' => $action,
            'middleware' => $middleware
        ];
    }

    /**
     * Registrar ruta POST
     */
    public function post(string $uri, array $action, array $middleware = []): void
    {
        $this->routes['POST'][$uri] = [
            'action' => $action,
            'middleware' => $middleware
        ];
    }

    /**
     * Buscar y ejecutar ruta según la petición
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $this->getCleanUri();

        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route => $config) {
            // Convertir /post/{slug} a expresión regular
            $pattern = preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $route);
            $pattern = "#^" . $pattern . "$#";

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // quitar primer match completo

                // ✅ EJECUTAR MIDDLEWARES PASANDO LOS PARÁMETROS
                if (!empty($config['middleware'])) {
                    foreach ($config['middleware'] as $middlewareClass) {
                        $middleware = new $middlewareClass();
                        
                        // Pasar los parámetros de la ruta al middleware
                        $result = $middleware->handle($matches);
                        
                        // Si el middleware retorna false, detener ejecución
                        if ($result === false) {
                            return;
                        }
                    }
                }

                // Ejecutar controlador
                [$class, $methodName] = $config['action'];
                $controller = new $class();
                
                call_user_func_array([$controller, $methodName], $matches);
                return;
            }
        }

        // Si no encuentra ruta
        $this->handleNotFound();
    }
    /**
     * Obtener URI limpia sin base path
     */
    private function getCleanUri(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Si usas el servidor de consola, el path ya es limpio.
        // Solo aseguramos que no termine en barra (a menos que sea la raíz)
        if ($uri !== '/' && str_ends_with($uri, '/')) {
            $uri = rtrim($uri, '/');
        }
        
        return '/' . ltrim($uri, '/');
    }

    /**
     * Manejar error 404
     */
    private function handleNotFound(): void
    {
        http_response_code(404);
        
        // Si existe una vista de error 404, mostrarla
        if (file_exists(__DIR__ . '/../Views/errors/404.php')) {
            require __DIR__ . '/../Views/errors/404.php';
        } else {
            echo "<h1>404 - Página no encontrada</h1>";
            echo "<p>La ruta solicitada no existe.</p>";
        }
    }

    /**
     * Redirigir a una ruta
     */
    public static function redirect(string $path): void
    {
        // Usamos baseUrl para que la redirección siempre sea a localhost:8000
        header("Location: " . baseUrl($path));
        exit;
    }
}