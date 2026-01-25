<?php
use App\Utils\Csrf;
?>

<div class="container mt-5">
    <h1 class="mb-4">Editar post</h1>

    <!-- Mostrar errores si existen -->
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- ✅ AGREGADO baseUrl() -->
    <form method="POST"
          action="<?= baseUrl('/my-posts/' . $post['id'] . '/update') ?>"
          enctype="multipart/form-data">

        <!-- CSRF -->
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
                value="<?= htmlspecialchars($post['title']) ?>"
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
            ><?= htmlspecialchars($post['content']) ?></textarea>
        </div>

        <!-- ✅ VISTA PREVIA DE IMAGEN ACTUAL -->
        <?php if (!empty($post['featured_image'])): ?>
            <div class="mb-3">
                <label class="form-label">Imagen actual:</label><br>
                <?php
                    $imageField = $post['featured_image'] ?? '';

                    // Si el campo contiene una ruta completa (error de guardado), extraemos solo el nombre final
                    if (str_contains($imageField, '/')) {
                        $imageField = basename($imageField);
                    }

                    // Decidir la ruta basándonos solo en el nombre del archivo
                    if (!empty($imageField) && $imageField !== 'default-post.png') {
                        $currentImage = baseUrl('/storage/uploads/posts/' . $imageField);
                    } else {
                        $currentImage = baseUrl('/assets/images/default-post.png');
                    }
                ?>
                <img src="<?= e($currentImage) ?>" 
                     alt="Imagen actual" 
                     style="max-width: 300px; height: auto; border: 1px solid #ddd; border-radius: 8px;">
            </div>
        <?php endif; ?>

        <!-- ✅ CAMPO PARA SUBIR NUEVA IMAGEN -->
        <div class="mb-3">
            <label for="featured_image" class="form-label">
                Cambiar imagen (opcional)
            </label>
            <input
                type="file"
                class="form-control"
                id="featured_image"
                name="featured_image"
                accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
            >
            <small class="text-muted">Formatos: JPG, PNG, GIF, WEBP. Máximo 5MB.</small>
        </div>

        <button type="submit" class="btn btn-primary">
            Guardar cambios
        </button>

        <a href="<?= baseUrl('/my-posts') ?>" class="btn btn-secondary">
            Cancelar
        </a>
    </form>
</div>