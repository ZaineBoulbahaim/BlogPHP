<?php

/**
 * Configuración de la base de datos
 * Devuelve un array con los datos necesarios para PDO
 */

return [
    'host' => 'localhost',
    'port' => '3306',
    'database' => 'blog_mvc',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Lanza excepciones en errores SQL
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Resultados como arrays asociativos
        PDO::ATTR_EMULATE_PREPARES => false // Usa prepared statements reales
    ]
];
