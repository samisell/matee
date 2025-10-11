<?php

namespace App\Controllers;

use Illuminate\Database\Capsule\Manager as DB;

class AuthController
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function showLoginForm()
    {
        if (isset($_SESSION['user'])) {
            header('Location: /dashboard');
            exit();
        }
        // Pass $error variable to the view
        $error = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_error']);

        require __DIR__ . '/../../public/pages/auth/login.php';
    }

    public function login()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = DB::table('users')->where('email', $email)->first();

        if ($user && password_verify($password, $user->password)) {
            $_SESSION['user'] = (array) $user;
            header('Location: /dashboard');
            exit();
        }

        $_SESSION['flash_error'] = 'Invalid email or password.';
        header('Location: /login');
        exit();
    }

    public function showRegistrationForm()
    {
        if (isset($_SESSION['user'])) {
            header('Location: /dashboard');
            exit();
        }
        // Pass $errors variable to the view
        $errors = $_SESSION['flash_errors'] ?? [];
        unset($_SESSION['flash_errors']);

        require __DIR__ . '/../../public/pages/auth/register.php';
    }

    public function register()
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password_confirmation = $_POST['password_confirmation'] ?? '';

        $errors = [];
        // Validation logic from old action file...
        if (empty($name) || empty($email) || empty($password)) $errors[] = 'All fields are required.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format.';
        if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters long.';
        if ($password !== $password_confirmation) $errors[] = 'Passwords do not match.';
        if (DB::table('users')->where('email', $email)->exists()) $errors[] = 'An account with this email already exists.';

        if (!empty($errors)) {
            $_SESSION['flash_errors'] = $errors;
            header('Location: /register');
            exit();
        }

        $userId = DB::table('users')->insertGetId(['name' => $name, 'email' => $email, 'password' => password_hash($password, PASSWORD_DEFAULT), 'created_at' => now(), 'updated_at' => now()]);
        $_SESSION['user'] = ['id' => $userId, 'name' => $name, 'email' => $email, 'role' => 'guest'];
        header('Location: /dashboard');
        exit();
    }

    public function logout()
    {
        session_destroy();
        header('Location: /');
        exit();
    }
}