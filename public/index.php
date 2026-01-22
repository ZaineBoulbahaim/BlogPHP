<?php
session_start();
// Arrancamos Composer (autoload)
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;

// Creamos el Router
$router = new Router();

// Cargamos las rutas
require __DIR__ . '/../config/routes.php';

// Ejecutamos el Router
$router->dispatch();
