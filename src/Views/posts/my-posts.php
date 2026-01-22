<div class="container mt-5">
    <h1 class="mb-4">Mis Posts</h1>
    <a href="/Projecte-Blog/public/my-posts/create" class="btn btn-success mb-3">+ Crear nuevo post</a>

    <?php if (empty($posts)): ?>
        <div class="alert alert-warning">
            No tienes posts creados aún.
        </div>
    <?php else: ?>
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Título</th>
                    <th>Estado</th>
                    <th>Publicado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?= htmlspecialchars($post['title']) ?></td>
                        <td>
                            <?php if($post['status'] === 'published'): ?>
                                <span class="badge bg-success">Publicado</span>
                            <?php elseif($post['status'] === 'draft'): ?>
                                <span class="badge bg-secondary">Borrador</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Archivado</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($post['published_at'] ?? '-') ?></td>
                        <td>
                            <a href="/Projecte-Blog/public/my-posts/<?= $post['id'] ?>/edit" class="btn btn-primary btn-sm">Editar</a>
                            <form method="post" action="/Projecte-Blog/public/my-posts/<?= $post['id'] ?>/delete" style="display:inline-block;">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este post?');">Eliminar</button>
                            </form>
                            <form method="post" action="/Projecte-Blog/public/my-posts/<?= $post['id'] ?>/publish" style="display:inline-block;">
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
