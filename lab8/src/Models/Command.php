<?php
namespace App\Models;

class Command {
    private array $examples = [];

    public function __construct(
        private int $id,
        private string $name,
        private Category $category,
        private string $description,
        private string $syntax,
        private ?string $screenshot = null
    ) {}

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getCategory(): Category { return $this->category; }
    public function getDescription(): string { return $this->description; }
    public function getSyntax(): string { return $this->syntax; }
    public function getScreenshot(): ?string { return $this->screenshot; }
    public function getExamples(): array { return $this->examples; }

    public function setName(string $name): void {
        $this->name = $name;
    }
    public function setCategory(Category $category): void {
        $this->category = $category;
    }
    public function setDescription(string $description): void {
        $this->description = $description;
    }
    public function setSyntax(string $syntax): void {
        $this->syntax = $syntax;
    }
    public function setScreenshot(?string $screenshot): void {
        $this->screenshot = $screenshot;
    }

    public function addExample(Example $example): void {
        $this->examples[] = $example;
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category->toArray(),
            'description' => $this->description,
            'syntax' => $this->syntax,
            'screenshot' => $this->screenshot,
            'examples' => array_map(
                fn(Example $e) => $e->toArray(),
                $this->examples
            ),
        ];
    }

    public function removeExample(int $id): bool {
        foreach ($this->examples as $index => $example) {
            if ($example->getId() === $id) {
                unset($this->examples[$index]);
                $this->examples = array_values($this->examples);
                return true;
            }
        }
        return false;
    }
}
