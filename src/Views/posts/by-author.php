<div class="container mt-5">
    <!-- Título con el nombre del autor -->
    <h2>Posts de <?= e($author['name']) ?></h2>
    <!-- Biografía del autor, o mensaje por defecto si no tiene -->
    <p class="text-muted"><?= e($author['bio'] ?? 'Sin biografía') ?></p>

    <?php if (empty($posts)): ?>
        <!-- Mensaje si el autor no tiene posts -->
        <div class="alert alert-info">Este autor aún no ha publicado posts.</div>
    <?php else: ?>
        <!-- Lista de posts en tarjetas responsivas -->
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($posts as $post): ?>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body">
                            <!-- Título del post -->
                            <h5 class="card-title"><?= e($post['title']) ?></h5>
                            <!-- Extracto del post -->
                            <p class="card-text"><?= e($post['excerpt'] ?? '') ?></p>
                            <!-- Enlace al post completo -->
                            <a href="<?= baseUrl('/post/' . $post['slug']) ?>" class="btn btn-primary">Leer más</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
