<?php
class CommandRepository {
    private array $categories = [];
    private array $commands = [];
    private int $nextCategoryId = 1;
    private int $nextCommandId = 1;
    private int $nextExampleId = 1;

    public function __construct(
        private string $categoriesFile,
        private string $commandsFile,
        private string $examplesFile
    ) {
        $this->loadCategories();
        $this->loadCommands();
        $this->loadExamples();
    }

    private function readCsv(string $file): array {
        $rows = [];
        $handle = fopen($file, 'r');
        if ($handle === false) {
            return $rows;
        }
        fgetcsv($handle, 0, ',', '"', '');
        while (($row = fgetcsv($handle, 0, ',', '"', '')) !== false) {
            if ($row !== [null]) {
                $rows[] = $row;
            }
        }
        fclose($handle);
        return $rows;
    }

    private function writeCsv(string $file, array $header, array $rows): void {
        $handle = fopen($file, 'w');
        fputcsv($handle, $header, ',', '"', '');
        foreach ($rows as $row) {
            fputcsv($handle, $row, ',', '"', '');
        }
        fclose($handle);
    }

    private function loadCategories(): void {
        foreach ($this->readCsv($this->categoriesFile) as $row) {
            [$id, $name] = $row;
            $this->categories[(int) $id] = new Category((int) $id, $name);
            $this->nextCategoryId = max($this->nextCategoryId, (int) $id + 1);
        }
    }

    private function loadCommands(): void {
        foreach ($this->readCsv($this->commandsFile) as $row) {
            $row = array_pad($row, 6, '');
            [$id, $name, $categoryId, $description, $syntax, $screenshot] = $row;
            $this->commands[(int) $id] = new Command(
                (int) $id, $name, $this->categories[(int) $categoryId],
                $description, $syntax, $screenshot !== '' ? $screenshot : null
            );
            $this->nextCommandId = max($this->nextCommandId, (int) $id + 1);
        }
    }

    private function loadExamples(): void {
        foreach ($this->readCsv($this->examplesFile) as $row) {
            [$id, $commandId, $description, $code] = $row;
            if (isset($this->commands[(int) $commandId])) {
                $this->commands[(int) $commandId]->addExample(
                    new Example((int) $id, $description, $code)
                );
            }
            $this->nextExampleId = max($this->nextExampleId, (int) $id + 1);
        }
    }

    private function saveCategories(): void {
        $rows = [];
        foreach ($this->categories as $category) {
            $rows[] = [$category->getId(), $category->getName()];
        }
        $this->writeCsv($this->categoriesFile, ['id', 'name'], $rows);
    }

    private function saveCommands(): void {
        $commandRows = [];
        $exampleRows = [];
        foreach ($this->commands as $command) {
            $commandRows[] = [
                $command->getId(), $command->getName(),
                $command->getCategory()->getId(),
                $command->getDescription(), $command->getSyntax(),
                $command->getScreenshot() ?? '',
            ];
            foreach ($command->getExamples() as $example) {
                $exampleRows[] = [
                    $example->getId(), $command->getId(),
                    $example->getDescription(), $example->getCode(),
                ];
            }
        }
        $this->writeCsv(
            $this->commandsFile,
            ['id', 'name', 'category_id', 'description', 'syntax', 'screenshot'],
            $commandRows
        );
        $this->writeCsv(
            $this->examplesFile,
            ['id', 'command_id', 'description', 'code'],
            $exampleRows
        );
    }

    public function getCategories(): array {
        return $this->categories;
    }

    public function findCategoryById(int $id): ?Category {
        return $this->categories[$id] ?? null;
    }

    public function categoryExists(string $name, ?int $exceptId = null): bool {
        foreach ($this->categories as $category) {
            if ($category->getId() === $exceptId) {
                continue;
            }
            if (mb_strtolower($category->getName()) === mb_strtolower($name)) {
                return true;
            }
        }
        return false;
    }

    public function findAll(): array {
        return $this->commands;
    }

    public function findById(int $id): ?Command {
        return $this->commands[$id] ?? null;
    }

    public function commandExists(string $name, ?int $exceptId = null): bool {
        foreach ($this->commands as $command) {
            if ($command->getId() === $exceptId) {
                continue;
            }
            if (mb_strtolower($command->getName()) === mb_strtolower($name)) {
                return true;
            }
        }
        return false;
    }

    public function createCategory(string $name): Category {
        $category = new Category($this->nextCategoryId++, $name);
        $this->categories[$category->getId()] = $category;
        $this->saveCategories();
        return $category;
    }

    public function create(
        string $name, Category $category, string $description,
        string $syntax, ?string $screenshot = null
    ): Command {
        $command = new Command(
            $this->nextCommandId++, $name, $category,
            $description, $syntax, $screenshot
        );
        $this->commands[$command->getId()] = $command;
        $this->saveCommands();
        return $command;
    }

    public function attachScreenshot(int $commandId, string $filename): bool {
        $command = $this->findById($commandId);
        if ($command === null) {
            return false;
        }
        $command->setScreenshot($filename);
        $this->saveCommands();
        return true;
    }

    public function addExample(
        int $commandId, string $description, string $code
    ): bool {
        $command = $this->findById($commandId);
        if ($command === null) {
            return false;
        }
        $command->addExample(
            new Example($this->nextExampleId++, $description, $code)
        );
        $this->saveCommands();
        return true;
    }

    public function updateCategory(int $id, string $name): bool {
        $category = $this->findCategoryById($id);
        if ($category === null) {
            return false;
        }
        $category->setName($name);
        $this->saveCategories();
        return true;
    }

    public function deleteCategory(int $id): bool {
        if (!isset($this->categories[$id])) {
            return false;
        }
        foreach ($this->commands as $command) {
            if ($command->getCategory()->getId() === $id) {
                return false;
            }
        }
        unset($this->categories[$id]);
        $this->saveCategories();
        return true;
    }

    public function updateCommand(
        int $id, string $name, Category $category, string $description,
        string $syntax, ?string $screenshot
    ): bool {
        $command = $this->findById($id);
        if ($command === null) {
            return false;
        }
        $command->setName($name);
        $command->setCategory($category);
        $command->setDescription($description);
        $command->setSyntax($syntax);
        $command->setScreenshot($screenshot);
        $this->saveCommands();
        return true;
    }

    public function deleteCommand(int $id): bool {
        if (!isset($this->commands[$id])) {
            return false;
        }
        unset($this->commands[$id]);
        $this->saveCommands();
        return true;
    }

    public function findExampleById(int $id): ?Example {
        foreach ($this->commands as $command) {
            foreach ($command->getExamples() as $example) {
                if ($example->getId() === $id) {
                    return $example;
                }
            }
        }
        return null;
    }

    public function findCommandByExampleId(int $id): ?Command {
        foreach ($this->commands as $command) {
            foreach ($command->getExamples() as $example) {
                if ($example->getId() === $id) {
                    return $command;
                }
            }
        }
        return null;
    }

    public function updateExample(int $id, string $description, string $code): bool {
        $example = $this->findExampleById($id);
        if ($example === null) {
            return false;
        }
        $example->setDescription($description);
        $example->setCode($code);
        $this->saveCommands();
        return true;
    }

    public function deleteExample(int $id): bool {
        foreach ($this->commands as $command) {
            if ($command->removeExample($id)) {
                $this->saveCommands();
                return true;
            }
        }
        return false;
    }
}
