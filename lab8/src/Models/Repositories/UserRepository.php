<?php
namespace App\Models\Repositories;

use App\Models\User;

class UserRepository
{
    public function findByLogin(string $login): ?User
    {
        $stmt = db()->prepare('SELECT * FROM users WHERE login = :login');
        $stmt->execute(['login' => $login]);
        $row = $stmt->fetch();
        if ($row === false) {
            return null;
        }
        return new User((int) $row['id'], $row['login'], $row['password_hash']);
    }

    public function create(string $login, string $plainPassword): User
    {
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $stmt = db()->prepare(
            'INSERT INTO users (login, password_hash) VALUES (:login, :hash)'
        );
        $stmt->execute(['login' => $login, 'hash' => $hash]);
        return new User((int) db()->lastInsertId(), $login, $hash);
    }
}
