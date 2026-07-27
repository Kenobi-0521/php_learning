<?php
/* ============================================================
   StudyMate AI — KnowledgeService v2
   知识库收藏管理
   ============================================================ */

class KnowledgeService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** 获取用户的知识库条目 */
    public function listByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM knowledge_items WHERE user_id = ? ORDER BY id DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** 收藏（去重） */
    public function toggle(int $userId, string $sourceType, int $sourceId, string $title, string $content): array
    {
        // 检查是否已存在
        $check = $this->pdo->prepare(
            'SELECT id FROM knowledge_items WHERE user_id = ? AND source_type = ? AND source_id = ? AND title = ?'
        );
        $check->execute([$userId, $sourceType, $sourceId, $title]);

        if ($check->fetch()) {
            // 已存在 → 取消收藏
            $this->pdo->prepare(
                'DELETE FROM knowledge_items WHERE user_id = ? AND source_type = ? AND source_id = ? AND title = ?'
            )->execute([$userId, $sourceType, $sourceId, $title]);
            return ['ok' => true, 'action' => 'removed'];
        }

        // 新收藏
        save_knowledge($this->pdo, $userId, $sourceType, $sourceId, $title, $content);
        return ['ok' => true, 'action' => 'added'];
    }

    /** 获取某类来源的收藏内容 */
    public function getBySource(int $userId, string $sourceType, int $sourceId): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT content FROM knowledge_items WHERE user_id = ? AND source_type = ? AND source_id = ? LIMIT 1'
        );
        $stmt->execute([$userId, $sourceType, $sourceId]);
        return $stmt->fetch() ?: null;
    }

    /** 删除收藏 */
    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM knowledge_items WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        return $stmt->rowCount() > 0;
    }
}
