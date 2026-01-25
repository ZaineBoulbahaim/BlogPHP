<div class="container mt-5">
    <h1 class="mb-4">Mis Posts</h1>
    <a href="<?= baseUrl('/my-posts/create') ?>" class="btn btn-success mb-3">+ Crear nuevo post</a>

    <?php if (empty($posts)): ?>
        <div class="alert alert-warning">
            No tienes posts creados aún.
        </div>
    <?php else: ?>
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Imagen</th>
                    <th>Título</th>
                    <th>Estado</th>
                    <th>Publicado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <!-- ✅ MINIATURA DE LA IMAGEN -->
                        <td>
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
                                 alt="<?= e($post['title']) ?>" 
                                 style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;">
                        </td>

                        <!-- Título del post -->
                        <td><?= htmlspecialchars($post['title']) ?></td>

                        <!-- Estado del post -->
                        <td>
                            <?php if($post['status'] === 'published'): ?>
                                <span class="badge bg-success">Publicado</span>
                            <?php elseif($post['status'] === 'draft'): ?>
                                <span class="badge bg-secondary">Borrador</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Archivado</span>
                            <?php endif; ?>
                        </td>

                        <!-- Fecha de publicación -->
                        <td>
                            <?php if ($post['status'] === 'published' && !empty($post['published_at'])): ?>
                                <?= formatDate($post['published_at'], 'd/m/Y H:i') ?>
                            <?php else: ?>
                                <span class="text-muted">No publicado</span>
                            <?php endif; ?>
                        </td>

                        <!-- Acciones -->
                        <td>
                            <!-- Botón Editar -->
                            <a href="<?= baseUrl('/my-posts/' . $post['id'] . '/edit') ?>" class="btn btn-primary btn-sm">
                                Editar
                            </a>
                            
                            <!-- Formulario Eliminar -->
                            <form method="POST" 
                                  action="<?= baseUrl('/my-posts/' . $post['id'] . '/delete') ?>" 
                                  style="display:inline-block;">
                                <?= csrfField() ?>
                                <button type="submit" 
                                        class="btn btn-danger btn-sm" 
                                        onclick="return confirm('¿Estás seguro de eliminar este post?');">
                                    Eliminar
                                </button>
                            </form>
                            
                            <!-- Formulario Publicar/Despublicar -->
                            <form method="POST" 
                                  action="<?= baseUrl('/my-posts/' . $post['id'] . '/publish') ?>" 
                                  style="display:inline-block;">
                                <?= csrfField() ?>
                                <button type="submit" class="btn btn-warning btn-sm">
                                    <?= $post['status'] === 'published' ? 'Despublicar' : 'Publicar' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>