<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\AuthService;
use App\Repositories\IUserRepository;
use App\Models\User;
use Exception;

class AuthServiceTest extends TestCase
{
    private AuthService $authService;
    private $userRepositoryMock;

    protected function setUp(): void
    {
        $this->userRepositoryMock = $this->createMock(IUserRepository::class);
        $this->authService = new AuthService($this->userRepositoryMock);
    }

    // ==========================================
    // ТЕСТИ РЕЄСТРАЦІЇ
    // ==========================================

    public function testRegisterCreatesUserSuccessfully(): void
    {
        $this->userRepositoryMock->expects($this->once())
             ->method('findByUsername')->willReturn(null);
             
        $this->userRepositoryMock->expects($this->once())
             ->method('create')->willReturn(true);

        $this->authService->register('newuser', 'password123');
        $this->assertTrue(true);
    }

    public function testRegisterThrowsExceptionIfUserExists(): void
    {
        $existingUser = new User('testuser', 'hash');
        
        $this->userRepositoryMock->expects($this->once())
             ->method('findByUsername')->willReturn($existingUser);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Користувач з таким ім'ям вже існує.");

        $this->authService->register('testuser', 'password123');
    }

    public function testRegisterWithEmptyPasswordThrowsException(): void
    {
        $this->userRepositoryMock->expects($this->never())
             ->method('findByUsername');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Пароль не може бути порожнім.");

        $this->authService->register('testuser', '');
    }

    // ==========================================
    // ТЕСТИ ЛОГІНУ
    // ==========================================

    public function testLoginReturnsTokenOnSuccess(): void
    {
        $hash = password_hash('password123', PASSWORD_BCRYPT);
        $validUser = new User('validuser', $hash, 1);

        $this->userRepositoryMock->expects($this->once())
             ->method('findByUsername')->willReturn($validUser);
             
        $this->userRepositoryMock->expects($this->once())
             ->method('updateToken')->willReturn(true);

        $token = $this->authService->login('validuser', 'password123');

        $this->assertIsString($token);
        $this->assertEquals(64, strlen($token));
    }

    public function testLoginThrowsExceptionIfUserNotFound(): void
    {
        $this->userRepositoryMock->expects($this->once())
             ->method('findByUsername')->willReturn(null);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Невірний логін або пароль.");

        $this->authService->login('nonexistent', 'password123');
    }

    public function testLoginThrowsExceptionIfPasswordIsIncorrect(): void
    {
        $hash = password_hash('correct_password', PASSWORD_BCRYPT);
        $validUser = new User('validuser', $hash, 1);

        $this->userRepositoryMock->expects($this->once())
             ->method('findByUsername')->willReturn($validUser);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Невірний логін або пароль.");

        $this->authService->login('validuser', 'wrong_password');
    }

    public function testLoginWithEmptyPasswordThrowsException(): void
    {
        $hash = password_hash('correct_password', PASSWORD_BCRYPT);
        $validUser = new User('validuser', $hash, 1);

        $this->userRepositoryMock->expects($this->once())
             ->method('findByUsername')->willReturn($validUser);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Невірний логін або пароль.");

        $this->authService->login('validuser', '');
    }

    // ==========================================
    // ТЕСТИ ПЕРЕВІРКИ ТОКЕНА
    // ==========================================

    public function testCheckAuthReturnsUserOnSuccess(): void
    {
        $expectedUser = new User('validuser', 'hash', 1, 'valid_token_string');
        
        $this->userRepositoryMock->expects($this->once())
             ->method('findByToken')->willReturn($expectedUser);

        $result = $this->authService->checkAuth('valid_token_string');

        $this->assertNotNull($result);
        $this->assertEquals('validuser', $result->username);
    }

    public function testCheckAuthReturnsNullOnFailure(): void
    {
        $this->userRepositoryMock->expects($this->once())
             ->method('findByToken')->willReturn(null);

        $result = $this->authService->checkAuth('invalid_token_string');

        $this->assertNull($result);
    }

    public function testCheckAuthReturnsNullIfTokenIsNull(): void
    {
        $this->userRepositoryMock->expects($this->never())
             ->method('findByToken');

        $result = $this->authService->checkAuth(null);

        $this->assertNull($result);
    }
}