<?php

namespace App\Repositories;

use App\Models\Poll;
use App\Models\Option;
use PDO;
use Exception;

class PollRepository implements IPollRepository
{
    public function __construct(private PDO $pdo) {}

    public function createPoll(Poll $poll): int
    {
        $stmt = $this->pdo->prepare("INSERT INTO polls (question, creator_id) VALUES (:question, :creator_id)");
        $stmt->execute([
            'question' => $poll->question,
            'creator_id' => $poll->creatorId
        ]);
        
        return (int)$this->pdo->lastInsertId();
    }

    public function addOption(int $pollId, string $optionText): bool
    {
        $stmt = $this->pdo->prepare("INSERT INTO options (poll_id, option_text) VALUES (:poll_id, :option_text)");
        return $stmt->execute([
            'poll_id' => $pollId,
            'option_text' => $optionText
        ]);
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM polls ORDER BY id DESC");
        $pollsData = $stmt->fetchAll();
        
        $polls = [];
        foreach ($pollsData as $row) {
            $polls[] = new Poll($row['question'], $row['creator_id'], $row['id']);
        }
        return $polls;
    }

    public function findById(int $id): ?Poll
    {
        $stmt = $this->pdo->prepare("SELECT * FROM polls WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $pollRow = $stmt->fetch();

        if (!$pollRow) {
            return null;
        }

        $stmtOptions = $this->pdo->prepare("SELECT * FROM options WHERE poll_id = :poll_id");
        $stmtOptions->execute(['poll_id' => $id]);
        $optionsData = $stmtOptions->fetchAll();

        $options = [];
        foreach ($optionsData as $opt) {
            $options[] = new Option($opt['option_text'], $opt['poll_id'], $opt['votes_count'], $opt['id']);
        }

        return new Poll($pollRow['question'], $pollRow['creator_id'], $pollRow['id'], $options);
    }

    public function hasUserVoted(int $pollId, int $userId): bool
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM user_votes WHERE poll_id = :poll_id AND user_id = :user_id");
        $stmt->execute([
            'poll_id' => $pollId,
            'user_id' => $userId
        ]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function vote(int $pollId, int $optionId, int $userId): bool
    {
        try {
            $this->pdo->beginTransaction();

            $stmtVote = $this->pdo->prepare("INSERT INTO user_votes (poll_id, user_id) VALUES (:poll_id, :user_id)");
            $stmtVote->execute([
                'poll_id' => $pollId,
                'user_id' => $userId
            ]);

            $stmtCount = $this->pdo->prepare("UPDATE options SET votes_count = votes_count + 1 WHERE id = :id");
            $stmtCount->execute(['id' => $optionId]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }
}