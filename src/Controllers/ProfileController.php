<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Post;

/**
 * Controlador encargado del perfil de usuario
 */
class ProfileController extends Controller
{
    /**
     * Muestra el perfil del usuario autenticado
     */
    public function show()
    {
        // Comprueba que el usuario esté autenticado
        if (!isAuthenticated()) {
            redirect('/login');
        }

        // Obtiene el ID del usuario autenticado
        $userId = authUserId();

        // Obtiene los datos del usuario
        $userModel = new User();
        $user = $userModel->findById($userId);

        if (!$user) {
            redirect('/login');
        }

        // Obtiene los posts del usuario
        $postModel = new Post();
        $posts = $postModel->getByUser($userId);

        // Renderiza la vista del perfil
        $this->renderViewPage('profile/show', [
            'user' => $user,
            'posts' => $posts
        ]);
    }

    /**
     * Muestra el formulario para editar el perfil
     */
    public function edit()
    {
        // Verifica que el usuario esté autenticado
        if (!isAuthenticated()) {
            redirect('/login');
        }

        // Obtiene los datos actuales del usuario
        $userId = authUserId();
        $userModel = new User();
        $user = $userModel->findById($userId);

        if (!$user) {
            redirect('/login');
        }

        // Renderiza la vista de edición del perfil
        $this->renderViewPage('profile/edit', [
            'user' => $user
        ]);
    }

    /**
     * Guarda los cambios del perfil
     */
    public function update()
    {
        // Comprueba autenticación
        if (!isAuthenticated()) {
            redirect('/login');
        }

        // Obtiene el usuario autenticado
        $userId = authUserId();
        $userModel = new User();

        // Recoge y valida los datos del formulario
        $name = trim($_POST['name'] ?? '');
        $bio = trim($_POST['bio'] ?? '');

        if (empty($name)) {
            setFlash('error', 'El nombre es obligatorio');
            redirect('/profile/edit');
        }

        // Actualiza los datos del usuario en la base de datos
        $updated = $userModel->updateUser($userId, [
            'name' => $name,
            'bio' => $bio
        ]);

        if ($updated) {
            // Sincroniza los datos de la sesión
            if (isset($_SESSION['user'])) {
                $_SESSION['user']['name'] = $name;
                $_SESSION['user']['bio'] = $bio;
            }
            
            setFlash('success', 'Perfil actualizado correctamente');
        } else {
            setFlash('error', 'Error al actualizar el perfil');
        }

        // Redirige al perfil
        redirect('/profile');
    }

    /**
     * Método auxiliar para renderizar vistas con layout
     */
    protected function renderViewPage(string $view, array $data = [])
    {
        extract($data);
        ob_start();
        require __DIR__ . '/../Views/' . $view . '.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/app.php';
    }
}
