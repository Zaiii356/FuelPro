<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/helpers/functions.php';

spl_autoload_register(static function (string $class): void {
    foreach (['core', 'models', 'controllers'] as $directory) {
        $path = BASE_PATH . '/' . $directory . '/' . $class . '.php';

        if (is_file($path)) {
            require_once $path;
            return;
        }
    }
});

session_name('FUELPRO_SESSION');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

try {
    (new Router())->dispatch();
} catch (Throwable $exception) {
    error_log('[FuelPro] ' . $exception->getMessage());
    $status = http_response_code();
    http_response_code(is_int($status) && $status !== 200 ? $status : 500);
    (new Controller())->view('error_view', [
        'title' => 'Something Went Wrong',
        'message' => $exception instanceof RuntimeException && !($exception instanceof PDOException) ? $exception->getMessage() : 'FuelPro could not complete the request.',
    ], 'auth');
}
