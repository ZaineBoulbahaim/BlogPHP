<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Projecte Blog' ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="<?= baseUrl('/assets/css/style.css') ?>">
    
    <style>
        /* Hacer que el footer sea sticky */
        html, body {
            height: 100%;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1 0 auto;
        }
        footer {
            flex-shrink: 0;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand fw-bold" href="<?= baseUrl('/') ?>">
                <i class="bi bi-journal-code"></i> Projecte Blog
            </a>
            
            <!-- Botón hamburguesa (móvil) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Menú -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Links izquierda -->
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= baseUrl('/') ?>">
                            <i class="bi bi-house-door"></i> Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= baseUrl('/posts') ?>">
                            <i class="bi bi-file-text"></i> Posts
                        </a>
                    </li>
                </ul>
                
                <!-- Links derecha -->
                <ul class="navbar-nav">
                    <?php if (isAuthenticated()): ?>
                        <!-- Usuario autenticado -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?= baseUrl('/my-posts/create') ?>">
                                <i class="bi bi-plus-circle"></i> Crear Post
                            </a>
                        </li>
                        
                        <!-- Dropdown usuario -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> 
                                <?= e(authUser()['name'] ?? 'Usuario') ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="<?= baseUrl('/my-posts') ?>">
                                        <i class="bi bi-journal-text"></i> Mis Posts
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= baseUrl('/profile') ?>">
                                        <i class="bi bi-person"></i> Mi Perfil
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="<?= baseUrl('/logout') ?>">
                                        <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <!-- Usuario invitado -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?= baseUrl('/login') ?>">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-light ms-2" href="<?= baseUrl('/register') ?>">
                                Registrarse
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- MENSAJES FLASH -->
    <?php if (hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            <i class="bi bi-check-circle"></i> <?= e(getFlash('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (hasFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            <i class="bi bi-exclamation-triangle"></i> <?= e(getFlash('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (hasFlash('info')): ?>
        <div class="alert alert-info alert-dismissible fade show m-3" role="alert">
            <i class="bi bi-info-circle"></i> <?= e(getFlash('info')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="container my-4">
        <?= $content ?? '' ?>
    </main>

    <!-- FOOTER STICKY -->
    <footer class="bg-dark text-white mt-5">
        <div class="container py-4">
            <div class="row">
                <!-- Columna 1 -->
                <div class="col-md-4 mb-3">
                    <h5 class="fw-bold">
                        <i class="bi bi-journal-code"></i> Projecte Blog
                    </h5>
                    <p class="text-light small">
                        Un blog desarrollado con PHP OOP, arquitectura MVC y buenas prácticas.
                    </p>
                </div>
                
                <!-- Columna 2 -->
                <div class="col-md-4 mb-3">
                    <h6 class="fw-bold">Enlaces</h6>
                    <ul class="list-unstyled">
                        <li><a href="<?= baseUrl('/') ?>" class="text-light text-decoration-none">Inicio</a></li>
                        <li><a href="<?= baseUrl('/posts') ?>" class="text-light text-decoration-none">Posts</a></li>
                        <?php if (isAuthenticated()): ?>
                            <li><a href="<?= baseUrl('/my-posts') ?>" class="text-light text-decoration-none">Mis Posts</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <!-- Columna 3 -->
                <div class="col-md-4 mb-3">
                    <h6 class="fw-bold">Redes Sociales</h6>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-light fs-4"><i class="bi bi-github"></i></a>
                        <a href="#" class="text-light fs-4"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-light fs-4"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Copyright -->
            <hr class="text-light">
            <div class="text-center small">
                <p class="mb-0">&copy; <?= date('Y') ?> Projecte Blog - Todos los derechos reservados</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script personalizado -->
    <script src="<?= baseUrl('/assets/js/app.js') ?>"></script>
</body>
</html>