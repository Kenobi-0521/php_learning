<?php
/* ============================================================
   StudyMate AI — AnnouncementService v2
   系统公告管理
   ============================================================ */

class AnnouncementService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** 已发布的公告（前台展示） */
    public function listPublished(int $limit = 3): array
    {
        return $this->pdo->query(
            "SELECT * FROM announcements WHERE status = 1 ORDER BY id DESC LIMIT $limit"
        )->fetchAll();
    }

    /** 所有公告（管理后台） */
    public function listAll(): array
    {
        return $this->pdo->query('SELECT * FROM announcements ORDER BY id DESC')->fetchAll();
    }

    /** 发布公告 */
    public function create(string $title, string $content): void
    {
        $this->pdo->prepare(
            'INSERT INTO announcements(title, content, status, created_at) VALUES(?,?,1,NOW())'
        )->execute([trim($title), trim($content)]);
    }

    /** 删除公告 */
    public function delete(int $id): void
    {
        $this->pdo->prepare('DELETE FROM announcements WHERE id = ?')->execute([$id]);
    }
}
