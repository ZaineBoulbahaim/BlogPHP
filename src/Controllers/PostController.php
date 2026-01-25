<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;
use App\Utils\Session;

/**
 * Controlador encargado de la gestión completa de posts
 */
class PostController extends Controller
{
    // Listado de posts públicos con paginación y filtros
    public function index()
    {
        // Instancia del modelo Post
        $postModel = new Post();

        // Parámetros recibidos por GET
        $page  = max(1, (int) ($_GET['page'] ?? 1));
        $q     = trim($_GET['q'] ?? '');
        $order = $_GET['order'] ?? 'desc';

        // Configuración de la paginación
        $perPage = 9;
        $offset  = ($page - 1) * $perPage;

        // Obtiene posts publicados según filtros
        $totalPosts = $postModel->countPublishedFiltered($q);
        $posts = $postModel->getPublishedPaginated(
            $perPage,
            $offset,
            $q,
            $order
        );

        // Calcula el total de páginas
        $totalPages = (int) ceil($totalPosts / $perPage);

        // Renderiza la vista del listado
        $content = $this->renderView('posts/index', [
            'posts'        => $posts,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'q'            => $q,
            'order'        => $order
        ]);

        // Inserta la vista dentro del layout
        $this->renderLayout('layouts/app', [
            'content' => $content,
            'title'   => 'Posts'
        ]);
    }

    // Mostrar un post individual
    public function show(string $slug)
    {
        // Obtiene el post por su slug
        $postModel = new Post();
        $post = $postModel->getBySlug($slug);

        // Comprueba que el post exista y esté publicado
        if (!$post || $post['status'] !== 'published') {
            http_response_code(404);
            require __DIR__ . '/../Views/errors/404.php';
            exit;
        }

        // Incrementa el contador de visualizaciones
        $postModel->incrementViews($post['id']);
        
        // Recarga el post con los datos actualizados
        $post = $postModel->getBySlug($slug);

        // Obtiene el autor del post
        $userModel = new \App\Models\User();
        $author = $userModel->findById($post['author_id']);

        // Renderiza la vista del post
        $this->renderViewPage('posts/show', [
            'post' => $post,
            'author' => $author
        ]);
    }

    // Listado de posts del usuario autenticado
    public function myPosts()
    {
        // Obtiene el ID del usuario desde la sesión
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /Projecte-Blog/public/login');
            exit;
        }

        // Obtiene los posts del usuario
        $postModel = new Post();
        $posts = $postModel->getByUser($userId);

