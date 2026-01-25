<?php

/**
 * Funciones auxiliares globales
 */

/**
 * Escapar HTML para prevenir XSS
 */
function e(?string $string): string
{
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Verificar si el usuario está autenticado
 */
function isAuthenticated(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Obtener el ID del usuario autenticado
 */
function authUserId(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

/**
 * Obtener datos del usuario autenticado
 */
function authUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Redirigir a una URL
 */
function redirect(string $path): void
{
    header("Location: " . baseUrl($path));
    exit;
}

/**
 * Obtener la URL base del proyecto
 */
function baseUrl(string $path = ''): string
{
    // 1. Cargamos la configuración del archivo que creamos
    $config = require __DIR__ . '/../../config/app.php';
    $baseUrl = rtrim($config['url'], '/');

    // 2. Limpiamos el path que recibimos (quitamos barras sobrantes)
    $path = '/' . ltrim($path, '/');

    // 3. Devolvemos la URL completa
    return $baseUrl . $path;
}

/**
 * Obtener la URL actual
 */
function currentUrl(): string
{
    return $_SERVER['REQUEST_URI'];
}

/**
 * Establecer mensaje flash
 */
function setFlash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

/**
 * Obtener y eliminar mensaje flash
 */
function getFlash(string $key): ?string
{
    if (isset($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}

/**
 * Verificar si existe un mensaje flash
 */
function hasFlash(string $key): bool
{
    return isset($_SESSION['flash'][$key]);
}

/**
 * Generar token CSRF
 */
function generateCsrfToken(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verificar token CSRF
 */
function verifyCsrfToken(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Input CSRF hidden
 */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(generateCsrfToken()) . '">';
}

/**
 * Obtener valor antiguo de formulario (tras validación fallida)
 */
function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['old'][$key] ?? $default;
}

/**
 * Guardar valores antiguos del formulario
 */
function setOldInput(array $data): void
{
    $_SESSION['old'] = $data;
}

/**
 * Limpiar valores antiguos
 */
function clearOldInput(): void
{
    unset($_SESSION['old']);
}

/**
 * Obtener errores de validación
 */
function getErrors(): array
{
    return $_SESSION['errors'] ?? [];
}

/**
 * Obtener un error específico
 */
function getError(string $field): ?string
{
    return $_SESSION['errors'][$field] ?? null;
}

/**
 * Establecer errores de validación
 */
function setErrors(array $errors): void
{
    $_SESSION['errors'] = $errors;
}

/**
 * Limpiar errores
 */
function clearErrors(): void
{
    unset($_SESSION['errors']);
}

/**
 * Formatear fecha
 */
function formatDate(?string $date, string $format = 'd/m/Y'): string
{
    if (!$date) return '';
    
    $timestamp = strtotime($date);
    return date($format, $timestamp);
}

/**
 * Truncar texto
 */
function truncate(string $text, int $length = 100, string $suffix = '...'): string
{
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    
    return mb_substr($text, 0, $length) . $suffix;
}


/**
 * Obtener datos completos del usuario autenticado desde la BD
 */
function auth(): ?array
{
    $userId = authUserId();
    
    if (!$userId) {
        return null;
    }

    // Si ya está en sesión, devolverlo
    if (isset($_SESSION['user'])) {
        return $_SESSION['user'];
    }

    // Si no, buscarlo en BD y guardarlo en sesión
    $userModel = new \App\Models\User();
    $user = $userModel->findById($userId);
    
    if ($user) {
        $_SESSION['user'] = $user;
    }
    
    return $user;
}


/**
 * Renderizar una vista
 */
function view(string $viewPath, array $data = []): void
{
    extract($data);
    ob_start();
    require __DIR__ . '/../Views/' . $viewPath . '.php';
    $content = ob_get_clean();

    require __DIR__ . '/../Views/layouts/app.php';
}

/**
 * Generar excerpt automático desde el contenido
 */
function generateExcerpt(string $content, int $length = 150): string
{
    // Eliminar etiquetas HTML
    $text = strip_tags($content);
    
    // Truncar
    return truncate($text, $length);
}