<?php
use App\Controllers\HomeController;
use App\Controllers\PostController;
use App\Controllers\AuthController;
use App\Controllers\ProfileController;


$router->get('/', [HomeController::class, 'index']);
$router->get('/posts', [PostController::class, 'index']);
$router->get('/post/{slug}', [PostController::class, 'show']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/forgot-password', [AuthController::class, 'showForgotPassword']);
$router->post('/forgot-password', [AuthController::class, 'sendResetLink']);
// Formulario de cambio de contraseña
$router->get('/reset-password', [\App\Controllers\AuthController::class, 'showResetPassword']);
$router->post('/reset-password', [\App\Controllers\AuthController::class, 'resetPassword']);

// Posts del usuario autenticado
$router->get('/my-posts', [PostController::class, 'myPosts']);
$router->get('/my-posts/create', [PostController::class, 'create']);
$router->post('/my-posts', [PostController::class, 'store']);
$router->get('/my-posts/{id}/edit', [PostController::class, 'edit']);
$router->post('/my-posts/{id}/update', [PostController::class, 'update']);
$router->post('/my-posts/{id}/delete', [PostController::class, 'delete']);
$router->post('/my-posts/{id}/publish', [PostController::class, 'publish']);

// Rutas de perfil
$router->get('/profile', [ProfileController::class, 'show']);
$router->get('/profile/edit', [ProfileController::class, 'edit']);
$router->post('/profile/update', [ProfileController::class, 'update']);
