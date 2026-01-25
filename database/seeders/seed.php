<?php

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../src/Utils/Helpers.php';

use Faker\Factory as Faker;

// Configuración de BD
$config = require __DIR__ . '/../../config/database.php';
$dsn = "mysql:host={$config['host']};dbname={$config['database']};charset={$config['charset']}";
$pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);

$faker = Faker::create('es_ES'); // Español

echo "🌱 Iniciando seeder...\n\n";

// ========================================
// 1️⃣ CREAR USUARIOS
// ========================================
echo "👥 Creando usuarios...\n";

$users = [];

// Usuario admin
$stmt = $pdo->prepare("
    INSERT INTO users (name, email, password, bio, created_at) 
    VALUES (:name, :email, :password, :bio, NOW())
");

$stmt->execute([
    'name' => 'Admin User',
    'email' => 'admin@blog.com',
    'password' => password_hash('Admin123!', PASSWORD_DEFAULT),
    'bio' => 'Administrador del blog'
]);
$users[] = $pdo->lastInsertId();
echo "  ✅ admin@blog.com (Admin123!)\n";

// 4 usuarios más
for ($i = 1; $i <= 4; $i++) {
    $stmt->execute([
        'name' => $faker->name(),
        'email' => $faker->unique()->email(),
        'password' => password_hash('User123!', PASSWORD_DEFAULT),
        'bio' => $faker->sentence(10)
    ]);
    $users[] = $pdo->lastInsertId();
    echo "  ✅ Usuario $i creado\n";
}

// ========================================
// 2️⃣ CREAR POSTS
// ========================================
echo "\n📝 Creando posts...\n";

$stmt = $pdo->prepare("
    INSERT INTO posts (title, slug, content, excerpt, author_id, status, views_count, published_at, created_at) 
    VALUES (:title, :slug, :content, :excerpt, :author_id, :status, :views, :published_at, NOW())
");

for ($i = 1; $i <= 20; $i++) {
    $title = $faker->sentence(6);
    $slug = strtolower(str_replace(' ', '-', trim($title, '.')));
    $content = implode("\n\n", $faker->paragraphs(5));
    $excerpt = $faker->text(150);
    $authorId = $users[array_rand($users)];
    $status = $faker->randomElement(['published', 'published', 'published', 'draft']); // 75% publicados
    $views = $faker->numberBetween(0, 1000);
    $publishedAt = $status === 'published' ? $faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d H:i:s') : null;

    $stmt->execute([
        'title' => $title,
        'slug' => $slug,
        'content' => $content,
        'excerpt' => $excerpt,
        'author_id' => $authorId,
        'status' => $status,
        'views' => $views,
        'published_at' => $publishedAt
    ]);

    echo "  ✅ Post $i: $title ($status)\n";
}

echo "\n✅ Seeder completado!\n";
echo "👤 Usuarios creados: 5\n";
echo "📄 Posts creados: 20\n";