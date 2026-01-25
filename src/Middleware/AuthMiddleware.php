<?php

namespace App\Middleware;

use App\Core\Router;

/**
 * Middleware para proteger rutas que requieren autenticación
 */
class AuthMiddleware
{
    /**
     * Verificar si el usuario está autenticado
     */
    // AuthMiddleware.php
    public function handle(array $params = []): bool
    {
        if (!isAuthenticated()) {
            redirect('/login');
            return false;
        }
        return true;
    }
}