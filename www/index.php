<?php
declare(strict_types=1);

use Blog\Controllers\ContactsController;
use Blog\Models\ArticleRepository;
use Blog\Services\Auth;
use Blog\Services\MySqlConnection;

require __DIR__ . '/../src/autoload.php';

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => ($_SERVER['HTTPS'] ?? '') === 'on',
]);
session_start();

$csrf = $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];
$templates = __DIR__ . '/../templates';
$title = 'Страница не найдена';
$template = $templates . '/error.php';

try {
    if ($method === 'POST' && in_array($path, ['/login', '/logout'], true)) {
        $token = $_POST['csrf'] ?? null;

        if (!is_string($token) || !hash_equals($csrf, $token)) {
            http_response_code(403);
            $title = 'Запрос отклонён';
        } else {
            $auth = new Auth(MySqlConnection::connect());

            if ($path === '/logout') {
                $auth->logout();
                header('Location: /', true, 303);
                exit;
            }

            $email = $_POST['email'] ?? null;
            $password = $_POST['password'] ?? null;

            if (is_string($email) && is_string($password) && $auth->login($email, $password)) {
                header('Location: /', true, 303);
                exit;
            }

            $title = 'Вход';
            $template = $templates . '/login.php';
            $error = 'Не удалось войти с этими данными';
        }
    } elseif ($method === 'GET' && $path === '/contacts') {
        ['title' => $title, 'template' => $template] = (new ContactsController())->show($templates);
    } elseif ($method === 'GET' && $path === '/login') {
        $title = 'Вход';
        $template = $templates . '/login.php';
        $error = '';
    } elseif ($method === 'GET' && $path === '/') {
        $articles = (new ArticleRepository(MySqlConnection::connect()))->getAll();
        $title = 'Статьи';
        $template = $templates . '/home.php';
    } elseif ($method === 'GET' && is_string($path) && preg_match('~^/articles/([1-9][0-9]*)$~D', $path, $match)) {
        $id = filter_var($match[1], FILTER_VALIDATE_INT);
        $article = $id === false ? null : (new ArticleRepository(MySqlConnection::connect()))->getById($id);

        if ($article === null) {
            http_response_code(404);
        } else {
            $title = $article->getName();
            $template = $templates . '/article.php';
        }
    } else {
        http_response_code(404);
    }
} catch (Throwable $error) {
    error_log((string) $error);
    http_response_code(500);
    $title = 'Не удалось открыть страницу';
    $template = $templates . '/error.php';
}

require $templates . '/layout.php';
