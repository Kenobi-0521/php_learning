<?php
/* ============================================================
   StudyMate AI — WrongQuestionService v2
   错题 CRUD + 状态管理
   ============================================================ */

class WrongQuestionService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** 获取用户的所有错题 */
    public function listByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT w.*, s.name AS subject
               FROM wrong_questions w
               LEFT JOIN subjects s ON w.subject_id = s.id
              WHERE w.user_id = ?
              ORDER BY w.id DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** 获取单道错题 */
    public function getById(int $id, int $userId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM wrong_questions WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    /** 保存错题 */
    public function save(int $userId, int $id, array $data): int
    {
        $title     = trim($data['title'] ?? '');
        $question  = trim($data['question'] ?? '');
        $answer    = trim($data['answer'] ?? '');
        $analysis  = trim($data['analysis'] ?? '');
        $subjectId = $data['subject_id'] ?: null;
        $status    = $data['status'] ?? '待复习';

        if ($id) {
            $this->pdo->prepare(
                'UPDATE wrong_questions SET subject_id=?, title=?, question=?, answer=?, analysis=?, status=?, updated_at=NOW() WHERE id=? AND user_id=?'
            )->execute([$subjectId, $title, $question, $answer, $analysis, $status, $id, $userId]);
            return $id;
        }

        $this->pdo->prepare(
            'INSERT INTO wrong_questions(user_id, subject_id, title, question, answer, analysis, status, created_at, updated_at) VALUES(?,?,?,?,?,?,?,NOW(),NOW())'
        )->execute([$userId, $subjectId, $title, $question, $answer, $analysis, $status]);
        return (int)$this->pdo->lastInsertId();
    }

    /** 删除错题 */
    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM wrong_questions WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        return $stmt->rowCount() > 0;
    }

    /** 管理员：获取全部错题 */
    public function listAll(int $limit = 200): array
    {
        return $this->pdo->query(
            "SELECT t.*, u.username FROM wrong_questions t JOIN users u ON t.user_id=u.id ORDER BY t.id DESC LIMIT $limit"
        )->fetchAll();
    }

    /** 管理员：删除任意错题 */
    public function deleteById(int $id): void
    {
        $this->pdo->prepare('DELETE FROM wrong_questions WHERE id = ?')->execute([$id]);
    }
}
