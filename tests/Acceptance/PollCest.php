<?php

namespace Tests\Acceptance;

use Tests\Support\AcceptanceTester;

class PollCest
{
    private string $username;
    private string $password = 'QA_Pass123!';

    public function _before(AcceptanceTester $I): void
    {
        $this->username = 'qa_voter_' . time() . '_' . rand(1000, 9999);
    }

    private function authenticate(AcceptanceTester $I): void
    {
        $I->amOnPage('/register');
        $I->fillField('username', $this->username);
        $I->fillField('password', $this->password);
        $I->click('Зареєструватися');

        $I->amOnPage('/login');
        $I->fillField('username', $this->username);
        $I->fillField('password', $this->password);
        $I->click('Увійти');
    }

    // ==========================================
    // ТЕСТИ ГОЛОВНОЇ СТОРІНКИ (home.php)
    // ==========================================

    public function testHomePageLayoutForGuest(AcceptanceTester $I): void
    {
        $I->wantTo('перевірити вигляд головної сторінки для неавторизованого користувача');
        $I->amOnPage('/');
        
        $I->see('Система голосування', 'strong');
        $I->seeLink('Увійти', '/login');
        $I->seeLink('Реєстрація', '/register');
        $I->dontSee('Створити опитування');
        $I->dontSee('Вийти');
        
        $I->see('Останні опитування', 'h2');
    }

    public function testHomePageLayoutForAuthenticatedUser(AcceptanceTester $I): void
    {
        $I->wantTo('перевірити вигляд головної сторінки після авторизації');
        $this->authenticate($I);
        
        $I->amOnPage('/');
        $I->see("Привіт, " . $this->username);
        $I->seeLink('Створити опитування', '/create');
        $I->seeLink('Вийти', '/logout');
        $I->dontSeeLink('Увійти', '/login');
    }

    // ==========================================
    // ТЕСТИ СТВОРЕННЯ ОПИТУВАННЯ (create_poll.php)
    // ==========================================

    public function testGuestIsRedirectedFromCreatePage(AcceptanceTester $I): void
    {
        $I->wantTo('переконатися, що аноніми не можуть зайти на сторінку створення');
        $I->amOnPage('/create');
        $I->seeInCurrentUrl('/login');
        $I->see('Авторизуйтесь для створення опитувань');
    }

    public function testCreatePollPageLayoutAndSuccessfulCreation(AcceptanceTester $I): void
    {
        $I->wantTo('перевірити форму та успішно створити опитування');
        $this->authenticate($I);
        
        $I->amOnPage('/create');
        $I->see('Нове опитування', 'h2');
        $I->seeElement('input', ['name' => 'question']);
        $I->seeElement('input', ['placeholder' => 'Варіант 1']);
        $I->seeElement('input', ['placeholder' => 'Варіант 2']);

        $uniqueQuestion = 'Tabs or Spaces? ' . time();

        $I->fillField('question', $uniqueQuestion);
        $I->fillField('//input[@placeholder="Варіант 1"]', 'Tabs');
        $I->fillField('//input[@placeholder="Варіант 2"]', 'Spaces');
        $I->click('Створити опитування');

        $I->seeInCurrentUrl('/');
        $I->see($uniqueQuestion, 'strong');
        $I->seeLink('Переглянути / Голосувати');
    }

    // ==========================================
    // ТЕСТИ ПЕРЕГЛЯДУ ТА ГОЛОСУВАННЯ (poll.php)
    // ==========================================

    public function testPollPageNotFound(AcceptanceTester $I): void
    {
        $I->wantTo('отримати 404 при неіснуючому опитуванні');
        $I->amOnPage('/poll?id=999999');
        $I->see('Опитування не знайдено.');
    }

    public function testGuestSeesResultsButCannotVote(AcceptanceTester $I): void
    {
        $I->wantTo('переконатися, що анонім бачить результати, але не форму голосування');
        
        $this->authenticate($I);
        $question = 'Guest View Test ' . time();
        $I->amOnPage('/create');
        $I->fillField('question', $question);
        $I->fillField('//input[@placeholder="Варіант 1"]', 'Opt 1');
        $I->fillField('//input[@placeholder="Варіант 2"]', 'Opt 2');
        $I->click('Створити опитування');
        
        $I->amOnPage('/logout');

        $I->amOnPage('/');
        $I->see($question);
        $I->click('Переглянути / Голосувати');

        $I->see($question, 'h2');
        $I->see('Щоб проголосувати в цьому опитуванні, будь ласка');
        $I->seeLink('увійдіть', '/login');
        
        $I->see('Результати (Всього голосів: 0)');
        $I->see('Opt 1');
        $I->see('0 (0%)');
        
        $I->dontSeeElement('input', ['type' => 'radio']);
        $I->dontSee('Проголосувати', 'button');
    }

    public function testAuthenticatedUserCanVoteAndSeeResults(AcceptanceTester $I): void
    {
        $I->wantTo('проголосувати авторизованим користувачем та побачити оновлені результати');
        
        $this->authenticate($I);
        
        $question = 'Voting Test ' . time();
        $I->amOnPage('/create');
        $I->fillField('question', $question);
        $I->fillField('//input[@placeholder="Варіант 1"]', 'PHP');
        $I->fillField('//input[@placeholder="Варіант 2"]', 'JS');
        $I->click('Створити опитування');

        $I->click('Переглянути / Голосувати');

        $I->dontSee('Результати (Всього голосів:');
        $I->seeElement('form', ['action' => '/vote']);
        $I->seeElement('input', ['type' => 'radio']);
        
        $optionValue = $I->grabAttributeFrom('//label[contains(., "PHP")]/input', 'value');
        $I->selectOption('option_id', $optionValue);
        $I->click('Проголосувати');

        $I->seeInCurrentUrl('/poll?id=');
        
        $I->see('Результати (Всього голосів: 1)');
        $I->see('1 (100%)');
        $I->see('0 (0%)');
        
        $I->dontSeeElement('form', ['action' => '/vote']);
    }
}