<?php

namespace Tests\Integration;

use App\Repositories\UserRepository;
use App\Services\AuthService;
use Exception;

class AuthIntegrationTest extends DatabaseTestCase
{
    private AuthService $authService;
    private UserRepository $userRepository;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->userRepository = new UserRepository($this->pdo);
        $this->authService = new AuthService($this->userRepository);
    }

    // --- ТЕСТИ РЕЄСТРАЦІЇ ---

    public function testRegisterSuccessfullySavesToDatabase(): void
    {
        $this->authService->register('john_doe', 'secure_pass_123');
        
        $savedUser = $this->userRepository->findByUsername('john_doe');
        $this->assertNotNull($savedUser, "Користувач має бути збережений у БД.");
        $this->assertEquals('john_doe', $savedUser->username);

        $this->assertTrue(password_verify('secure_pass_123', $savedUser->passwordHash));
    }

    public function testRegisterFailsWhenUsernameAlreadyExists(): void
    {
        $this->authService->register('duplicate_user', 'password123');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Користувач з таким ім'ям вже існує.");

        $this->authService->register('duplicate_user', 'new_password');
    }

    // --- ТЕСТИ ЛОГІНУ ---

    public function testLoginSuccessfullyGeneratesAndSavesToken(): void
    {
        $this->authService->register('jane_doe', 'my_password');

        $token = $this->authService->login('jane_doe', 'my_password');

        $this->assertIsString($token);
        $this->assertEquals(64, strlen($token), "Токен має бути довжиною 64 символи.");

        $savedUser = $this->userRepository->findByUsername('jane_doe');
        $this->assertEquals($token, $savedUser->token, "Токен у БД має збігатися з виданим.");
    }

    public function testLoginFailsWithIncorrectPassword(): void
    {
        $this->authService->register('test_user', 'correct_password');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Невірний логін або пароль.");

        $this->authService->login('test_user', 'wrong_password');
    }

    // --- ТЕСТИ ПЕРЕВІРКИ АВТОРИЗАЦІЇ ---

    public function testCheckAuthReturnsUserByValidToken(): void
    {
        $this->authService->register('auth_user', 'pass');
        $token = $this->authService->login('auth_user', 'pass');

        $loggedInUser = $this->authService->checkAuth($token);

        $this->assertNotNull($loggedInUser);
        $this->assertEquals('auth_user', $loggedInUser->username);
    }

    public function testCheckAuthReturnsNullForInvalidToken(): void
    {
        $loggedInUser = $this->authService->checkAuth('fake_non_existent_token');

        $this->assertNull($loggedInUser, "Невалідний токен має повертати null.");
    }
}