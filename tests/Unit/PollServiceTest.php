<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\PollService;
use App\Repositories\IPollRepository;
use App\Models\Poll;
use Exception;

class PollServiceTest extends TestCase
{
    private PollService $pollService;
    private $pollRepositoryMock;

    protected function setUp(): void
    {
        $this->pollRepositoryMock = $this->createMock(IPollRepository::class);
        $this->pollService = new PollService($this->pollRepositoryMock);
    }

    // ==========================================
    // ТЕСТИ СТВОРЕННЯ ОПИТУВАННЯ
    // ==========================================

    public function testCreatePollSuccessfullyWithTwoOptions(): void
    {
        $this->pollRepositoryMock->expects($this->once())
             ->method('createPoll')->willReturn(1);

        $this->pollRepositoryMock->expects($this->exactly(2))
             ->method('addOption')->willReturn(true);

        $this->pollService->createPoll('Яка ваша улюблена мова?', ['PHP', 'C#'], 10);
        
        $this->assertTrue(true);
    }

    public function testCreatePollSuccessfullyWithManyOptions(): void
    {
        $options = ['Один', 'Два', 'Три', 'Чотири', 'П\'ять'];

        $this->pollRepositoryMock->expects($this->once())
             ->method('createPoll')->willReturn(2);
             
        $this->pollRepositoryMock->expects($this->exactly(5))
             ->method('addOption')->willReturn(true);

        $this->pollService->createPoll('Тест багатьох варіантів', $options, 10);
        $this->assertTrue(true);
    }

    public function testCreatePollThrowsExceptionIfQuestionIsEmpty(): void
    {
        $this->pollRepositoryMock->expects($this->never())->method('createPoll');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Питання не може бути порожнім.");

        $this->pollService->createPoll('   ', ['Варіант 1', 'Варіант 2'], 10);
    }

    public function testCreatePollThrowsExceptionIfLessThanTwoOptions(): void
    {
        $this->pollRepositoryMock->expects($this->never())->method('createPoll');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Опитування повинно мати мінімум 2 заповнених варіанти відповіді.");

        $this->pollService->createPoll('Питання?', ['Тільки один'], 10);
    }

    public function testCreatePollFiltersEmptyOptionsAndThrowsException(): void
    {
        $this->pollRepositoryMock->expects($this->never())->method('createPoll');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Опитування повинно мати мінімум 2 заповнених варіанти відповіді.");

        $this->pollService->createPoll('Питання?', ['Валідний', '  ', ''], 10);
    }

    // ==========================================
    // ТЕСТИ ГОЛОСУВАННЯ
    // ==========================================

    public function testVoteSuccessfully(): void
    {
        $this->pollRepositoryMock->expects($this->once())
             ->method('hasUserVoted')->with(1, 99)->willReturn(false);
             
        $this->pollRepositoryMock->expects($this->once())
             ->method('vote')->with(1, 5, 99)->willReturn(true);

        $this->pollService->vote(1, 5, 99);
        $this->assertTrue(true);
    }

    public function testVoteThrowsExceptionIfUserAlreadyVoted(): void
    {
        $this->pollRepositoryMock->expects($this->once())
             ->method('hasUserVoted')->with(1, 99)->willReturn(true);
             
        $this->pollRepositoryMock->expects($this->never())
             ->method('vote');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Ви вже голосували в цьому опитуванні.");

        $this->pollService->vote(1, 5, 99);
    }

    public function testVoteThrowsExceptionIfRepositoryFails(): void
    {
        $this->pollRepositoryMock->expects($this->once())
             ->method('hasUserVoted')->willReturn(false);
             
        $this->pollRepositoryMock->expects($this->once())
             ->method('vote')->willReturn(false);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Сталася помилка при збереженні голосу.");

        $this->pollService->vote(1, 5, 99);
    }
}