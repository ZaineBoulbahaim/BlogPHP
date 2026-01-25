<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;

/**
 * Controlador encargado de la página principal y la búsqueda
 */
class HomeController extends Controller
{
    public function index()
    {
        // Obtiene los últimos posts para la página de inicio
        $postModel = new Post();
        $posts = $postModel->getRecent(6);

        // Renderiza la vista principal con los posts
        $content = $this->renderView('home/index', [
            'posts' => $posts
        ]);

        // Inserta el contenido dentro del layout principal
        $this->renderLayout('layouts/app', [
            'content' => $content,
            'title' => 'Inicio'
        ]);
    }

    // Busqueda
    public function search()
    {
        // Recoge y limpia el texto de búsqueda
        $query = trim($_GET['q'] ?? '');

        // Redirige si la búsqueda está vacía
        if (empty($query)) {
            redirect('/');
        }

        // Busca posts que coincidan con el término introducido
        $postModel = new \App\Models\Post();
        $posts = $postModel->search($query);

        // Muestra la vista de resultados de búsqueda
        $this->renderViewPage('home/search', [
            'query' => $query,
            'posts' => $posts
        ]);
    }
}
