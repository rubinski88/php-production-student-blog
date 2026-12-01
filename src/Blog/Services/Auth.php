<?php
declare(strict_types=1);

namespace Blog\Services;

use PDO;

final class Auth
{
    public function __construct(private PDO $connection)
    {
    }

    public function login(string $email, string $password): bool
    {
        $query = $this->connection->prepare(
            'SELECT id, nickname, password_hash FROM users WHERE email = :email AND is_confirmed = 1'
        );
        $query->execute(['email' => $email]);
        $user = $query->fetch();

        if ($user === false || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int) $user['id'], 'nickname' => $user['nickname']];
        unset($_SESSION['csrf']);

        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }
}
