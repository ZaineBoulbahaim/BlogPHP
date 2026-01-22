<?php
/**
 * Vista del perfil de usuario
 * Muestra datos personales y listado de posts
 */
?>

<style>
.profile-card {
    max-width: 800px;
    margin: auto;
}
</style>

<div class="profile-card">

    <!-- Nombre del usuario -->
    <h1><?= htmlspecialchars($user['name']) ?></h1>

    <!-- Biografía -->
    <p><?= nl2br(htmlspecialchars($user['bio'])) ?></p>

    <!-- Botón para editar perfil -->
    <a href="/profile/edit" class="btn btn-primary mb-3">
        Editar perfil
    </a>

    <hr>

    <!-- Listado de posts del usuario -->
    <h3>Mis posts</h3>

    <?php if (empty($posts)): ?>
        <!-- Si no tiene posts -->
        <p>No has creado ningún post todavía.</p>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($posts as $post): ?>
                <li class="list-group-item d-flex justify-content-between">

                    <!-- Título del post -->
                    <?= htmlspecialchars($post['title']) ?>

                    <!-- Estado del post -->
                    <span class="badge bg-<?= $post['status'] === 'published' ? 'success' : 'secondary' ?>">
                        <?= $post['status'] ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</div>
