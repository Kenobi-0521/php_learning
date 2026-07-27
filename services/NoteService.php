<?php
/* ============================================================
   StudyMate AI — NoteService v2
   笔记 CRUD + AI 总结
   ============================================================ */

class NoteService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** 获取用户的所有笔记（支持搜索） */
    public function listByUser(int $userId, string $query = ''): array
    {
        $sql = 'SELECT n.*, s.name AS subject
                  FROM notes n
                  LEFT JOIN subjects s ON n.subject_id = s.id
                 WHERE n.user_id = ?';
        $params = [$userId];

        if ($query !== '') {
            $sql .= ' AND (n.title LIKE ? OR n.content LIKE ?)';
            $params[] = "%{$query}%";
            $params[] = "%{$query}%";
        }
        $sql .= ' ORDER BY n.updated_at DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** 获取单篇笔记 */
    public function getById(int $id, int $userId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM notes WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    /** 保存笔记（新建或更新） */
    public function save(int $userId, int $id, array $data): int
    {
        $title     = trim($data['title'] ?? '');
        $content   = trim($data['content'] ?? '');
        $subjectId = $data['subject_id'] ?: null;
        $summary   = $data['summary'] ?? '';

        if ($id) {
            $this->pdo->prepare(
                'UPDATE notes SET title=?, content=?, subject_id=?, summary=?, updated_at=NOW() WHERE id=? AND user_id=?'
            )->execute([$title, $content, $subjectId, $summary, $id, $userId]);
            return $id;
        }

        $this->pdo->prepare(
            'INSERT INTO notes(user_id, subject_id, title, content, summary, created_at, updated_at) VALUES(?,?,?,?,?,NOW(),NOW())'
        )->execute([$userId, $subjectId, $title, $content, $summary]);
        return (int)$this->pdo->lastInsertId();
    }

    /** 删除笔记 */
    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM notes WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        return $stmt->rowCount() > 0;
    }

    /** 管理员：获取全部笔记 */
    public function listAll(int $limit = 200): array
    {
        return $this->pdo->query(
            "SELECT t.*, u.username FROM notes t JOIN users u ON t.user_id=u.id ORDER BY t.id DESC LIMIT $limit"
        )->fetchAll();
    }

    /** 管理员：删除任意笔记 */
    public function deleteById(int $id): void
    {
        $this->pdo->prepare('DELETE FROM notes WHERE id = ?')->execute([$id]);
    }
}
