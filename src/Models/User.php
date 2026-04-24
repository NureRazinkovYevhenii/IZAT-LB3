<?php

namespace App\Models;

class User
{
    public function __construct(
        public string $username,
        public string $passwordHash,
        public ?int $id = null,
        public ?string $token = null
    ) {}
}