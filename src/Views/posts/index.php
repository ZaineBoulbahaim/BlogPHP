<div class="container mt-5">
    <h1 class="mb-4">Listado de posts</h1>

    <!-- 🔍 Buscador y orden -->
    <form method="get" class="row g-2 mb-4">
        <div class="col-md-6">
            <input
                type="text"
                name="q"
                class="form-control"
                placeholder="Buscar por título o contenido..."
                value="<?= htmlspecialchars($q ?? '') ?>"
            >
        </div>
        <div class="col-md-3">
            <select name="order" class="form-select">
                <option value="desc" <?= ($order ?? '') === 'desc' ? 'selected' : '' ?>>Más recientes</option>
                <option value="asc" <?= ($order ?? '') === 'asc' ? 'selected' : '' ?>>Más antiguos</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary w-100">Filtrar</button>
        </div>
    </form>

    <?php if (empty($posts)): ?>
        <div class="alert alert-warning">
            No hay posts publicados.
        </div>
    <?php else: ?>
        <!-- 📄 Listado de posts 3x3 -->
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($posts as $post): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                        
                        <!-- Imagen de portada -->
                        <?php
                            $imageField = $post['featured_image'] ?? '';

                            // Si el campo contiene una ruta completa, extraemos solo el nombre
                            if (!empty($imageField) && str_contains($imageField, '/')) {
                                $imageField = basename($imageField);
                            }
                            // usar baseUrl() y /uploads/posts/
                            if (!empty($imageField) && $imageField !== 'default-post.png') {
                                $cover = baseUrl('/uploads/posts/' . $imageField);
                            } else {
                                $cover = baseUrl('/assets/images/default-post.png');
                            }
                        ?>
                        <img src="<?= e($cover) ?>" class="card-img-top" style="height:180px; object-fit:cover;" alt="<?= e($post['title']) ?>">
                        <div class="card-body d-flex flex-column">
                            <!-- Autor -->
                            <div class="d-flex align-items-center mb-3">
                                <?php
                                $avatar = !empty($post['author_avatar'])
                                    ? baseUrl('/assets/images/avatars/' . basename($post['author_avatar']))
                                    : baseUrl('/assets/images/default-avatar.png');
                                $authorName = $post['author_name'] ?? 'Autor desconocido';
                                ?>
                                <img src="<?= htmlspecialchars($avatar) ?>"
                                     alt="<?= htmlspecialchars($authorName) ?>"
                                     class="rounded-circle me-2 border"
                                     width="40" height="40">
                                <div>
                                    <strong><?= htmlspecialchars($authorName) ?></strong><br>
                                    <small class="text-muted">
                                        <?= !empty($post['published_at']) ? date('d M Y', strtotime($post['published_at'])) : 'No publicado' ?>
                                    </small>
                                </div>
                            </div>

                            <!-- Título y extracto -->
                            <h5 class="card-title"><?= htmlspecialchars($post['title']) ?></h5>
                            <p class="card-text text-truncate">
                                <?= htmlspecialchars($post['excerpt'] ?? substr($post['content'], 0, 120)) ?>...
                            </p>

                            <a href="<?= baseUrl('/post/' . $post['slug']) ?>" class="btn btn-primary">
                                Leer más
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- 📄 Paginación -->
        <?php if ($totalPages > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                            <a class="page-link"
                               href="?page=<?= $i ?>&q=<?= urlencode($q ?? '') ?>&order=<?= $order ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>