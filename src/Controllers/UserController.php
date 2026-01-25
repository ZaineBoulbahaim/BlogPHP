<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Post;
use App\Utils\Session;

/**
 * Controlador de perfil de usuario
 * Gestiona visualización, edición y actualización del perfil
 */
class UserController extends Controller
{
    /**
     * Mostrar perfil de usuario
     */
    public function profile()
    {
        // Verifica que el usuario esté logueado
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /login');
            exit;
        }

        $userModel = new User();
        $postModel = new Post();

        // Obtiene los datos del usuario
        $user = $userModel->findById($userId);
        // Obtiene los posts del usuario
        $posts = $postModel->getByUser($userId);

        // Renderiza la vista del perfil
        $this->renderViewPage('profile/show', [
            'user' => $user,
            'posts' => $posts
        ]);
    }

    /**
     * Mostrar formulario de edición de perfil
     */
    public function editProfile()
    {
        // Verifica que el usuario esté logueado
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /login');
            exit;
        }

        $userModel = new User();
        // Obtiene datos actuales del usuario
        $user = $userModel->findById($userId);

        // Renderiza la vista de edición
        $this->renderViewPage('profile/edit', ['user' => $user]);
    }

    /**
     * Actualizar datos del perfil
     */
    public function updateProfile()
    {
        // Verifica autenticación
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /login');
            exit;
        }

        // Recoge datos del formulario y valida
        $name = trim($_POST['name'] ?? '');
        $bio  = trim($_POST['bio'] ?? '');
        $errors = [];

        // Validación del nombre
        if (strlen($name) < 2) {
            $errors[] = 'El nombre debe tener al menos 2 caracteres.';
        }

        // Validación de la biografía
        if (strlen($bio) > 500) {
            $errors[] = 'La biografía no puede superar 500 caracteres.';
        }

        // Validación del avatar si se sube
        if (!empty($_FILES['avatar']['name'])) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!in_array($_FILES['avatar']['type'], $allowedTypes)) {
                $errors[] = 'Solo se permiten imágenes JPG, PNG o GIF para el avatar.';
            }

            // Validación de tamaño máximo (2MB)
            if ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
                $errors[] = 'El tamaño máximo del avatar es 2MB.';
            }
        }

        // Si hay errores, los guarda en sesión y redirige
        if (!empty($errors)) {
            Session::set('errors', $errors);
            header('Location: /profile/edit');
            exit;
        }

        $userModel = new User();
        $data = [
            'name' => $name,
            'bio'  => $bio
        ];

        // Subir avatar si se proporcionó
        if (!empty($_FILES['avatar']['name'])) {
            // Genera nombre único para el archivo
            $avatarName = time() . '_' . basename($_FILES['avatar']['name']);
            $target = __DIR__ . '/../../public/assets/images/avatars/' . $avatarName;

            // Mueve archivo subido
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $target)) {
                $data['avatar'] = $avatarName;

                // Elimina avatar anterior si existía
                $user = $userModel->findById($userId);
                if (!empty($user['avatar']) && file_exists(__DIR__ . '/../../public/assets/images/avatars/' . $user['avatar'])) {
                    unlink(__DIR__ . '/../../public/assets/images/avatars/' . $user['avatar']);
                }
            }
        }

        // Actualiza datos del usuario en la base de datos
        $userModel->update($userId, $data);

        // Mensaje de éxito y redirección
        Session::set('success', 'Perfil actualizado correctamente.');
        header('Location: /profile');
    }

    /**
     * Método base para renderizar vista con layout
     */
    protected function renderViewPage(string $view, array $data = [])
    {
        // Extrae datos y carga la vista dentro del layout
        extract($data);
        ob_start();
        require __DIR__ . '/../Views/' . $view . '.php';
        $content = ob_get_clean();
        require __DIR__ . '/../Views/layouts/app.php';
    }
}
