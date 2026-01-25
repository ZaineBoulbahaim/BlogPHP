<?php

namespace App\Utils;

/**
 * Clase CSRF
 * Genera y valida tokens CSRF para formularios
 */
class Csrf
{
    /**
     * Genera un token CSRF y lo guarda en sesión
     */
    public static function generate(): string
    {
        // Si no existe token, lo creamos
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Valida el token CSRF recibido por POST
     */
    public static function validate(?string $token): bool
    {
        if (
            empty($token) ||
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            return false;
        }

        return true;
    }

    /**
     * Elimina el token
     */
    public static function destroy(): void
    {
        unset($_SESSION['csrf_token']);
    }
}
