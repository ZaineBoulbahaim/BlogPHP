<?php

use App\Controllers\HomeController;
use App\Controllers\PostController;
use App\Controllers\AuthController;
use App\Controllers\ProfileController;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestMiddleware;
use App\Middleware\OwnerMiddleware;

// ====================================
// RUTAS PÚBLICAS (sin middleware)
// ====================================

$router->get('/', [HomeController::class, 'index']);
$router->get('/posts', [PostController::class, 'index']);
$router->get('/post/{slug}', [PostController::class, 'show']);
$router->get('/author/{id}', [PostController::class, 'byAuthor']);
$router->get('/search', [HomeController::class, 'search']);

// ====================================
// RUTAS DE AUTENTICACIÓN (solo invitados)
// ====================================

$router->get('/login', [AuthController::class, 'showLogin'], [GuestMiddleware::class]);
$router->post('/login', [AuthController::class, 'login'], [GuestMiddleware::class]);

$router->get('/register', [AuthController::class, 'showRegister'], [GuestMiddleware::class]);
$router->post('/register', [AuthController::class, 'register'], [GuestMiddleware::class]);

$router->get('/forgot-password', [AuthController::class, 'showForgotPassword'], [GuestMiddleware::class]);
$router->post('/forgot-password', [AuthController::class, 'sendResetLink'], [GuestMiddleware::class]);

$router->get('/reset-password', [AuthController::class, 'showResetPassword'], [GuestMiddleware::class]);
$router->post('/reset-password', [AuthController::class, 'resetPassword'], [GuestMiddleware::class]);

// ====================================
// LOGOUT (usuarios autenticados)
// ====================================

$router->get('/logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);

// ====================================
// GESTIÓN DE POSTS (requiere autenticación + ownership)
// ====================================

$router->get('/my-posts', [PostController::class, 'myPosts'], [AuthMiddleware::class]);
$router->get('/my-posts/create', [PostController::class, 'create'], [AuthMiddleware::class]);
$router->post('/my-posts', [PostController::class, 'store'], [AuthMiddleware::class]);

// ✅ CON OWNERMIDDLEWARE (verificar que eres el dueño)
$router->get('/my-posts/{id}/edit', [PostController::class, 'edit'], [AuthMiddleware::class, OwnerMiddleware::class]);
$router->post('/my-posts/{id}/update', [PostController::class, 'update'], [AuthMiddleware::class, OwnerMiddleware::class]);
$router->post('/my-posts/{id}/delete', [PostController::class, 'delete'], [AuthMiddleware::class, OwnerMiddleware::class]);
$router->post('/my-posts/{id}/publish', [PostController::class, 'publish'], [AuthMiddleware::class, OwnerMiddleware::class]);

// ====================================
// PERFIL DE USUARIO (requiere autenticación)
// ====================================

$router->get('/profile', [ProfileController::class, 'show'], [AuthMiddleware::class]);
$router->get('/profile/edit', [ProfileController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/profile/update', [ProfileController::class, 'update'], [AuthMiddleware::class]);