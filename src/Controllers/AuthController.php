<?php

namespace App\Controllers;

use App\Services\AuthService;
use Exception;

class AuthController
{
    public function __construct(private AuthService $authService) {}

    public function showRegister(): void
    {
        require_once __DIR__ . '/../../views/register.php';
    }

    public function register(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        try {
            $this->authService->register($username, $password);
            header("Location: /login");
            exit;
        } catch (Exception $e) {
            $error = $e->getMessage();
            require_once __DIR__ . '/../../views/register.php';
        }
    }

    // Відображення форми логіну
    public function showLogin(): void
    {
        require_once __DIR__ . '/../../views/login.php';
    }

    public function login(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        try {
            $token = $this->authService->login($username, $password);
            
            setcookie('auth_token', $token, time() + (86400 * 30), "/");
            
            header("Location: /");
            exit;
        } catch (Exception $e) {
            $error = $e->getMessage();
            require_once __DIR__ . '/../../views/login.php';
        }
    }

    // Вихід з акаунта
    public function logout(): void
    {
        setcookie('auth_token', '', time() - 3600, "/"); // Видаляємо куку
        header("Location: /login");
        exit;
    }
}