<?php

namespace App\Repositories;

use App\Models\User;

interface IUserRepository
{
    public function findByUsername(string $username): ?User;
    public function findByToken(string $token): ?User;
    public function create(User $user): bool;
    public function updateToken(int $userId, ?string $token): bool;
}