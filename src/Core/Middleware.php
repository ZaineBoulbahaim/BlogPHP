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
    public function handle(): bool
    {
        // Verificar si existe sesión iniciada
        if (!isset($_SESSION['user_id'])) {
            // Guardar la URL a la que quería acceder
            $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];
            
            // Mensaje flash
            $_SESSION['error'] = 'Debes iniciar sesión para acceder a esta página.';
            
            // Redirigir al login
            Router::redirect('/login');
            
            return false;
        }
        
        return true;
    }
}