<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;
use App\Utils\Session;

class PostController extends Controller
{
    // Listado de posts públicos
    public function index()
    {
        $postModel = new Post();
        $posts = $postModel->getPublished();

        $content = $this->renderView('posts/index', ['posts' => $posts]);
        $this->renderLayout('layouts/app', ['content' => $content, 'title' => 'Posts']);
    }

    // Mostrar un post individual
    public function show(string $slug)
    {
        $postModel = new Post();
        $post = $postModel->findBySlug($slug);

        if (!$post) {
            http_response_code(404);
            echo "404 - Post no encontrado";
            return;
        }

        $content = $this->renderView('posts/show', ['post' => $post]);
        $this->renderLayout('layouts/app', ['content' => $content, 'title' => $post['title']]);
    }

    // Listado de posts del usuario autenticado
    public function myPosts()
    {
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /Projecte-Blog/public/login');
            exit;
        }

        $postModel = new Post();
        $posts = $postModel->getByUser($userId);

        $this->renderViewPage('posts/my-posts', ['posts' => $posts, 'userId' => $userId]);
    }

    // Mostrar formulario de creación
    public function create()
    {
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /Projecte-Blog/public/login');
            exit;
        }

        $this->renderViewPage('posts/create', []);
    }

    // Guardar post nuevo
    public function store()
    {
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /Projecte-Blog/public/login');
            exit;
        }

        $title = $_POST['title'] ?? '';
        $content = $_POST['content'] ?? '';

        $postModel = new Post();
        $slug = $postModel->generateSlug($title);

        $postModel->create([
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'author_id' => $userId,
            'status' => 'draft'
        ]);

        header('Location: /Projecte-Blog/public/my-posts');
    }

    // Mostrar formulario de edición
    public function edit(int $id)
    {
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /Projecte-Blog/public/login');
            exit;
        }

        $postModel = new Post();
        $post = $postModel->getById($id);

        if (!$post || $post['author_id'] != $userId) {
            http_response_code(403);
            echo "403 - No autorizado";
            exit;
        }

        $this->renderViewPage('posts/edit', ['post' => $post]);
    }

    // Guardar cambios de un post
    public function update(int $id)
    {
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /Projecte-Blog/public/login');
            exit;
        }

        $postModel = new Post();
        $post = $postModel->getById($id);

        if (!$post || $post['author_id'] != $userId) {
            http_response_code(403);
            echo "403 - No autorizado";
            exit;
        }

        $title = $_POST['title'] ?? '';
        $content = $_POST['content'] ?? '';
        $slug = $postModel->generateSlug($title);

        $postModel->updatePost($id, [
            'title' => $title,
            'slug' => $slug,
            'content' => $content
        ]);

        header('Location: /Projecte-Blog/public/my-posts');
    }

    // Eliminar post
    public function delete(int $id)
    {
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /Projecte-Blog/public/login');
            exit;
        }

        $postModel = new Post();
        $post = $postModel->getById($id);

        if ($post && $post['author_id'] == $userId) {
            $postModel->deletePost($id);
        }

        header('Location: /Projecte-Blog/public/my-posts');
    }

    // Publicar / Despublicar
    public function publish(int $id)
    {
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /Projecte-Blog/public/login');
            exit;
        }

        $postModel = new Post();
        $post = $postModel->getById($id);

        if ($post && $post['author_id'] == $userId) {
            $newStatus = $post['status'] === 'published' ? 'draft' : 'published';
            $postModel->toggleStatus($id, $newStatus);
        }

        header('Location: /Projecte-Blog/public/my-posts');
    }

    // Método base para renderizar la vista con layout
    protected function renderViewPage(string $view, array $data = [])
    {
        extract($data);
        ob_start();
        require __DIR__ . '/../Views/' . $view . '.php';
        $content = ob_get_clean();
        require __DIR__ . '/../Views/layouts/app.php';
    }
}
