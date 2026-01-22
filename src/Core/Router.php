<?php
namespace App\Core;
class Router
{
    protected array $routes = [
        'GET' => [],
        'POST' => []
    ];

    /**
     * Registrar ruta GET
     */
    public function get(string $uri, array $action)
    {
        $this->routes['GET'][$uri] = $action;
    }

    /**
     * Registrar ruta POST
     */
    public function post(string $uri, array $action)
    {
        $this->routes['POST'][$uri] = $action;
    }

    /**
     * Buscar y ejecutar ruta según la petición
     */
    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // Solo path
        $uri = str_replace('/Projecte-Blog/public', '', $uri); // Ajusta base si usas subcarpeta

        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route => $action) {
            // Convertir /post/{slug} a expresión regular
            $pattern = preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $route);
            $pattern = "#^" . $pattern . "$#";

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // quitar primer match completo de URL
                // $action = [Clase, método]
                [$class, $method] = $action;
                // Crear instancia del controlador
                $controller = new $class();
                // Llamar al método con los parámetros
                return call_user_func_array([$controller, $method], $matches);
            }
        }
        // Si no encuentra ruta
        http_response_code(404);
        echo "404 - Página no encontrada";
    }
}