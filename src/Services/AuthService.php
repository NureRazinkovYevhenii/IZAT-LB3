<?php

namespace App\Services;

use App\Repositories\IUserRepository;
use App\Models\User;
use Exception;

class AuthService
{
    public function __construct(private IUserRepository $userRepository) {}

    public function register(string $username, string $password): void
    {
        if (trim($password) === '') {
            throw new Exception("Пароль не може бути порожнім.");
        }

        if ($this->userRepository->findByUsername($username)) {
            throw new Exception("Користувач з таким ім'ям вже існує.");
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $user = new User($username, $hash);

        if (!$this->userRepository->create($user)) {
            throw new Exception("Помилка при створенні користувача.");
        }
    }

    public function login(string $username, string $password): string
    {
        $user = $this->userRepository->findByUsername($username);

        if (!$user || !password_verify($password, $user->passwordHash)) {
            throw new Exception("Невірний логін або пароль.");
        }

        $token = bin2hex(random_bytes(32));
        
        $this->userRepository->updateToken($user->id, $token);

        return $token;
    }

    public function checkAuth(?string $token): ?User
    {
        if (!$token) {
            return null;
        }
        return $this->userRepository->findByToken($token);
    }
}