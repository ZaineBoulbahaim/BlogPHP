<div class="container mt-5">
    <div class="card shadow-sm">
        <?php if (!empty($post['featured_image'])): ?>
            <img src="<?= htmlspecialchars($post['featured_image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($post['title']) ?>">
        <?php endif; ?>
        <div class="card-body">
            <h1 class="card-title"><?= htmlspecialchars($post['title']) ?></h1>
            <p class="text-muted mb-2">
                Publicado el <?= htmlspecialchars($post['published_at']) ?>
            </p>
            <hr>
            <div class="card-text" style="white-space: pre-line;">
                <?= htmlspecialchars($post['content']) ?>
            </div>
        </div>
    </div>
    <a href="/Projecte-Blog/public/posts" class="btn btn-secondary mt-3">← Volver a posts</a>
</div>
