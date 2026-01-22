<?php

namespace App\Services;

use App\Models\User;
use App\Core\Database;
use Exception;

class AuthService
{
    /**
     * Valida si un email tiene formato correcto
     */
    public function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Valida si una contraseña cumple los criterios
     * - Mínimo 8 caracteres
     * - Al menos 1 mayúscula
     * - Al menos 1 minúscula
     * - Al menos 1 número
     */
    public function validatePassword(string $password): bool
    {
        return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $password);
    }

    /**
     * Crear token de recuperación y guardarlo en la DB
     */
    public function createPasswordResetToken(string $email): ?string
        {
            $userModel = new User(); // Instanciamos el modelo
            $user = $userModel->getByEmail($email); // Llamamos al método no estático

            if (!$user) {
                return null;
            }

            // Crear token aleatorio
            $token = bin2hex(random_bytes(16));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Guardar token en la DB
            $userModel->saveResetToken($user['id'], $token, $expires);

            return $token;
        }

    /**
     * Verifica si un token de recuperación es válido
     */
    public function verifyResetToken(string $token): ?array
    {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM password_resets 
            WHERE token = :token AND expires_at > NOW()
            LIMIT 1
        ");
        $stmt->execute([':token' => $token]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Actualiza la contraseña usando el token
     */
    public function updatePasswordWithToken(string $token, string $newPassword): bool
    {
        $stmt = $this->db->prepare("SELECT user_id, expires_at FROM password_resets WHERE token = :token LIMIT 1");
        $stmt->bindValue(':token', $token);
        $stmt->execute();
        $reset = $stmt->fetch();

        if (!$reset) return false;

        // Opcional: comprobar expiración
        if (strtotime($reset['expires_at']) < time()) return false;

        // Hashear contraseña
        $hashed = password_hash($newPassword, PASSWORD_BCRYPT);

        // Actualizar contraseña del usuario
        $stmt2 = $this->db->prepare("UPDATE users SET password = :password WHERE id = :id");
        $stmt2->bindValue(':password', $hashed);
        $stmt2->bindValue(':id', $reset['user_id'], \PDO::PARAM_INT);
        $stmt2->execute();

        // Borrar token usado
        $stmt3 = $this->db->prepare("DELETE FROM password_resets WHERE token = :token");
        $stmt3->bindValue(':token', $token);
        $stmt3->execute();

        return true;
    }
}
