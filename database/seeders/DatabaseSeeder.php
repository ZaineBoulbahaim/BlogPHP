<?php

require __DIR__ . '/../../vendor/autoload.php';

use App\Models\User;
use App\Models\Post;

/**
 * Database Seeder
 * Populate database with test data
 */
class DatabaseSeeder
{
    private User $userModel;
    private Post $postModel;
    private array $createdUsers = [];
    
    public function __construct()
    {
        $this->userModel = new User();
        $this->postModel = new Post();
    }

    /**
     * Run all seeders
     */
    public function run(): void
    {
        $this->printHeader();
        
        try {
            $this->seedUsers();
            $this->seedPosts();
            $this->printSuccess();
        } catch (\Exception $e) {
            $this->printError($e->getMessage());
            exit(1);
        }
    }

    /**
     * Seed users table
     */
    private function seedUsers(): void
    {
        echo "📝 Insertando usuarios...\n";

        $usersData = $this->getUsersData();
        $count = 0;

        foreach ($usersData as $userData) {
            try {
                $user = $this->userModel->create($userData);
                $this->createdUsers[] = $user;
                $count++;
                echo "  ✓ {$userData['name']} ({$userData['email']})\n";
            } catch (\Exception $e) {
                echo "  ✗ Error creando usuario {$userData['email']}: {$e->getMessage()}\n";
            }
        }

        // 👉 SI NO se han creado usuarios nuevos, usar los existentes
        if (empty($this->createdUsers)) {
            echo "ℹ️  Usando usuarios existentes...\n";
            $this->createdUsers = $this->userModel->getAll();

            if (empty($this->createdUsers)) {
                throw new \Exception("No hay usuarios en la base de datos");
            }
        }

        echo "✅ " . count($this->createdUsers) . " usuarios disponibles\n\n";
    }


    /**
     * Seed posts table
     */
    private function seedPosts(): void
    {
        echo "📝 Insertando posts...\n";

        if (empty($this->createdUsers)) {
            throw new \Exception('No hay usuarios creados para asignar posts');
        }

        $titles = $this->getPostTitles();
        $count = 0;

        foreach ($this->createdUsers as $user) {
            $userId = $user['id'] ?? $user->id ?? null;
            
            if (!$userId) continue;

            foreach ($titles as $index => $title) {
                try {
                    $this->createPost($title, $userId, $index);
                    $count++;
                } catch (\Exception $e) {
                    echo "  ✗ Error creando post: {$e->getMessage()}\n";
                }
            }
        }

        echo "✅ {$count} posts insertados\n";
    }

    /**
     * Create a single post
     */
    private function createPost(string $title, int $userId, int $index): void
    {
        $isPublished = $index % 3 !== 0;
        $daysAgo = $index;

        $postData = [
            'title' => "{$title}",
            'slug' => $this->postModel->generateSlug($title),
            'content' => $this->generateContent($userId),
            'author_id' => $userId,
            'status' => $isPublished ? 'published' : 'draft',
            'published_at' => $isPublished 
                ? date('Y-m-d H:i:s', strtotime("-{$daysAgo} days"))
                : null,
            'created_at' => date('Y-m-d H:i:s', strtotime("-{$daysAgo} days"))
        ];

        $this->postModel->create($postData);
    }

    /**
     * Get users seed data
     */
    private function getUsersData(): array
    {
        return [
            [
                'name' => 'Admin User',
                'email' => 'admin@blog.com',
                'password' => password_hash('Admin123!', PASSWORD_BCRYPT),
                'bio' => 'Soy el administrador del blog. Me encanta escribir sobre tecnología y desarrollo web.'
            ],
            [
                'name' => 'John Doe',
                'email' => 'john@blog.com',
                'password' => password_hash('User123!', PASSWORD_BCRYPT),
                'bio' => 'Desarrollador web full-stack y amante del código limpio. Especializado en PHP y JavaScript.'
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@blog.com',
                'password' => password_hash('User123!', PASSWORD_BCRYPT),
                'bio' => 'Escritora técnica y creadora de contenido. Apasionada por hacer la tecnología accesible.'
            ]
        ];
    }

    /**
     * Get post titles
     */
    private function getPostTitles(): array
    {
        return [
            'Bienvenido a mi blog',
            'Aprendiendo PHP desde cero',
            'Qué es el patrón MVC',
            'Errores comunes al programar',
            'Cómo estructurar un proyecto web',
            'Buenas prácticas en PHP',
            'Mi experiencia creando un blog',
            'Cómo usar bases de datos',
            'Diferencias entre backend y frontend',
            'Consejos para programadores junior',
            'Por qué usar POO',
            'Introducción a MySQL',
            'Cómo depurar errores',
            'Organización del código',
            'Primer proyecto profesional'
        ];
    }

    /**
     * Generate post content
     */
    private function generateContent(int $userId): string
    {
        $paragraphs = [
            "Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.",
            "Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.",
            "Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.",
            "Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum."
        ];

        return implode("\n\n", $paragraphs);
    }

    /**
     * Print header
     */
    private function printHeader(): void
    {
        echo "\n";
        echo "╔════════════════════════════════════╗\n";
        echo "║      DATABASE SEEDER v1.0          ║\n";
        echo "╚════════════════════════════════════╝\n";
        echo "\n";
    }

    /**
     * Print success message
     */
    private function printSuccess(): void
    {
        echo "\n";
        echo "╔════════════════════════════════════╗\n";
        echo "║   ✅ Seeder finalizado con éxito   ║\n";
        echo "╚════════════════════════════════════╝\n";
        echo "\n";
    }

    /**
     * Print error message
     */
    private function printError(string $message): void
    {
        echo "\n";
        echo "╔════════════════════════════════════╗\n";
        echo "║        ❌ ERROR EN SEEDER           ║\n";
        echo "╚════════════════════════════════════╝\n";
        echo "\n";
        echo "Error: {$message}\n\n";
    }
}

// Ejecutar seeder
$seeder = new DatabaseSeeder();
$seeder->run();