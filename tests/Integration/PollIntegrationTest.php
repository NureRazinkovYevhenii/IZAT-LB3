<?php

namespace Tests\Integration;

use App\Repositories\UserRepository;
use App\Repositories\PollRepository;
use App\Services\AuthService;
use App\Services\PollService;
use Exception;

class PollIntegrationTest extends DatabaseTestCase
{
    private AuthService $authService;
    private PollService $pollService;

    protected function setUp(): void
    {
        parent::setUp();
        
        $userRepo = new UserRepository($this->pdo);
        $pollRepo = new PollRepository($this->pdo);
        
        $this->authService = new AuthService($userRepo);
        $this->pollService = new PollService($pollRepo);
    }

    private function getTestUserId(string $username): int
    {
        $this->authService->register($username, 'pass123');
        $token = $this->authService->login($username, 'pass123');
        return $this->authService->checkAuth($token)->id;
    }

    // --- ТЕСТИ СТВОРЕННЯ ОПИТУВАННЯ ---

    public function testCreatePollSuccessfullySavesToDatabase(): void
    {
        $creatorId = $this->getTestUserId('creator');
        $question = "Яку мову вивчати?";
        $options = ['PHP', 'C#', 'Python'];

        $this->pollService->createPoll($question, $options, $creatorId);

        $polls = $this->pollService->getAllPolls();
        $this->assertCount(1, $polls, "В базі має бути 1 опитування.");
        
        $pollDb = $this->pollService->getPollById($polls[0]->id);
        $this->assertEquals($question, $pollDb->question);
        $this->assertCount(3, $pollDb->options, "Має зберегтися 3 варіанти відповіді.");
        $this->assertEquals('PHP', $pollDb->options[0]->optionText);
    }

    // --- ТЕСТИ ГОЛОСУВАННЯ ---

    public function testVoteSuccessfullySavesVoteAndIncrementsCount(): void
    {
        $creatorId = $this->getTestUserId('creator');
        $voterId = $this->getTestUserId('voter');
        
        $this->pollService->createPoll("Таб чи Пробіл?", ['Таб', 'Пробіл'], $creatorId);
        $pollId = $this->pollService->getAllPolls()[0]->id;
        $optionId = $this->pollService->getPollById($pollId)->options[0]->id; // Беремо 'Таб'

        $this->pollService->vote($pollId, $optionId, $voterId);

        $updatedPoll = $this->pollService->getPollById($pollId);
        $this->assertEquals(1, $updatedPoll->options[0]->votesCount, "Лічильник першого варіанту має стати 1.");
        $this->assertEquals(0, $updatedPoll->options[1]->votesCount, "Лічильник другого варіанту має лишитись 0.");

        $this->assertTrue($this->pollService->hasUserVoted($pollId, $voterId));
    }

    public function testCannotVoteTwiceInSamePoll(): void
    {
        $creatorId = $this->getTestUserId('creator');
        $voterId = $this->getTestUserId('voter');
        
        $this->pollService->createPoll("Кава чи Чай?", ['Кава', 'Чай'], $creatorId);
        $pollId = $this->pollService->getAllPolls()[0]->id;
        $optionId = $this->pollService->getPollById($pollId)->options[0]->id;

        $this->pollService->vote($pollId, $optionId, $voterId);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Ви вже голосували в цьому опитуванні.");

        $this->pollService->vote($pollId, $optionId, $voterId);
    }

    public function testDatabaseTransactionRollsBackOnInvalidVote(): void
    {
        $voterId = $this->getTestUserId('voter');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Сталася помилка при збереженні голосу.");

        $this->pollService->vote(999, 999, $voterId);
    }
}