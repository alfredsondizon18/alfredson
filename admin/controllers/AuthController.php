<?php

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/DatabaseController.php';

final class AuthController
{
    // Start the PHP session once.
    private static function ensureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_cache_limiter('nocache');
            session_cache_expire(0);
            session_start();
        }
    }

    // Redirect logged-in users away from the login page.
    public static function guestOnly(): void
    {
        self::ensureSession();

        if (isset($_SESSION['admin_id'])) {
            header('Location: dashboard.php');
            exit;
        }
    }

    // Redirect guests away from protected admin pages.
    public static function requireAuth(): void
    {
        self::ensureSession();

        if (!isset($_SESSION['admin_id'])) {
            header('Location: login.php');
            exit;
        }
    }

    // Validate credentials and start an admin session.
    public static function login(string $email, string $password): array
    {
        self::ensureSession();

        $email = trim($email);
        $password = trim($password);

        if ($email === '' || $password === '') {
            return [
                'message' => 'Please enter your email and password.',
                'email_error' => $email === '',
                'password_error' => $password === ''
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'message' => 'Please enter a valid email address.',
                'email_error' => true,
                'password_error' => false
            ];
        }

        $connection = DatabaseController::connection();
        $stmt = $connection->prepare(
            'SELECT id, email, password FROM admins WHERE email = ? LIMIT 1'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$admin || !password_verify($password, $admin['password'])) {
            return [
                'message' => 'Incorrect email or password.',
                'email_error' => true,
                'password_error' => true
            ];
        }

        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];

        header('Location: dashboard.php');
        exit;
    }

    // Clear the session and return to login.
    public static function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: login.php', true, 303);
            exit;
        }

        self::ensureSession();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $cookie = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                [
                    'expires' => time() - 42000,
                    'path' => $cookie['path'],
                    'domain' => $cookie['domain'],
                    'secure' => $cookie['secure'],
                    'httponly' => $cookie['httponly'],
                    'samesite' => $cookie['samesite'] ?? 'Lax'
                ]
            );
        }

        session_destroy();

        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
        header('Location: login.php', true, 303);
        exit;
    }
}
