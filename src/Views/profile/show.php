<div class="container mt-5">

    <!-- HEADER PERFIL -->
    <div class="card shadow-sm border-0 rounded-4 p-4 mb-4 text-center">

        <?php
            $avatar = !empty($user['avatar'])
                ? baseUrl('/assets/images/avatars/' . $user['avatar'])
                : baseUrl('/assets/images/default-avatar.png');
        ?>

        <img src="<?= e($avatar) ?>"
             class="rounded-circle mx-auto mb-3"
             width="150" height="150"
             style="object-fit:cover;"
             alt="Avatar de <?= e($user['name']) ?>">

        <h2 class="mb-1"><?= e($user['name']) ?></h2>

        <?php if (!empty($user['bio'])): ?>
            <p class="text-muted"><?= nl2br(e($user['bio'])) ?></p>
        <?php else: ?>
            <p class="text-muted fst-italic">Este usuario aún no ha escrito una biografía.</p>
        <?php endif; ?>

        <!-- ✅ CORREGIDO: Usar baseUrl() -->
        <a href="<?= baseUrl('/profile/edit') ?>" class="btn btn-outline-primary btn-sm mt-2">
            Editar perfil
        </a>
    </div>

    <!-- ESTADÍSTICAS -->
    <div class="row text-center mb-5">
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0 rounded-4 p-3">
                <h3><?= count($posts) ?></h3>
                <small class="text-muted">Posts creados</small>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <?php
                $views = array_sum(array_map(
                    fn($p) => (int)($p['views_count'] ?? 0),
                    $posts
                ));
            ?>
            <div class="card shadow-sm border-0 rounded-4 p-3">
                <h3><?= $views ?></h3>
                <small class="text-muted">Visualizaciones totales</small>
            </div>
        </div>
    </div>

    <!-- LISTADO DE POSTS -->
    <h3 class="mb-3">Mis posts</h3>

    <?php if (empty($posts)): ?>
        <div class="alert alert-info">
            Aún no has creado ningún post. <a href="<?= baseUrl('/my-posts/create') ?>">Crear uno ahora</a>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($posts as $post): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">

                        <?php
    // Limpiamos el nombre de la imagen por si trae espacios o basura
    $imageName = trim($post['featured_image'] ?? '');

    // Si contiene ruta completa, extraemos solo el nombre
    if (!empty($imageName) && str_contains($imageName, '/')) {
        $imageName = basename($imageName);
    }

    // ✅ CORREGIDO: /uploads/posts/ en lugar de /assets/images/posts/
    if (!empty($imageName) && $imageName !== 'default-post.png') {
        $cover = baseUrl('/uploads/posts/' . $imageName);
    } else {
        $cover = baseUrl('/assets/images/default-post.png');
    }
?>
                        <img src="<?= e($cover) ?>"
                             class="card-img-top"
                             style="height:180px; object-fit:cover;"
                             alt="<?= e($post['title']) ?>">

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                <?= e($post['title']) ?>
                            </h5>

                            <span class="badge mb-2 bg-<?= 
                                $post['status'] === 'published'
                                    ? 'success'
                                    : ($post['status'] === 'draft'
                                        ? 'secondary'
                                        : 'warning text-dark')
                            ?>">
                                <?= ucfirst($post['status']) ?>
                            </span>

                            <!-- ✅ CORREGIDO: Usar baseUrl() -->
                            <a href="<?= baseUrl('/post/' . e($post['slug'])) ?>"
                               class="btn btn-primary btn-sm mt-auto">
                                Ver post
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>