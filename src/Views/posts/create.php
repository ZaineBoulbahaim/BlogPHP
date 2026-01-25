<?php
use App\Utils\Csrf;
?>

<div class="container mt-5">
    <h1 class="mb-4">Crear nuevo post</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- ✅ AGREGADO enctype y baseUrl() -->
    <form method="POST"
          action="<?= baseUrl('/my-posts') ?>"
          enctype="multipart/form-data">

        <!-- CSRF TOKEN -->
        <?= csrfField() ?>

        <div class="mb-3">
            <label for="title" class="form-label">Título</label>
            <input
                type="text"
                class="form-control"
                id="title"
                name="title"
                required
                minlength="5"
                maxlength="200"
                value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
            >
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Contenido</label>
            <textarea
                class="form-control"
                id="content"
                name="content"
                rows="8"
                required
                minlength="50"
            ><?= htmlspecialchars($_POST['content'] ?? '') ?></textarea>
        </div>

        <!-- ✅ CAMPO DE IMAGEN MEJORADO -->
        <div class="mb-3">
            <label for="featured_image" class="form-label">Imagen destacada (opcional)</label>
            <input
                type="file"
                class="form-control"
                id="featured_image"
                name="featured_image"
                accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
            >
            <small class="text-muted">Formatos: JPG, PNG, GIF, WEBP. Máximo 5MB.</small>
        </div>

        <button type="submit" class="btn btn-success">
            Crear Post
        </button>

        <a href="<?= baseUrl('/my-posts') ?>" class="btn btn-secondary">
            Cancelar
        </a>
    </form>
</div>