<?php

namespace App\Services;

class FileUploadService
{
    /**
     * Subir imagen para post
     */
    public static function uploadPostImage(array $file): ?string
    {
        // Validar que se subió un archivo
        if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
            return null;
        }

        // Validar errores
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        // Validar tipo de archivo
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }

        // Validar tamaño (máximo 5MB)
        $maxSize = 5 * 1024 * 1024;
        if ($file['size'] > $maxSize) {
            return null;
        }

        // Obtener extensión LIMPIA
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $extension = preg_replace('/[^a-z0-9]/', '', $extension);

        // Generar nombre único
        $filename = 'post_' . uniqid() . '.' . $extension;

        // ✅ RUTA ACTUALIZADA: public/uploads/posts/
        $uploadDir = __DIR__ . '/../../public/uploads/posts/';
        
        // Crear directorio si no existe
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $destination = $uploadDir . $filename;

        // Mover archivo
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $filename;
        }

        return null;
    }

    /**
     * Eliminar imagen de post
     */
    public static function deletePostImage(string $filename): bool
    {
        if (empty($filename)) {
            return false;
        }

        // ✅ RUTA ACTUALIZADA
        $filePath = __DIR__ . '/../../public/uploads/posts/' . $filename;

        if (file_exists($filePath)) {
            return unlink($filePath);
        }

        return false;
    }

    /**
     * Subir avatar de usuario
     */
    public static function uploadAvatar(array $file): ?string
    {
        if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }

        $maxSize = 2 * 1024 * 1024;
        if ($file['size'] > $maxSize) {
            return null;
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $extension = preg_replace('/[^a-z0-9]/', '', $extension);

        $filename = 'avatar_' . uniqid() . '.' . $extension;

        // ✅ RUTA ACTUALIZADA: public/uploads/avatars/
        $uploadDir = __DIR__ . '/../../public/uploads/avatars/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $destination = $uploadDir . $filename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $filename;
        }

        return null;
    }
}