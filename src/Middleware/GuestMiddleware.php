<?php

namespace App\Middleware;

use App\Core\Router;

/**
 * Middleware para rutas que solo pueden acceder usuarios NO autenticados
 * (login, register)
 */
class GuestMiddleware
{
    /**
     * Verificar que el usuario NO esté autenticado
     */
    public function handle(array $params = []): bool
    {
        if (isAuthenticated()) {
            redirect('/');
            return false;
        }
        return true;
    }
}