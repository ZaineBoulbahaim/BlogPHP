<div class="container mt-5">
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <?php
            $imageField = $post['featured_image'] ?? '';

            // Si el campo contiene una ruta completa (error de guardado), extraemos solo el nombre final
            if (str_contains($imageField, '/')) {
                $imageField = basename($imageField);
            }

            // Ahora decidimos la ruta basándonos solo en el nombre del archivo
            // ✅ ACTUALIZADO: buscar primero en storage/uploads/posts/
            if (!empty($imageField) && $imageField !== 'default-post.png') {
                $cover = baseUrl('/uploads/posts/' . $imageField);
            } else {
                $cover = baseUrl('/assets/images/default-post.png');
            }
        ?>
        <img src="<?= e($cover) ?>"
             class="card-img-top post-cover"
             alt="<?= e($post['title']) ?>">

        <div class="card-body">
            <!-- Autor y Metadata -->
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center">
                    <?php
                        $avatar = !empty($author['avatar'])
                            ? baseUrl('/assets/images/avatars/' . $author['avatar'])
                            : baseUrl('/assets/images/default-avatar.png');
                    ?>
                    <img src="<?= e($avatar) ?>" 
                         alt="<?= e($author['name']) ?>"
                         class="rounded-circle me-2 border" 
                         width="50" 
                         height="50"
                         style="object-fit: cover;">
                    <div>
                        <strong>
                            <a href="<?= baseUrl('/author/' . $author['id']) ?>" class="text-decoration-none">
                                <?= e($author['name']) ?>
                            </a>
                        </strong><br>
                        <small class="text-muted">
                            <?= formatDate($post['published_at'], 'd M Y') ?>
                        </small>
                    </div>
                </div>
                
                <!-- Visualizaciones -->
                <div class="text-muted small">
                    <i class="bi bi-eye"></i> <?= number_format($post['views_count'] ?? 0) ?> vistas
                </div>
            </div>

            <!-- Título -->
            <h1 class="card-title mb-3"><?= e($post['title']) ?></h1>

            <!-- Excerpt (si existe) -->
            <?php if (!empty($post['excerpt'])): ?>
                <p class="text-muted fst-italic mb-3"><?= e($post['excerpt']) ?></p>
            <?php endif; ?>

            <!-- Contenido -->
            <div class="card-text">
                <?= nl2br(e($post['content'])) ?>
            </div>

            <!-- Botón volver -->
            <div class="mt-4">
                <a href="<?= baseUrl('/posts') ?>" class="btn btn-outline-secondary">
                    ← Volver al listado
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Ajuste de portada */
.post-cover {
    width: 100%;
    height: 400px;
    object-fit: cover;
}
</style>