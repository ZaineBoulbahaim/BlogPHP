<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Home - Projecte Blog</title>
</head>
<body>

    <h1>Home del Blog</h1>

    <p>Si ves esto, el MVC funciona correctamente ✅</p>

    <?php if (!empty($posts)): ?>
        <h2>Listado de posts</h2>
        <ul>
            <?php foreach ($posts as $post): ?>
                <li>
                    <a href="/Projecte-Blog/public/post/<?= htmlspecialchars($post['slug']) ?>">
                        <?= htmlspecialchars($post['title']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No hay posts todavía.</p>
    <?php endif; ?>
    

</body>
</html>
