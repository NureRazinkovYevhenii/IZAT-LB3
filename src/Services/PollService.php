<?php

namespace App\Services;

use App\Repositories\IPollRepository;
use App\Models\Poll;
use Exception;

class PollService
{
    public function __construct(private IPollRepository $pollRepository) {}

    // Створення опитування
    public function createPoll(string $question, array $options, int $creatorId): void
    {
        $options = array_map('trim', $options);
        $options = array_filter($options, fn($opt) => $opt !== '');

        if (count($options) < 2) {
            throw new Exception("Опитування повинно мати мінімум 2 заповнених варіанти відповіді.");
        }

        if (trim($question) === '') {
            throw new Exception("Питання не може бути порожнім.");
        }

        $poll = new Poll($question, $creatorId);
        $pollId = $this->pollRepository->createPoll($poll);

        foreach ($options as $optionText) {
            $this->pollRepository->addOption($pollId, $optionText);
        }
    }

    // Отримання всіх опитувань для головної сторінки
    public function getAllPolls(): array
    {
        return $this->pollRepository->findAll();
    }

    // Отримання одного опитування з деталями
    public function getPollById(int $id): ?Poll
    {
        return $this->pollRepository->findById($id);
    }

    // Перевірка, чи голосував юзер
    public function hasUserVoted(int $pollId, int $userId): bool
    {
        return $this->pollRepository->hasUserVoted($pollId, $userId);
    }

    // Процес голосування
    public function vote(int $pollId, int $optionId, int $userId): void
    {
        if ($this->hasUserVoted($pollId, $userId)) {
            throw new Exception("Ви вже голосували в цьому опитуванні.");
        }

        if (!$this->pollRepository->vote($pollId, $optionId, $userId)) {
            throw new Exception("Сталася помилка при збереженні голосу.");
        }
    }
}