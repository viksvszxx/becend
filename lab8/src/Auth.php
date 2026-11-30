<?php
namespace App;

use App\Models\Repositories\UserRepository;

class Auth
{
    public static function attempt(string $login, string $password): bool
    {
        $user = (new UserRepository())->findByLogin($login);
        if ($user === null || !password_verify($password, $user->passwordHash)) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->id;
        $_SESSION['login'] = $user->login;
        return true;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function login(): ?string
    {
        return $_SESSION['login'] ?? null;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            flash('error', 'Для цієї дії потрібно увійти в систему.');
            header('Location: ' . url('/login'));
            exit;
        }
    }

    public static function logout(): void
    {
        unset($_SESSION['user_id'], $_SESSION['login']);
        session_regenerate_id(true);
    }
}
