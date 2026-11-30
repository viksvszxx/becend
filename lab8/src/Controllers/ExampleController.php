<?php
namespace App\Controllers;

use App\Auth;
use App\Models\Repositories\CommandRepository;

class ExampleController extends Controller
{
    private CommandRepository $repo;

    public function __construct()
    {
        $this->repo = new CommandRepository(db());
    }

    public function index(array $params): void
    {
        $query = trim($_GET['q'] ?? '');
        $items = $query !== ''
            ? $this->repo->searchExamples($query)
            : $this->repo->findAllExamples();

        $this->render('examples/index', [
            'items' => $items,
            'commands' => $this->repo->findAll(),
            'query' => $query,
            'edit' => null,
            'isLoggedIn' => Auth::check(),
        ]);
    }

    public function edit(array $params): void
    {
        Auth::requireLogin();
        $example = $this->repo->findExampleById((int) $params['id']);
        if ($example === null) {
            $this->fail('Приклад не знайдено.', '/examples');
        }

        $this->render('examples/index', [
            'items' => $this->repo->findAllExamples(),
            'commands' => $this->repo->findAll(),
            'query' => '',
            'edit' => $example,
            'isLoggedIn' => true,
        ]);
    }

    public function store(array $params): void
    {
        Auth::requireLogin();
        $commandId = (int) ($_POST['command_id'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $code = trim($_POST['code'] ?? '');

        if ($description === '' || $code === '' || $this->repo->findById($commandId) === null) {
            $this->fail('Оберіть команду та заповніть опис і код.', '/examples');
        }

        $this->repo->addExample($commandId, $description, $code);
        flash('success', 'Приклад додано.');
        $this->redirect('/examples');
    }

    public function update(array $params): void
    {
        Auth::requireLogin();
        $id = (int) $params['id'];
        $description = trim($_POST['description'] ?? '');
        $code = trim($_POST['code'] ?? '');

        if ($this->repo->findExampleById($id) === null) {
            $this->fail('Приклад не знайдено.', '/examples');
        }
        if ($description === '' || $code === '') {
            $this->fail('Заповніть опис і код.', '/examples/' . $id . '/edit');
        }

        $this->repo->updateExample($id, $description, $code);
        flash('success', 'Приклад оновлено.');
        $this->redirect('/examples');
    }

    public function delete(array $params): void
    {
        Auth::requireLogin();
        if (!$this->repo->deleteExample((int) $params['id'])) {
            $this->fail('Приклад не знайдено.', '/examples');
        }

        flash('success', 'Приклад видалено.');
        $this->redirect('/examples');
    }
}
