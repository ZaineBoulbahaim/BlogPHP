<div class="container py-5">

    <h1 class="mb-4">Últimos posts</h1>

    <div class="row g-4">

        <?php foreach ($posts as $post): ?>

            <?php
                /**
                 * IMAGEN DE PORTADA (VERSIÓN SEGURA)
                 */
                $imageField = $post['featured_image'] ?? '';

                // Si el campo contiene una ruta completa, extraemos solo el nombre
                if (!empty($imageField) && str_contains($imageField, '/')) {
                    $imageField = basename($imageField);
                }

                // ✅ CORREGIDO: /uploads/posts/ (sin duplicar "posts")
                if (!empty($imageField) && $imageField !== 'default-post.png') {
                    $cover = baseUrl('/uploads/posts/' . $imageField);
                } else {
                    $cover = baseUrl('/assets/images/default-post.png');
                }
            ?>
            <?php
                /**
                 * AVATAR AUTOR
                 */
                $avatarField = $post['author_avatar'] ?? '';

                if (!empty($avatarField) && str_contains($avatarField, '/')) {
                    $avatarField = basename($avatarField);
                }

                if (!empty($avatarField)) {
                    $avatar = baseUrl('/assets/images/avatars/' . $avatarField);
                } else {
                    $avatar = baseUrl('/assets/images/default-avatar.png');
                }
            ?>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">

                    <!-- Imagen -->
                    <img
                        src="<?= htmlspecialchars($cover) ?>"
                        class="card-img-top"
                        style="height:200px; object-fit:cover;"
                        alt="<?= htmlspecialchars($post['title']) ?>"
                    >

                    <div class="card-body d-flex flex-column">

                        <!-- Título -->
                        <h5 class="card-title fw-bold">
                            <?= htmlspecialchars($post['title']) ?>
                        </h5>

                        <!-- Excerpt -->
                        <p class="card-text text-muted small flex-grow-1">
                            <?= htmlspecialchars(
                                $post['excerpt']
                                ?? mb_substr(strip_tags($post['content']), 0, 120) . '...'
                            ) ?>
                        </p>

                        <!-- Autor -->
                        <div class="d-flex align-items-center mb-3">
                            <img
                                src="<?= htmlspecialchars($avatar) ?>"
                                class="rounded-circle me-2"
                                width="36"
                                height="36"
                                alt="Avatar"
                            >
                            <div class="small">
                                <strong><?= htmlspecialchars($post['author_name']) ?></strong><br>
                                <span class="text-muted">
                                    <?= date('d M Y', strtotime($post['published_at'])) ?>
                                </span>
                            </div>
                        </div>

                        <!-- Botón -->
                        <a href="<?= baseUrl('/post/' . $post['slug']) ?>" class="btn btn-primary">
                            Leer más
                        </a>

                    </div>
                </div>
            </div>

        <?php endforeach; ?>

    </div>
</div>
