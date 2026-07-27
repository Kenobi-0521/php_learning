<?php
/* ============================================================
   StudyMate AI — StudyPlanService v2
   学习计划 CRUD + 进度管理
   ============================================================ */

class StudyPlanService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** 获取用户的所有计划 */
    public function listByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT p.*, s.name AS subject
               FROM study_plans p
               LEFT JOIN subjects s ON p.subject_id = s.id
              WHERE p.user_id = ?
              ORDER BY p.id DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** 获取近期计划（仪表盘用） */
    public function recentByUser(int $userId, int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM study_plans WHERE user_id = ? ORDER BY target_date IS NULL, target_date ASC LIMIT ' . $limit
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** 创建计划 */
    public function create(int $userId, string $title, ?string $targetDate, ?int $subjectId, string $aiPlan = ''): int
    {
        $this->pdo->prepare(
            'INSERT INTO study_plans(user_id, subject_id, title, target_date, progress, status, ai_plan, created_at, updated_at) VALUES(?,?,?,?,0,"进行中",?,NOW(),NOW())'
        )->execute([$userId, $subjectId, $title, $targetDate, $aiPlan]);
        return (int)$this->pdo->lastInsertId();
    }

    /** 切换完成状态 */
    public function toggleStatus(int $id, int $userId): void
    {
        $this->pdo->prepare(
            "UPDATE study_plans SET status = IF(status='已完成','进行中','已完成'), progress = IF(status='已完成',50,100) WHERE id = ? AND user_id = ?"
        )->execute([$id, $userId]);
    }
}
