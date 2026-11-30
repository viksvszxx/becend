<?php
namespace App\Controllers;

use App\Auth;
use App\Models\Repositories\CommandRepository;

class CategoryController extends Controller
{
    private CommandRepository $repo;

    public function __construct()
    {
        $this->repo = new CommandRepository(db());
    }

    public function index(array $params): void
    {
        $query = trim($_GET['q'] ?? '');
        $categories = $query !== ''
            ? $this->repo->searchCategories($query)
            : $this->repo->getCategories();

        $this->render('categories/index', [
            'categories' => $categories,
            'query' => $query,
            'edit' => null,
            'isLoggedIn' => Auth::check(),
        ]);
    }

    public function edit(array $params): void
    {
        Auth::requireLogin();
        $category = $this->repo->findCategoryById((int) $params['id']);
        if ($category === null) {
            $this->fail('Категорію не знайдено.', '/categories');
        }

        $this->render('categories/index', [
            'categories' => $this->repo->getCategories(),
            'query' => '',
            'edit' => $category,
            'isLoggedIn' => true,
        ]);
    }

    public function store(array $params): void
    {
        Auth::requireLogin();
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $this->fail('Введіть назву категорії.', '/categories');
        }
        if ($this->repo->categoryExists($name)) {
            $this->fail('Категорія з такою назвою вже існує.', '/categories');
        }

        $this->repo->createCategory($name);
        flash('success', 'Категорію «' . $name . '» додано.');
        $this->redirect('/categories');
    }

    public function update(array $params): void
    {
        Auth::requireLogin();
        $id = (int) $params['id'];
        $name = trim($_POST['name'] ?? '');
        $back = '/categories/' . $id . '/edit';

        if ($this->repo->findCategoryById($id) === null) {
            $this->fail('Категорію не знайдено.', '/categories');
        }
        if ($name === '' || $this->repo->categoryExists($name, $id)) {
            $this->fail('Введіть унікальну назву категорії.', $back);
        }

        $this->repo->updateCategory($id, $name);
        flash('success', 'Категорію оновлено.');
        $this->redirect('/categories');
    }

    public function delete(array $params): void
    {
        Auth::requireLogin();
        $id = (int) $params['id'];
        if ($this->repo->findCategoryById($id) === null) {
            $this->fail('Категорію не знайдено.', '/categories');
        }
        if (!$this->repo->deleteCategory($id)) {
            $this->fail('Категорія містить команди, її не можна видалити.', '/categories');
        }

        flash('success', 'Категорію видалено.');
        $this->redirect('/categories');
    }
}
