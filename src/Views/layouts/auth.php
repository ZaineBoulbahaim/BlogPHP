<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <!-- Título dinámico de la página, por defecto 'Autenticación' -->
    <title><?= $title ?? 'Autenticación' ?></title>
    <!-- CSS principal del proyecto -->
    <link rel="stylesheet" href="/Projecte-Blog/public/assets/css/style.css">
</head>
<body>

<main>
    <!-- Encabezado principal de la página -->
    <h1><?= $title ?? 'Autenticación' ?></h1>
    <!-- Contenido de la vista que se inyecta desde el controlador -->
    <?= $content ?? '' ?>
</main>

<!-- JS principal del proyecto -->
<script src="/Projecte-Blog/public/assets/js/app.js"></script>
</body>
</html>
