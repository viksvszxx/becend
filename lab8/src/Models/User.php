<?php
namespace App\Models;

class User
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $login,
        public readonly string $passwordHash,
    ) {}
}
