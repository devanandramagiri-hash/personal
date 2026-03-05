<?php
/**
 * Base Controller
 */
class Controller
{
    /**
     * Render a view inside a layout.
     * $view  e.g. 'admin/dashboard'
     * $data  variables to extract into view scope
     */
    protected function view(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        // Determine layout based on view prefix
        if (str_starts_with($view, 'admin/')) {
            $layout = 'admin';
        } elseif (str_starts_with($view, 'user/')) {
            $layout = 'user';
        } elseif (str_starts_with($view, 'auth/')) {
            $layout = 'auth';
        } else {
            $layout = 'auth';
        }

        $viewFile   = APP_ROOT . '/app/views/' . $view . '.php';
        $layoutFile = APP_ROOT . '/app/views/layouts/' . $layout . '_layout.php';

        if (!file_exists($viewFile)) {
            die('View not found: ' . htmlspecialchars($view));
        }

        // Capture view content
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Render inside layout
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    protected function redirect(string $url): void
    {
        if (!str_starts_with($url, 'http')) {
            $url = BASE_URL . '/' . ltrim($url, '/');
        }
        header('Location: ' . $url);
        exit;
    }

    protected function json(mixed $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function isAjax(): bool
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    protected function requireAuth(): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }

        // Session timeout
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
            session_unset();
            session_destroy();
            $this->redirect('auth/login');
        }
        $_SESSION['last_activity'] = time();
    }

    protected function requireAdmin(): void
    {
        $this->requireAuth();
        if (($_SESSION['role_id'] ?? 0) != 1) {
            $this->redirect('auth/login');
        }
    }

    protected function requireUser(): void
    {
        $this->requireAuth();
        if (($_SESSION['role_id'] ?? 0) != 2) {
            $this->redirect('user/dashboard');
        }
    }

    protected function csrf(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function verifyCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            http_response_code(403);
            die('CSRF token mismatch. Please go back and try again.');
        }
    }

    protected function flash(string $key, string $message): void
    {
        $_SESSION['flash'][$key] = $message;
    }

    protected function getFlash(string $key): ?string
    {
        $message = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $message;
    }

    protected function currentUser(): ?array
    {
        if (empty($_SESSION['user_id'])) {
            return null;
        }
        return [
            'id'       => $_SESSION['user_id'],
            'role_id'  => $_SESSION['role_id'],
            'name'     => $_SESSION['user_name'],
            'email'    => $_SESSION['user_email'],
        ];
    }

    protected function input(string $key, string $default = ''): string
    {
        return trim($_POST[$key] ?? $_GET[$key] ?? $default);
    }

    protected function postInt(string $key, int $default = 0): int
    {
        return (int) ($_POST[$key] ?? $default);
    }

    protected function getInt(string $key, int $default = 0): int
    {
        return (int) ($_GET[$key] ?? $default);
    }
}
