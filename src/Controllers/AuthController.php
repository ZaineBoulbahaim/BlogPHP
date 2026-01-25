<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Services\AuthService;
use Exception;

/**
 * Controlador encargado de la autenticación de usuarios
 */
class AuthController extends Controller
{
    protected AuthService $authService;

    // Inicializa el servicio de autenticación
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
        // Recoge credenciales del formulario
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validación básica de email y contraseña
        if (!$this->authService->validateEmail($email) || empty($password)) {
            setFlash('error', 'Email o contraseña inválidos');
            redirect('/login');
        }

        // Busca el usuario y verifica la contraseña
        $user = User::getByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            setFlash('error', 'Email o contraseña incorrectos');
            redirect('/login');
        }

        // Guarda los datos del usuario en sesión
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user'] = $user;

        // Actualiza la fecha del último login
        $userModel = new User();
        $userModel->updateLastLogin($user['id']);

        // Redirige al inicio tras login correcto
        setFlash('success', '¡Bienvenido de nuevo, ' . $user['name'] . '!');
        header("Location: " . baseUrl('/')); 
        exit;
    }

    /** Logout */
    public function logout()
    {
        // Cierra la sesión del usuario
        session_start();
        session_destroy();
        header("Location: " . baseUrl('/')); 
        exit;
    }

    /** Mostrar formulario de registro */
    public function showRegister()
    {
        $this->renderViewPage('auth/register');
    }

    /** Procesar registro */
    public function register()
    {
        // Recoge datos del formulario de registro
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        // Valida el formato del email
        if (!$this->authService->validateEmail($email)) {
            echo "Email inválido";
            return;
        }

        // Valida la seguridad de la contraseña
        if (!$this->authService->validatePassword($password)) {
            echo "Contraseña no cumple requisitos";
            return;
        }

        // Comprueba que las contraseñas coinciden
        if ($password !== $confirm) {
            echo "Las contraseñas no coinciden";
            return;
        }

        // Crea el usuario en la base de datos
        $userModel = new User();
        $userModel->create([
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ]);

        // Redirige al login tras registro correcto
        header("Location: " . baseUrl('/login'));
        exit;
    }

    /** Mostrar formulario de recuperación de contraseña */
    public function showForgotPassword()
    {
        $this->renderViewPage('auth/forgot-password');
    }

    // Genera y envía el enlace de recuperación de contraseña
    public function sendResetLink()
    { 
        $email = $_POST['email'] ?? '';
        $authService = new \App\Services\AuthService();

        $errors = [];

        // Valida el email introducido
        if (!$authService->validateEmail($email)) {
            $errors[] = "Email no válido";
            $this->renderViewPage('auth/forgot-password', ['errors' => $errors]);
            return;
        }

        // Genera el token de recuperación
        $token = $authService->createPasswordResetToken($email);
        if (!$token) {
            $errors[] = "No se pudo generar el token";
            $this->renderViewPage('auth/forgot-password', ['errors' => $errors]);
            return;
        }

        // Crea el enlace seguro de reseteo
        $resetLink = "http://localhost/Projecte-Blog/public/reset-password?token=$token";

        // Muestra el enlace en entorno de desarrollo
        $success = "Se ha enviado un link de recuperación al email. <br>
                    Para pruebas, haz clic aquí: <a href='$resetLink'>$resetLink</a>";

        $this->renderViewPage('auth/forgot-password', ['success' => $success]);
    }

    /** Mostrar formulario para cambiar contraseña */
    public function showResetPassword(string $token)
    {
        // Verifica que el token sea válido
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
        // Recoge datos del formulario
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        // Valida el token
        $tokenData = $this->authService->verifyResetToken($token);
        if (!$tokenData) {
            echo "Token inválido o expirado";
            return;
        }

        // Valida la nueva contraseña
        if (!$this->authService->validatePassword($password)) {
            echo "Contraseña no cumple los requisitos";
            return;
        }

        // Comprueba coincidencia de contraseñas
        if ($password !== $confirm) {
            echo "Las contraseñas no coinciden";
            return;
        }

        // Actualiza la contraseña del usuario
        $this->authService->updatePassword($tokenData['email'], $password);
        echo "Contraseña actualizada correctamente. Puedes iniciar sesión.";
    }

    /** Método auxiliar para renderizar vistas con layout */
    protected function renderViewPage(string $view, array $data = [])
    {
        // Renderiza la vista dentro del layout principal
        extract($data);
        ob_start();
        require __DIR__ . '/../Views/' . $view . '.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/app.php';
    }
}
