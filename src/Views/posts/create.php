<div class="container mt-5">
    <h1 class="mb-4">Crear nuevo post</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="/Projecte-Blog/public/my-posts" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">Título</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Contenido</label>
            <textarea class="form-control" id="content" name="content" rows="8" required></textarea>
        </div>

        <div class="mb-3">
            <label for="featured_image" class="form-label">Imagen destacada</label>
            <input type="file" class="form-control" id="featured_image" name="featured_image">
        </div>

        <button type="submit" class="btn btn-success">Crear Post</button>
        <a href="/Projecte-Blog/public/my-posts" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
