<?php

namespace App\Controllers;

use App\Services\PollService;
use App\Services\AuthService;
use Exception;

class PollController
{
    public function __construct(
        private PollService $pollService,
        private AuthService $authService
    ) {}

    // Допоміжний метод для отримання поточного юзера
    private function getCurrentUser()
    {
        $token = $_COOKIE['auth_token'] ?? null;
        return $this->authService->checkAuth($token);
    }

    // Головна сторінка: список опитувань
    public function index(): void
    {
        $user = $this->getCurrentUser();
        $polls = $this->pollService->getAllPolls();
        
        require_once __DIR__ . '/../../views/home.php';
    }

    // Сторінка створення опитування
    public function showCreate(): void
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            header("Location: /login");
            exit;
        }
        
        require_once __DIR__ . '/../../views/create_poll.php';
    }

    // Обробка форми створення
    public function create(): void
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            header("Location: /login");
            exit;
        }

        $question = $_POST['question'] ?? '';
        $options = $_POST['options'] ?? [];

        try {
            $this->pollService->createPoll($question, $options, $user->id);
            header("Location: /");
            exit;
        } catch (Exception $e) {
            $error = $e->getMessage();
            require_once __DIR__ . '/../../views/create_poll.php';
        }
    }

    public function showPoll(): void
    {
        $user = $this->getCurrentUser();
        $id = (int)($_GET['id'] ?? 0);
        
        $poll = $this->pollService->getPollById($id);

        if (!$poll) {
            http_response_code(404);
            echo "Опитування не знайдено.";
            return;
        }

        $hasVoted = $user ? $this->pollService->hasUserVoted($id, $user->id) : false;

        require_once __DIR__ . '/../../views/poll.php';
    }

    // Обробка голосу
    public function vote(): void
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            header("Location: /login");
            exit;
        }

        $pollId = (int)($_POST['poll_id'] ?? 0);
        $optionId = (int)($_POST['option_id'] ?? 0);

        try {
            $this->pollService->vote($pollId, $optionId, $user->id);
            header("Location: /poll?id=" . $pollId);
            exit;
        } catch (Exception $e) {
            echo "Помилка: " . $e->getMessage() . ' <a href="/poll?id=' . $pollId . '">Повернутися</a>';
        }
    }
}