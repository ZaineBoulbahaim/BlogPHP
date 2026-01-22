<?php

namespace App\Models;

class User extends BaseModel
{
    protected string $table = 'users';

    // Traer usuario por email
    public function getByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = :email LIMIT 1");
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        return $stmt->fetch() ?: null;
    }

    // Guardar token de recuperación
    public function saveResetToken(int $userId, string $token, string $expires): bool
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET reset_token = :token, reset_token_expires = :expires WHERE id = :id");
        $stmt->bindValue(':token', $token);
        $stmt->bindValue(':expires', $expires);
        $stmt->bindValue(':id', $userId);
        return $stmt->execute();
    }

    // Traer usuario por token
    public function getByResetToken(string $token): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE reset_token = :token AND reset_token_expires >= NOW() LIMIT 1");
        $stmt->bindValue(':token', $token);
        $stmt->execute();
        return $stmt->fetch() ?: null;
    }

    // Actualizar contraseña y limpiar token
    public function updatePassword(int $userId, string $hashedPassword): bool
    {
        $stmt = $this->db->prepare("UPDATE {$this->table} SET password = :password, reset_token = NULL, reset_token_expires = NULL WHERE id = :id");
        $stmt->bindValue(':password', $hashedPassword);
        $stmt->bindValue(':id', $userId);
        return $stmt->execute();
    }
}
