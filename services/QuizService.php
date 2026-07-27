<?php
/* ============================================================
   StudyMate AI — QuizService v2
   AI 题目生成 + 历史记录
   ============================================================ */

class QuizService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** 保存生成记录 */
    public function saveSet(int $userId, string $subject, string $prompt): int
    {
        $this->pdo->prepare(
            'INSERT INTO quiz_sets(user_id, title, prompt, created_at) VALUES(?, ?, ?, NOW())'
        )->execute([$userId, $subject . '练习题', $prompt]);
        return (int)$this->pdo->lastInsertId();
    }

    /** 最近的生成记录 */
    public function recentByUser(int $userId, int $limit = 10): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM quiz_sets WHERE user_id = ? ORDER BY id DESC LIMIT ' . $limit
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
