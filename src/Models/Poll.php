<?php

namespace App\Models;

class Poll
{
    public function __construct(
        public string $question,
        public int $creatorId,
        public ?int $id = null,
        public array $options = []
    ) {}
}