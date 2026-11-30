<?php
namespace App\Models\Repositories;

use App\Models\Category;
use App\Models\Command;
use App\Models\Example;
use PDO;

class CommandRepository {
    public function __construct(private PDO $pdo) {}

    public function getCategories(): array {
        $rows = $this->pdo->query('SELECT * FROM categories ORDER BY id')->fetchAll();

        $categories = [];
        foreach ($rows as $row) {
            $categories[(int) $row['id']] = new Category((int) $row['id'], $row['name']);
        }
        return $categories;
    }

    public function findCategoryById(int $id): ?Category {
        $stmt = $this->pdo->prepare('SELECT * FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? new Category((int) $row['id'], $row['name']) : null;
    }

    public function categoryExists(string $name, ?int $exceptId = null): bool {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM categories
             WHERE LOWER(name) = LOWER(:name) AND id <> :except_id'
        );
        $stmt->execute(['name' => $name, 'except_id' => $exceptId ?? 0]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function createCategory(string $name): Category {
        $stmt = $this->pdo->prepare('INSERT INTO categories (name) VALUES (:name)');
        $stmt->execute(['name' => $name]);
        return new Category((int) $this->pdo->lastInsertId(), $name);
    }

    public function updateCategory(int $id, string $name): bool {
        if ($this->findCategoryById($id) === null) {
            return false;
        }
        $stmt = $this->pdo->prepare('UPDATE categories SET name = :name WHERE id = :id');
        return $stmt->execute(['name' => $name, 'id' => $id]);
    }

    public function deleteCategory(int $id): bool {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM commands WHERE category_id = :id');
        $stmt->execute(['id' => $id]);
        if ((int) $stmt->fetchColumn() > 0) {
            return false;
        }
        $stmt = $this->pdo->prepare('DELETE FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function findAll(): array {
        $rows = $this->pdo->query('SELECT * FROM commands ORDER BY id')->fetchAll();

        $commands = [];
        foreach ($rows as $row) {
            $commands[(int) $row['id']] = $this->hydrateCommand($row);
        }
        return $commands;
    }

    public function findById(int $id): ?Command {
        $stmt = $this->pdo->prepare('SELECT * FROM commands WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? $this->hydrateCommand($row) : null;
    }

    public function commandExists(string $name, ?int $exceptId = null): bool {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM commands
             WHERE LOWER(name) = LOWER(:name) AND id <> :except_id'
        );
        $stmt->execute(['name' => $name, 'except_id' => $exceptId ?? 0]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(
        string $name, Category $category, string $description,
        string $syntax, ?string $screenshot = null
    ): Command {
        $stmt = $this->pdo->prepare(
            'INSERT INTO commands (name, category_id, description, syntax, screenshot)
             VALUES (:name, :category_id, :description, :syntax, :screenshot)'
        );
        $stmt->execute([
            'name' => $name,
            'category_id' => $category->getId(),
            'description' => $description,
            'syntax' => $syntax,
            'screenshot' => $screenshot,
        ]);
        return new Command(
            (int) $this->pdo->lastInsertId(), $name, $category,
            $description, $syntax, $screenshot
        );
    }

    public function updateCommand(
        int $id, string $name, Category $category, string $description,
        string $syntax, ?string $screenshot
    ): bool {
        if ($this->findById($id) === null) {
            return false;
        }
        $stmt = $this->pdo->prepare(
            'UPDATE commands
             SET name = :name, category_id = :category_id, description = :description,
                 syntax = :syntax, screenshot = :screenshot
             WHERE id = :id'
        );
        return $stmt->execute([
            'name' => $name,
            'category_id' => $category->getId(),
            'description' => $description,
            'syntax' => $syntax,
            'screenshot' => $screenshot,
            'id' => $id,
        ]);
    }

    public function attachScreenshot(int $commandId, string $filename): bool {
        if ($this->findById($commandId) === null) {
            return false;
        }
        $stmt = $this->pdo->prepare('UPDATE commands SET screenshot = :screenshot WHERE id = :id');
        return $stmt->execute(['screenshot' => $filename, 'id' => $commandId]);
    }

    public function deleteCommand(int $id): bool {
        $stmt = $this->pdo->prepare('DELETE FROM commands WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function addExample(int $commandId, string $description, string $code): bool {
        if ($this->findById($commandId) === null) {
            return false;
        }
        $stmt = $this->pdo->prepare(
            'INSERT INTO examples (command_id, description, code)
             VALUES (:command_id, :description, :code)'
        );
        return $stmt->execute([
            'command_id' => $commandId,
            'description' => $description,
            'code' => $code,
        ]);
    }

    public function findExampleById(int $id): ?Example {
        $stmt = $this->pdo->prepare('SELECT * FROM examples WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row
            ? new Example((int) $row['id'], $row['description'], $row['code'])
            : null;
    }

    public function findCommandByExampleId(int $id): ?Command {
        $stmt = $this->pdo->prepare('SELECT command_id FROM examples WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $commandId = $stmt->fetchColumn();
        return $commandId === false ? null : $this->findById((int) $commandId);
    }

    public function updateExample(int $id, string $description, string $code): bool {
        if ($this->findExampleById($id) === null) {
            return false;
        }
        $stmt = $this->pdo->prepare(
            'UPDATE examples SET description = :description, code = :code WHERE id = :id'
        );
        return $stmt->execute(['description' => $description, 'code' => $code, 'id' => $id]);
    }

    public function deleteExample(int $id): bool {
        $stmt = $this->pdo->prepare('DELETE FROM examples WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function searchCategories(string $query): array {
        $stmt = $this->pdo->prepare('SELECT * FROM categories WHERE name LIKE :q ORDER BY name');
        $stmt->execute(['q' => '%' . $query . '%']);

        $categories = [];
        foreach ($stmt->fetchAll() as $row) {
            $categories[(int) $row['id']] = new Category((int) $row['id'], $row['name']);
        }
        return $categories;
    }

    public function searchCommands(string $query): array {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM commands
             WHERE name LIKE :q_name OR description LIKE :q_description OR syntax LIKE :q_syntax
             ORDER BY name'
        );
        $like = '%' . $query . '%';
        $stmt->execute(['q_name' => $like, 'q_description' => $like, 'q_syntax' => $like]);

        $commands = [];
        foreach ($stmt->fetchAll() as $row) {
            $commands[(int) $row['id']] = $this->hydrateCommand($row);
        }
        return $commands;
    }

    public function searchExamples(string $query): array {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM examples
             WHERE description LIKE :q_description OR code LIKE :q_code
             ORDER BY id'
        );
        $like = '%' . $query . '%';
        $stmt->execute(['q_description' => $like, 'q_code' => $like]);
        return $this->toExampleItems($stmt->fetchAll());
    }

    public function findAllExamples(): array {
        $rows = $this->pdo->query('SELECT * FROM examples ORDER BY id')->fetchAll();
        return $this->toExampleItems($rows);
    }

    private function toExampleItems(array $rows): array {
        $items = [];
        foreach ($rows as $row) {
            $items[] = [
                'command' => $this->findById((int) $row['command_id']),
                'example' => new Example((int) $row['id'], $row['description'], $row['code']),
            ];
        }
        return $items;
    }

    private function hydrateCommand(array $row): Command {
        $command = new Command(
            (int) $row['id'], $row['name'],
            $this->findCategoryById((int) $row['category_id']),
            $row['description'], $row['syntax'], $row['screenshot']
        );

        $stmt = $this->pdo->prepare('SELECT * FROM examples WHERE command_id = :id ORDER BY id');
        $stmt->execute(['id' => $row['id']]);
        foreach ($stmt->fetchAll() as $exampleRow) {
            $command->addExample(new Example(
                (int) $exampleRow['id'], $exampleRow['description'], $exampleRow['code']
            ));
        }
        return $command;
    }
}
