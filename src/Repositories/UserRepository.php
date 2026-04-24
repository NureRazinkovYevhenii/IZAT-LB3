<?php

namespace App\Repositories;

use App\Models\User;
use PDO;

class UserRepository implements IUserRepository
{
    public function __construct(private PDO $pdo) {}

    public function findByUsername(string $username): ?User
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new User($row['username'], $row['password_hash'], $row['id'], $row['token']);
    }

    public function findByToken(string $token): ?User
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE token = :token LIMIT 1");
        $stmt->execute(['token' => $token]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new User($row['username'], $row['password_hash'], $row['id'], $row['token']);
    }

    public function create(User $user): bool
    {
        $stmt = $this->pdo->prepare("INSERT INTO users (username, password_hash) VALUES (:username, :password_hash)");
        return $stmt->execute([
            'username' => $user->username,
            'password_hash' => $user->passwordHash
        ]);
    }

    public function updateToken(int $userId, ?string $token): bool
    {
        $stmt = $this->pdo->prepare("UPDATE users SET token = :token WHERE id = :id");
        return $stmt->execute([
            'token' => $token,
            'id' => $userId
        ]);
    }
}