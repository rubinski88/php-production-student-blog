<?php
declare(strict_types=1);

use Blog\Services\MySqlConnection;

require __DIR__ . '/../src/autoload.php';

$password = getenv('BLOG_DEMO_PASSWORD');
if (!is_string($password) || strlen($password) < 16) {
    fwrite(STDERR, "Задайте BLOG_DEMO_PASSWORD длиной от 16 символов.\n");
    exit(1);
}

$connection = MySqlConnection::connect();
$connection->beginTransaction();

try {
    $query = $connection->prepare(
        'INSERT INTO users (nickname, email, password_hash, is_confirmed)
         VALUES (:nickname, :email, :password, 1)'
    );
    $query->execute(['nickname' => 'Учебный редактор', 'email' => 'reader@example.invalid',
        'password' => password_hash($password, PASSWORD_DEFAULT)]);
    $author = (int) $connection->lastInsertId();

    $query = $connection->prepare(
        'INSERT INTO articles (author_id, name, text) VALUES (:author, :name, :text)'
    );
    $query->execute(['author' => $author, 'name' => 'Журналы учебного блога',
        'text' => 'В этом блоге мы проверяем работу PHP на отдельном стенде.']);
    $connection->commit();
} catch (Throwable $error) {
    $connection->rollBack();
    throw $error;
}
