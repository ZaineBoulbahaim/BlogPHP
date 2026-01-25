<?php

// Iniciar sesión
session_start();

// Cargar Composer autoload
require __DIR__ . '/../vendor/autoload.php';

// Cargar funciones auxiliares
require __DIR__ . '/../src/Utils/Helpers.php';

use App\Core\Router;

// Crear instancia del Router
$router = new Router();

// Cargar definición de rutas
require __DIR__ . '/../config/routes.php';

// Ejecutar el Router
$router->dispatch();