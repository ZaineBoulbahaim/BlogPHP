<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Post;

/**
 * Controlador encargado del perfil de usuario
 */
class ProfileController
{
    /**
     * Muestra el perfil del usuario autenticado
     */
    public function show()
    {
        // Si no hay usuario logueado, redirigimos al login
        if (!auth()) {
            redirect('/login');
        }

        // Usuario autenticado (helper auth())
        $user = auth();

        // Obtenemos los posts del usuario
        $postModel = new Post();
        $posts = $postModel->getByUser($user['id']);

        // Cargamos la vista del perfil
        view('profile/show', [
            'user'  => $user,
            'posts' => $posts
        ]);
    }

    /**
     * Muestra el formulario para editar el perfil
     */
    public function edit()
    {
        // Comprobamos autenticación
        if (!auth()) {
            redirect('/login');
        }

        // Cargamos vista con los datos actuales del usuario
        view('profile/edit', [
            'user' => auth()
        ]);
    }

    /**
     * Guarda los cambios del perfil
     */
    public function update()
    {
        // Seguridad: solo usuarios logueados
        if (!auth()) {
            redirect('/login');
        }

        // Modelo User
        $userModel = new User();

        // Actualizamos nombre y biografía
        $userModel->update(auth()['id'], [
            'name' => $_POST['name'],
            'bio'  => $_POST['bio']
        ]);

        // Volvemos al perfil
        redirect('/profile');
    }
}
