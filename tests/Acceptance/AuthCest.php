<?php

namespace Tests\Acceptance;

use Tests\Support\AcceptanceTester;

class AuthCest
{
    private string $uniqueUsername;
    private string $password = 'SecurePass123!';

    public function _before(AcceptanceTester $I): void
    {
        $this->uniqueUsername = 'qa_user_' . time() . '_' . rand(100, 999);
    }

    // ==========================================
    // ТЕСТИ РЕЄСТРАЦІЇ
    // ==========================================

    public function testRegistrationPageLayout(AcceptanceTester $I): void
    {
        $I->wantTo('перевірити наявність необхідних елементів на сторінці реєстрації');
        $I->amOnPage('/register');
        
        $I->see('Реєстрація', 'h2');
        $I->see('Створіть новий акаунт', 'h3');
        $I->seeElement('input', ['id' => 'username', 'name' => 'username']);
        $I->seeElement('input', ['id' => 'password', 'name' => 'password', 'type' => 'password']);
        $I->seeElement('button', ['type' => 'submit']);
        $I->seeLink('Увійти', '/login');
    }

    public function testSuccessfulRegistrationRedirectsToLogin(AcceptanceTester $I): void
    {
        $I->wantTo('успішно зареєструватися та перевірити редирект');
        $I->amOnPage('/register');
        
        $I->fillField('username', $this->uniqueUsername);
        $I->fillField('password', $this->password);
        $I->click('Зареєструватися');

        $I->seeInCurrentUrl('/login');
        $I->see('Авторизуйтесь для створення опитувань', 'h3');
    }

    public function testRegistrationFailsWithExistingUsername(AcceptanceTester $I): void
    {
        $I->wantTo('отримати повідомлення про помилку при реєстрації існуючого логіну');
        
        $I->amOnPage('/register');
        $I->fillField('username', $this->uniqueUsername);
        $I->fillField('password', $this->password);
        $I->click('Зареєструватися');

        $I->amOnPage('/register');
        $I->fillField('username', $this->uniqueUsername);
        $I->fillField('password', 'SomeOtherPassword123');
        $I->click('Зареєструватися');

        $I->seeInCurrentUrl('/register');
        $I->see('Помилка:');
    }

    // ==========================================
    // ТЕСТИ ЛОГІНУ
    // ==========================================

    public function testLoginPageLayout(AcceptanceTester $I): void
    {
        $I->wantTo('перевірити наявність необхідних елементів на сторінці логіну');
        $I->amOnPage('/login');
        
        $I->see('Вхід', 'h2');
        $I->seeElement('input', ['id' => 'username', 'name' => 'username']);
        $I->seeElement('input', ['id' => 'password', 'name' => 'password', 'type' => 'password']);
        $I->seeElement('button', ['type' => 'submit']);
        $I->seeLink('Створити', '/register');
    }

    public function testSuccessfulLoginSetsCookieAndRedirects(AcceptanceTester $I): void
    {
        $I->wantTo('успішно залогінитися, отримати куку та перейти на головну');
        
        $I->amOnPage('/register');
        $I->fillField('username', $this->uniqueUsername);
        $I->fillField('password', $this->password);
        $I->click('Зареєструватися');

        $I->amOnPage('/login');
        $I->fillField('username', $this->uniqueUsername);
        $I->fillField('password', $this->password);
        $I->click('Увійти');

        $I->seeInCurrentUrl('/');
        $I->seeCookie('auth_token');
    }

    public function testLoginFailsWithWrongPassword(AcceptanceTester $I): void
    {
        $I->wantTo('отримати помилку при вводі неправильного пароля');
        
        $I->amOnPage('/register');
        $I->fillField('username', $this->uniqueUsername);
        $I->fillField('password', $this->password);
        $I->click('Зареєструватися');

        $I->amOnPage('/login');
        $I->fillField('username', $this->uniqueUsername);
        $I->fillField('password', 'WrongPassword!@#'); // Вводимо неправильний
        $I->click('Увійти');

        $I->seeInCurrentUrl('/login');
        $I->see('Помилка:');
    }

    // ==========================================
    // ТЕСТИ ЛОГАУТУ
    // ==========================================

    public function testLogoutClearsCookieAndRedirects(AcceptanceTester $I): void
    {
        $I->wantTo('перевірити, що логаут видаляє auth_token та редиректить');
        
        $I->amOnPage('/register');
        $I->fillField('username', $this->uniqueUsername);
        $I->fillField('password', $this->password);
        $I->click('Зареєструватися');
        
        $I->amOnPage('/login');
        $I->fillField('username', $this->uniqueUsername);
        $I->fillField('password', $this->password);
        $I->click('Увійти');
        
        $I->seeCookie('auth_token');

        $I->amOnPage('/logout');

        $I->seeInCurrentUrl('/login');
        $I->dontSeeCookie('auth_token');
    }
}