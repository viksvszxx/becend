<?php
namespace App\Models;

class Example {
    public function __construct(
        private int $id,
        private string $description,
        private string $code
    ) {}

    public function getId(): int { return $this->id; }
    public function getDescription(): string { return $this->description; }
    public function getCode(): string { return $this->code; }

    public function setDescription(string $description): void {
        $this->description = $description;
    }
    public function setCode(string $code): void {
        $this->code = $code;
    }

    public function toArray(): array {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'code' => $this->code,
        ];
    }
}
