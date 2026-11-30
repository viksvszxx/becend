<?php
namespace App\Controllers;

use App\Auth;
use App\Models\Repositories\CommandRepository;

class CommandController extends Controller
{
    private CommandRepository $repo;

    public function __construct()
    {
        $this->repo = new CommandRepository(db());
    }

    public function index(array $params): void
    {
        $query = trim($_GET['q'] ?? '');
        $commands = $query !== ''
            ? $this->repo->searchCommands($query)
            : $this->repo->findAll();

        $this->render('commands/index', [
            'commands' => $commands,
            'categories' => $this->repo->getCategories(),
            'query' => $query,
            'edit' => null,
            'isLoggedIn' => Auth::check(),
        ]);
    }

    public function edit(array $params): void
    {
        Auth::requireLogin();
        $command = $this->repo->findById((int) $params['id']);
        if ($command === null) {
            $this->fail('Команду не знайдено.', '/commands');
        }

        $this->render('commands/index', [
            'commands' => $this->repo->findAll(),
            'categories' => $this->repo->getCategories(),
            'query' => '',
            'edit' => $command,
            'isLoggedIn' => true,
        ]);
    }

    public function store(array $params): void
    {
        Auth::requireLogin();
        [$name, $category, $description, $syntax] = $this->readFields('/commands');

        if ($this->repo->commandExists($name)) {
            $this->fail('Команда з такою назвою вже існує.', '/commands');
        }
        try {
            $screenshot = $this->uploadImage('screenshot');
        } catch (\RuntimeException $exception) {
            $this->fail($exception->getMessage(), '/commands');
        }

        $this->repo->create($name, $category, $description, $syntax, $screenshot);
        flash('success', 'Команду «' . $name . '» додано.');
        $this->redirect('/commands');
    }

    public function update(array $params): void
    {
        Auth::requireLogin();
        $id = (int) $params['id'];
        $command = $this->repo->findById($id);
        if ($command === null) {
            $this->fail('Команду не знайдено.', '/commands');
        }

        $back = '/commands/' . $id . '/edit';
        [$name, $category, $description, $syntax] = $this->readFields($back);

        if ($this->repo->commandExists($name, $id)) {
            $this->fail('Команда з такою назвою вже існує.', $back);
        }
        try {
            $newScreenshot = $this->uploadImage('screenshot');
        } catch (\RuntimeException $exception) {
            $this->fail($exception->getMessage(), $back);
        }

        $screenshot = $command->getScreenshot();
        if ($newScreenshot !== null) {
            $this->deleteUploadedFile($screenshot);
            $screenshot = $newScreenshot;
        }

        $this->repo->updateCommand($id, $name, $category, $description, $syntax, $screenshot);
        flash('success', 'Команду «' . $name . '» оновлено.');
        $this->redirect('/commands');
    }

    public function delete(array $params): void
    {
        Auth::requireLogin();
        $command = $this->repo->findById((int) $params['id']);
        if ($command === null) {
            $this->fail('Команду не знайдено.', '/commands');
        }

        $this->deleteUploadedFile($command->getScreenshot());
        $this->repo->deleteCommand($command->getId());
        flash('success', 'Команду «' . $command->getName() . '» видалено разом із прикладами.');
        $this->redirect('/commands');
    }

    private function readFields(string $back): array
    {
        $name = trim($_POST['name'] ?? '');
        $category = $this->repo->findCategoryById((int) ($_POST['category_id'] ?? 0));
        $description = trim($_POST['description'] ?? '');
        $syntax = trim($_POST['syntax'] ?? '');

        if ($name === '' || $category === null || $description === '' || $syntax === '') {
            $this->fail('Заповніть усі поля команди та оберіть категорію.', $back);
        }
        return [$name, $category, $description, $syntax];
    }
}
