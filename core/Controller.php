<?php

class Controller
{
    protected function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
            ini_set('session.use_strict_mode', '1');
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'domain' => '',
                'secure' => $isHttps,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    protected function csrfToken()
    {
        $this->startSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function csrfField()
    {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($this->csrfToken(), ENT_QUOTES, 'UTF-8') . '">';
    }

    protected function verifyCsrfToken()
    {
        $this->startSession();
        $token = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        return is_string($token) && is_string($sessionToken) && $sessionToken !== '' && hash_equals($sessionToken, $token);
    }

    protected function requirePostWithCsrf()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }
        if (!$this->verifyCsrfToken()) {
            http_response_code(403);
            exit('Invalid or missing CSRF token');
        }
    }

    protected function requireAdmin()
    {
        $this->startSession();
        if (empty($_SESSION['admin_id'])) {
            header('Location: ' . URLROOT . '/admin/login');
            exit;
        }
    }

    public function model($model)
    {
        $path = APPROOT . '/models/' . $model . '.php';

        if (file_exists($path)) {
            require_once $path;
            return new $model();
        }

        error_log('Model not found: ' . $path);
        http_response_code(500);
        exit('Internal server error');
    }

    public function view($view, $data = [])
    {
        $path = APPROOT . '/views/' . $view . '.php';

        if (file_exists($path)) {
            extract($data, EXTR_SKIP);
            require $path;
        } else {
            error_log('View not found: ' . $path);
            http_response_code(404);
            exit('Page not found');
        }
    }
}
