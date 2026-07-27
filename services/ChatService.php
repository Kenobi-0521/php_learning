<?php
/* ============================================================
   StudyMate AI — ChatService v2
   AI 对话管理：会话列表、消息记录、上下文构建
   ============================================================ */

class ChatService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** 获取用户的会话列表 */
    public function listByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT c.*, COUNT(m.id) AS message_count
               FROM ai_chats c
               LEFT JOIN ai_messages m ON c.id = m.chat_id
              WHERE c.user_id = ?
              GROUP BY c.id
              ORDER BY c.updated_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** 创建新会话 */
    public function create(int $userId, string $title = '新会话'): int
    {
        $this->pdo->prepare(
            'INSERT INTO ai_chats(user_id, title, created_at, updated_at) VALUES(?, ?, NOW(), NOW())'
        )->execute([$userId, $title]);
        return (int)$this->pdo->lastInsertId();
    }

    /** 获取会话详情（含权限校验） */
    public function getChat(int $chatId, int $userId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM ai_chats WHERE id = ? AND user_id = ?');
        $stmt->execute([$chatId, $userId]);
        return $stmt->fetch() ?: null;
    }

    /** 获取会话消息 */
    public function getMessages(int $chatId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM ai_messages WHERE chat_id = ? ORDER BY id ASC');
        $stmt->execute([$chatId]);
        return $stmt->fetchAll();
    }

    /** 保存用户消息 */
    public function saveMessage(int $chatId, string $role, string $content): int
    {
        $this->pdo->prepare(
            'INSERT INTO ai_messages(chat_id, role, content, created_at) VALUES(?,?,?,NOW())'
        )->execute([$chatId, $role, $content]);
        return (int)$this->pdo->lastInsertId();
    }

    /** 构建 AI 上下文（最近 10 条） */
    public function buildContext(int $chatId, string $systemPrompt): array
    {
        $rows = $this->pdo->prepare(
            'SELECT role, content FROM ai_messages WHERE chat_id = ? ORDER BY id DESC LIMIT 10'
        );
        $rows->execute([$chatId]);
        $history = array_reverse($rows->fetchAll());

        $messages = [['role' => 'system', 'content' => $systemPrompt]];
        foreach ($history as $r) {
            $messages[] = ['role' => $r['role'], 'content' => $r['content']];
        }
        return $messages;
    }

    /** 更新会话标题 + 时间 */
    public function touch(int $chatId, ?string $title = null): void
    {
        if ($title !== null) {
            $this->pdo->prepare('UPDATE ai_chats SET title = ?, updated_at = NOW() WHERE id = ?')->execute([$title, $chatId]);
        } else {
            $this->pdo->prepare('UPDATE ai_chats SET updated_at = NOW() WHERE id = ?')->execute([$chatId]);
        }
    }

    /** 管理员：获取所有消息记录 */
    public function listAllMessages(int $limit = 300): array
    {
        return $this->pdo->query(
            "SELECT m.*, u.username, c.title AS chat_title
               FROM ai_messages m
               JOIN ai_chats c ON m.chat_id = c.id
               JOIN users u ON c.user_id = u.id
              ORDER BY m.id DESC
              LIMIT $limit"
        )->fetchAll();
    }
}
