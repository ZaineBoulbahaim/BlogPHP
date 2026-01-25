<?php

namespace App\Models;
use App\Core\Model;
use App\Core\Database;

class User extends Model
{
    protected string $table = 'users';
    /**
     * Crear un nuevo usuario
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO users (name, email, password, created_at) 
            VALUES (:name, :email, :password, NOW())
        ");
        
        $stmt->bindValue(':name', $data['name'] ?? '');
        $stmt->bindValue(':email', $data['email']);
        $stmt->bindValue(':password', $data['password']);
        
        return $stmt->execute();
    }
    /**
     * Traer usuario por email
     */
    public static function getByEmail(string $email): ?array
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        return $stmt->fetch() ?: null;
    }
    /**
     * Traer usuario por ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch() ?: null;
    }
    /**
     * Actualizar datos de un usuario
     */
    public function updateUser(int $id, array $data): bool
    {
        $columns = [];
        foreach ($data as $key => $val) {
            $columns[] = "$key = :$key";
        }
        $sql = "UPDATE {$this->table} SET " . implode(', ', $columns) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        foreach ($data as $key => $val) {
            $stmt->bindValue(":$key", $val);
        }
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }
    /**
     * Traer posts de un usuario
     */
    public function getUserPosts(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM posts WHERE author_id = :userId ORDER BY created_at DESC"
        );
        $stmt->bindValue(':userId', $userId);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    /**
     * Guardar token de recuperación
     */
    public function saveResetToken(int $userId, string $token, string $expires): bool
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET reset_token = :token, reset_token_expires = :expires WHERE id = :id");
        $stmt->bindValue(':token', $token);
        $stmt->bindValue(':expires', $expires);
        $stmt->bindValue(':id', $userId);
        return $stmt->execute();
    }
    /**
     * Traer usuario por token
     */
    public function getByResetToken(string $token): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE reset_token = :token AND reset_token_expires >= NOW() LIMIT 1");
        $stmt->bindValue(':token', $token);
        $stmt->execute();
        return $stmt->fetch() ?: null;
    }
    /**
     * Actualizar contraseña y limpiar token
     */
    public function updatePassword(int $userId, string $hashedPassword): bool
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET password = :password, reset_token = NULL, reset_token_expires = NULL WHERE id = :id");
        $stmt->bindValue(':password', $hashedPassword);
        $stmt->bindValue(':id', $userId);
        return $stmt->execute();
    }
    /**
     * Actualizar última fecha de login
     */
    public function updateLastLogin(int $userId): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET last_login_at = NOW() WHERE id = :id");
        $stmt->bindValue(':id', $userId);
        return $stmt->execute();
    }
}