<?php

namespace App\Utils;

class Session
{
    public static function set(string $key, mixed $value): void
    {
        // Guarda un valor en la sesión bajo la clave indicada
        $_SESSION[$key] = $value;
    }

    public static function get(string $key): mixed
    {
        // Recupera un valor de la sesión o null si no existe
        return $_SESSION[$key] ?? null;
    }

    public static function forget(string $key): void
    {
        // Elimina un valor de la sesión
        unset($_SESSION[$key]);
    }

    public static function destroy(): void
    {
        // Destruye toda la sesión
        session_destroy();
    }
}