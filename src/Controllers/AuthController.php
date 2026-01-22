<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Services\AuthService;
use Exception;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    /** Mostrar formulario de login */
    public function showLogin()
    {
        $this->renderViewPage('auth/login');
    }

    /** Procesar login */
    public function login()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validación básica
        if (!$this->authService->validateEmail($email) || empty($password)) {
            echo "Email o contraseña inválidos";
            return;
        }

        $user = User::getByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            echo "Email o contraseña incorrectos";
            return;
        }

        // Login exitoso, guardamos en sesión
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];

        header('Location: /Projecte-Blog/public');
    }

    /** Logout */
    public function logout()
    {
        session_start();
        session_destroy();
        header('Location: /Projecte-Blog/public');
    }

    /** Mostrar formulario de registro */
    public function showRegister()
    {
        $this->renderViewPage('auth/register');
    }

    /** Procesar registro */
    public function register()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        if (!$this->authService->validateEmail($email)) {
            echo "Email inválido";
            return;
        }

        if (!$this->authService->validatePassword($password)) {
            echo "Contraseña no cumple requisitos";
            return;
        }

        if ($password !== $confirm) {
            echo "Las contraseñas no coinciden";
            return;
        }

        // Crear usuario
        $userModel = new User();
        $userModel->create([
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ]);

        header('Location: /Projecte-Blog/public/login');
    }

    /** Mostrar formulario de recuperación de contraseña */
    public function showForgotPassword()
    {
        $this->renderViewPage('auth/forgot-password');
    }

    public function sendResetLink()
    {
        $email = $_POST['email'] ?? '';
        $authService = new \App\Services\AuthService();

        $errors = [];

        if (!$authService->validateEmail($email)) {
            $errors[] = "Email no válido";
            $this->renderViewPage('auth/forgot-password', ['errors' => $errors]);
            return;
        }

        $token = $authService->createPasswordResetToken($email);
        if (!$token) {
            $errors[] = "No se pudo generar el token";
            $this->renderViewPage('auth/forgot-password', ['errors' => $errors]);
            return;
        }

        // Crear enlace seguro
        $resetLink = "http://localhost/Projecte-Blog/public/reset-password?token=$token";

        // En producción: enviar por email
        // mail($email, "Recuperar contraseña", "Haz clic aquí para cambiar tu contraseña: $resetLink");

        // En desarrollo: mostramos en un alert o en la web temporalmente
        $success = "Se ha enviado un link de recuperación al email. <br>
                    Para pruebas, haz clic aquí: <a href='$resetLink'>$resetLink</a>";

        $this->renderViewPage('auth/forgot-password', ['success' => $success]);
    }


    /** Mostrar formulario para cambiar contraseña */
    public function showResetPassword(string $token)
    {
        $tokenData = $this->authService->verifyResetToken($token);
        if (!$tokenData) {
            echo "Token inválido o expirado";
            return;
        }

        $this->renderViewPage('auth/reset-password', ['token' => $token]);
    }

    /** Procesar cambio de contraseña */
    public function resetPassword()
    {
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        $tokenData = $this->authService->verifyResetToken($token);
        if (!$tokenData) {
            echo "Token inválido o expirado";
            return;
        }

        if (!$this->authService->validatePassword($password)) {
            echo "Contraseña no cumple los requisitos";
            return;
        }

        if ($password !== $confirm) {
            echo "Las contraseñas no coinciden";
            return;
        }

        $this->authService->updatePassword($tokenData['email'], $password);
        echo "Contraseña actualizada correctamente. Puedes iniciar sesión.";
    }

    /** Método auxiliar para renderizar vistas con layout */
    protected function renderViewPage(string $view, array $data = [])
    {
        extract($data);
        ob_start();
        require __DIR__ . '/../Views/' . $view . '.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/app.php';
    }
}
