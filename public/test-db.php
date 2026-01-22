<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;

// Configuración de prueba
$config = [
    'host' => '127.0.0.1',
    'port' => '3306',
    'database' => 'blog_mvc',
    'username' => 'root',
    'password' => ''
];

$db = new Database($config);

try {
    $pdo = $db->connect();
    echo "Conexión a MySQL exitosa ✅";
} catch (PDOException $e) {
    echo $e->getMessage();
}