        // Renderiza la vista de posts del usuario
        $this->renderViewPage('posts/my-posts', ['posts' => $posts, 'userId' => $userId]);
    }

    // Mostrar formulario de creación
    public function create()
    {
        // Verifica que el usuario esté autenticado
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /Projecte-Blog/public/login');
            exit;
        }

        // Muestra el formulario de creación
        $this->renderViewPage('posts/create', []);
    }

    // Guardar post nuevo
    public function store()
    {
        // Comprueba autenticación
        if (!isAuthenticated()) {
            redirect('/login');
        }

        $userId = authUserId();

        // Verificar CSRF
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Token CSRF inválido');
            redirect('/my-posts/create');
        }

        // Recoge los datos del formulario
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $excerpt = trim($_POST['excerpt'] ?? '');

        // Validaciones de los datos
        $errors = [];

        if (strlen($title) < 5) {
            $errors[] = 'El título debe tener al menos 5 caracteres';
        }

        if (strlen($content) < 50) {
            $errors[] = 'El contenido debe tener al menos 50 caracteres';
        }

        if (!empty($errors)) {
            setFlash('error', implode('. ', $errors));
            redirect('/my-posts/create');
        }

        // Genera un slug único
        $postModel = new Post();
        $slug = $postModel->generateSlug($title);

        // Genera excerpt automáticamente si está vacío
        if (empty($excerpt)) {
            $excerpt = generateExcerpt($content, 150);
        }

        // Procesa la imagen destacada
        $featuredImage = null;
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $featuredImage = \App\Services\FileUploadService::uploadPostImage($_FILES['featured_image']);
            
            if (!$featuredImage) {
                setFlash('error', 'Error al subir la imagen. Verifica el formato y tamaño.');
                redirect('/my-posts/create');
            }
        }

        // Crea el post en la base de datos
        $postModel->create([
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'excerpt' => $excerpt,
            'author_id' => $userId,
            'featured_image' => $featuredImage,
            'status' => 'draft'
        ]);

        setFlash('success', 'Post creado correctamente');
        redirect('/my-posts');
    }

    /**
     * Mostrar formulario de edición de un post
     */
    public function edit(int $id)
    {
        // Comprueba usuario autenticado
        $userId = Session::get('user_id');
        if (!$userId) {
            header('Location: /Projecte-Blog/public/login');
            exit;
        }

        // Obtiene el post a editar
        $postModel = new Post();
        $post = $postModel->getById($id);

        // Verifica que el post sea del autor
        if (!$post || $post['author_id'] !== $userId) {
            http_response_code(403);
            echo '403 - No autorizado';
            exit;
        }

        // Renderiza el formulario de edición
        $this->renderViewPage('posts/edit', [
            'post' => $post,
            'errors' => []
        ]);
    }

    /**
     * Guardar cambios de un post
     */
    public function update(int $id)
    {
        // Comprueba autenticación
        if (!isAuthenticated()) {
            redirect('/login');
        }

        $userId = authUserId();

        // Verificar CSRF
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Token CSRF inválido');
            redirect('/my-posts/' . $id . '/edit');
        }

        // Obtiene el post actual
        $postModel = new Post();
        $post = $postModel->getById($id);

        // Verifica propiedad del post
        if (!$post || $post['author_id'] !== $userId) {
            http_response_code(403);
            echo '403 - No autorizado';
            exit;
        }

        // Recoge datos actualizados
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $excerpt = trim($_POST['excerpt'] ?? '');

        // Validaciones
        $errors = [];

        if (strlen($title) < 5) {
            $errors[] = 'El título debe tener al menos 5 caracteres';
        }

        if (strlen($content) < 50) {
            $errors[] = 'El contenido debe tener al menos 50 caracteres';
        }

        if (!empty($errors)) {
            setFlash('error', implode('. ', $errors));
            redirect('/my-posts/' . $id . '/edit');
        }

        // Regenera el slug
        $slug = $postModel->generateSlug($title);

        // Genera excerpt automáticamente si está vacío
        if (empty($excerpt)) {
            $excerpt = generateExcerpt($content, 150);
        }

        // Datos a actualizar
        $dataToUpdate = [
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'excerpt' => $excerpt
        ];

        // Procesa nueva imagen si existe
        if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
            $newImage = \App\Services\FileUploadService::uploadPostImage($_FILES['featured_image']);
            
            if ($newImage) {
                if (!empty($post['featured_image'])) {
                    \App\Services\FileUploadService::deletePostImage($post['featured_image']);
                }
                $dataToUpdate['featured_image'] = $newImage;
            } else {
                setFlash('error', 'Error al subir la imagen. Verifica el formato y tamaño.');
                redirect('/my-posts/' . $id . '/edit');
            }
        }

        // Actualiza el post
        $postModel->updatePost($id, $dataToUpdate);

        setFlash('success', 'Post actualizado correctamente');
        redirect('/my-posts');
    }

    /**
     * Eliminar un post
     */
    public function delete(int $id)
    {
        // 1️⃣ Comprobar autenticación
        if (!isAuthenticated()) {
            redirect('/login');
        }

        $userId = authUserId();

        // 2️⃣ Validar token CSRF
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            echo "Error: Token CSRF inválido";
            exit;
        }

        // 3️⃣ Obtener el post y verificar propiedad
        $postModel = new Post();
        $post = $postModel->getById($id);

        if (!$post || $post['author_id'] !== $userId) {
            http_response_code(403);
            echo '403 - No autorizado';
            exit;
        }

        // 4️⃣ Eliminar el post
        $postModel->deletePost($id);

        // 5️⃣ Mensaje de éxito y redirección
        setFlash('success', 'Post eliminado correctamente');
        redirect('/my-posts');
    }

    /**
     * Publicar / Despublicar un post
     */
    public function publish(int $id)
    {
        // 1️⃣ Comprobar autenticación
        if (!isAuthenticated()) {
            redirect('/login');
        }

        $userId = authUserId();

        // 2️⃣ Validar token CSRF
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            echo "Error: Token CSRF inválido";
            exit;
        }

        // 3️⃣ Obtener el post y verificar propiedad
        $postModel = new Post();
        $post = $postModel->getById($id);

        if (!$post || $post['author_id'] != $userId) {
            http_response_code(403);
            echo "403 - No autorizado";
            exit;
        }

        // 4️⃣ Alterna el estado del post
        $newStatus = $post['status'] === 'published' ? 'draft' : 'published';
        $postModel->toggleStatus($id, $newStatus);

        // 5️⃣ Mensaje de éxito y redirección
        setFlash('success', $newStatus === 'published' ? 'Post publicado correctamente' : 'Post despublicado');
        redirect('/my-posts');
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

    // Listado de posts por autor
    public function byAuthor(int $id)
    {
        // Obtiene el autor
        $userModel = new User();
        $author = $userModel->findById($id);

        if (!$author) {
            http_response_code(404);
            echo "404 - Autor no encontrado";
            exit;
        }

        // Obtiene los posts del autor
        $postModel = new Post();
        $posts = $postModel->getByUser($id);

        // Filtra solo los posts publicados
        $posts = array_filter($posts, fn($p) => $p['status'] === 'published');

        // Renderiza la vista por autor
        $this->renderViewPage('posts/by-author', [
            'author' => $author,
            'posts' => $posts
        ]);
    }
}
