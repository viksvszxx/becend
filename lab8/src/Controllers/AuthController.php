<?php
namespace App\Controllers;

use App\Auth;
use App\Models\Repositories\UserRepository;

class AuthController extends Controller
{
    public function showLogin(array $params): void
    {
        $this->render('auth/login', ['error' => null]);
    }

    public function login(array $params): void
    {
        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!Auth::attempt($login, $password)) {
            $this->render('auth/login', ['error' => 'Невірний логін або пароль.']);
            return;
        }

        flash('success', 'Ви увійшли як ' . $login . '.');
        $this->redirect('/commands');
    }

    public function showRegister(array $params): void
    {
        $this->render('auth/register', ['error' => null]);
    }

    public function register(array $params): void
    {
        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';
        $repo = new UserRepository();

        if (mb_strlen($login) < 3 || mb_strlen($login) > 50) {
            $this->render('auth/register', ['error' => 'Логін має містити від 3 до 50 символів.']);
            return;
        }
        if (mb_strlen($password) < 6) {
            $this->render('auth/register', ['error' => 'Пароль має містити щонайменше 6 символів.']);
            return;
        }
        if ($repo->findByLogin($login) !== null) {
            $this->render('auth/register', ['error' => 'Цей логін уже зайнятий.']);
            return;
        }

        $repo->create($login, $password);
        flash('success', 'Реєстрацію завершено. Тепер увійдіть.');
        $this->redirect('/login');
    }

    public function logout(array $params): void
    {
        Auth::logout();
        flash('success', 'Ви вийшли з облікового запису.');
        $this->redirect('/commands');
    }
}
