<div class="container mt-5">
    <h1 class="mb-4">Listado de posts</h1>

    <?php if (empty($posts)): ?>
        <div class="alert alert-warning">
            No hay posts publicados.
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 g-4">
            <?php foreach ($posts as $post): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <?php if (!empty($post['featured_image'])): ?>
                            <img src="<?= htmlspecialchars($post['featured_image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($post['title']) ?>">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($post['title']) ?></h5>
                            <p class="card-text text-truncate"><?= htmlspecialchars($post['excerpt'] ?? substr($post['content'], 0, 120)) ?>...</p>
                            <a href="/Projecte-Blog/public/post/<?= htmlspecialchars($post['slug']) ?>" class="btn btn-primary btn-sm">Leer más</a>
                        </div>
                        <div class="card-footer text-muted">
                            Publicado: <?= htmlspecialchars($post['published_at']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
