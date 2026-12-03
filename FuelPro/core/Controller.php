<?php

declare(strict_types=1);

/**
 * Base controller: renders views, guards pages (login / admin), checks CSRF,
 * keeps flash messages. Controllers never print HTML themselves.
 */
class Controller
{
    public function view(string $view, array $data = [], string $layout = 'app'): void
    {
        extract($data);
        $flashes = $this->pullFlashes();
        $currentUser = $_SESSION['user'] ?? null;

        ob_start();
        require VIEW_PATH . '/' . $view . '.php';
        $content = ob_get_clean();

        require VIEW_PATH . '/header_view.php';

        if ($layout === 'app') {
            require VIEW_PATH . '/navbar_view.php';
        }

        echo $content;

        require VIEW_PATH . '/footer_view.php';
    }

    public function redirect(string $route, array $params = []): never
    {
        header('Location: ' . routeUrl($route, $params));
        exit;
    }

    public function notFound(): never
    {
        http_response_code(404);
        $this->view('error_404_view', ['title' => 'Page Not Found'], 'auth');
        exit;
    }

    protected function requireAuth(): array
    {
        if (!isset($_SESSION['user'])) {
            $this->flash('error', 'Please sign in to continue.');
            $this->redirect('login');
        }

        // Re-check the database so deactivated or deleted accounts are signed out,
        // and edited names / emails show up immediately.
        $user = (new User())->findActiveSession((int) $_SESSION['user']['id']);

        if ($user === null) {
            unset($_SESSION['user']);
            $this->flash('error', 'Your account is no longer active.');
            $this->redirect('login');
        }

        $_SESSION['user'] = $user;

        return $user;
    }

    protected function requireAdmin(): array
    {
        $user = $this->requireAuth();

        if ($user['role'] !== 'admin') {
            $this->flash('error', 'Administrator access is required for that action.');
            $this->redirect('dashboard');
        }

        return $user;
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function requirePost(): void
    {
        if (!$this->isPost()) {
            http_response_code(405);
            throw new RuntimeException('This action requires a POST request.');
        }
    }

    protected function validateCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';

        if (!is_string($token) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            http_response_code(419);
            throw new RuntimeException('Your session expired. Please refresh the page and try again.');
        }
    }

    /** Reads only the listed POST fields as trimmed strings. */
    protected function input(array $fields): array
    {
        $data = [];

        foreach ($fields as $field) {
            $value = $_POST[$field] ?? '';
            $data[$field] = is_string($value) ? trim($value) : '';
        }

        return $data;
    }

    protected function getId(): int
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id < 1) {
            $this->notFound();
        }

        return $id;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flashes'][] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    private function pullFlashes(): array
    {
        $flashes = $_SESSION['flashes'] ?? [];
        unset($_SESSION['flashes']);

        return $flashes;
    }
}