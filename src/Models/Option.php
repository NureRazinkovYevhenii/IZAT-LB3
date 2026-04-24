<?php

namespace App\Models;

class Option
{
    public function __construct(
        public string $optionText,
        public ?int $pollId = null,
        public int $votesCount = 0,
        public ?int $id = null
    ) {}
}