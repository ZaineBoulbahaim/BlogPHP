<?php

namespace App\Middleware;

use App\Models\Post;

class OwnerMiddleware
{
    public function handle(array $params = []): bool
    {
        // Verificar autenticación
        if (!isAuthenticated()) {
            redirect('/login');
            return false;
        }

        // Obtener ID del post desde los parámetros de la ruta
        $postId = $params[0] ?? null;

        if (!$postId) {
            http_response_code(400);
            echo "400 - Bad Request";
            exit;
        }

        $userId = authUserId();
        $postModel = new Post();
        $post = $postModel->getById($postId);

        // Verificar que el post existe y pertenece al usuario
        if (!$post || $post['author_id'] != $userId) {
            http_response_code(403);
            echo "403 - No autorizado. Este post no te pertenece.";
            exit;
        }

        return true;
    }
}