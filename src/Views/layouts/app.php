<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Projecte Blog' ?></title>
    <link rel="stylesheet" href="/Projecte-Blog/public/assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<header>
    <nav>
        <a href="/Projecte-Blog/public">Home</a>
        <a href="/Projecte-Blog/public/posts">Posts</a>
        <a href="/Projecte-Blog/public/login">Login</a>
        <a href="/Projecte-Blog/public/register">Register</a>
    </nav>
</header>

<main>
    <!-- Aquí se carga la vista específica -->
    <?= $content ?? '' ?>
</main>

<footer>
    <p>&copy; <?= date('Y') ?> Projecte Blog</p>
</footer>

<script src="/Projecte-Blog/public/assets/js/app.js"></script>
</body>
</html>
