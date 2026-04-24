<?php

namespace App\Repositories;

use App\Models\Poll;

interface IPollRepository
{
    public function createPoll(Poll $poll): int;
    public function addOption(int $pollId, string $optionText): bool;
    public function findAll(): array;
    public function findById(int $id): ?Poll;
    public function hasUserVoted(int $pollId, int $userId): bool;
    public function vote(int $pollId, int $optionId, int $userId): bool;
}