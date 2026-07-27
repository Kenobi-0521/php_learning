<?php
/* ============================================================
   StudyMate AI — ProfileService v3
   用户画像 + 学习时长追踪 + 知识点掌握度
   ============================================================ */

class ProfileService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /* ── 获取/初始化用户画像 ── */
    public function getProfile(int $userId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM user_profile WHERE user_id = ?');
        $stmt->execute([$userId]);
        $profile = $stmt->fetch();

        if (!$profile) {
            $this->pdo->prepare(
                'INSERT INTO user_profile(user_id, total_study_minutes, streak_days) VALUES(?, 0, 0)'
            )->execute([$userId]);

            return [
                'user_id'             => $userId,
                'total_study_minutes' => 0,
                'streak_days'         => 0,
                'last_study_date'     => null,
                'personality'         => 'tutor',
            ];
        }

        return $profile;
    }

    /* ── 心跳：记录学习时长 ── */
    public function heartbeat(int $userId): array
    {
        $profile = $this->getProfile($userId);
        $today    = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        // 持续天数计算
        $lastDate = $profile['last_study_date'];
        $streak   = (int)$profile['streak_days'];

        if ($lastDate === $today) {
            // 同一天不增加 streak
        } elseif ($lastDate === $yesterday) {
            $streak += 1;
        } else {
            $streak = 1; // 中断，重新开始
        }

        $this->pdo->prepare(
            'UPDATE user_profile
                SET total_study_minutes = total_study_minutes + 1,
                    streak_days = ?,
                    last_study_date = ?
              WHERE user_id = ?'
        )->execute([$streak, $today, $userId]);

        return [
            'streak_days'         => $streak,
            'total_study_minutes' => (int)$profile['total_study_minutes'] + 1,
        ];
    }

    /* ── 更新人格设置 ── */
    public function setPersonality(int $userId, string $personality): void
    {
        $this->pdo->prepare(
            'UPDATE user_profile SET personality = ? WHERE user_id = ?'
        )->execute([$personality, $userId]);
    }

    /* ── 获取 Agent 系统提示词 ── */
    public function getAgentPrompt(int $userId): string
    {
        $profile  = $this->getProfile($userId);
        $base     = ai_system_prompt();
        $greeting = date('H') < 12 ? '上午好' : (date('H') < 18 ? '下午好' : '晚上好');

        $personaMap = [
            'tutor'       => '你是一位专业耐心的家教老师。解释清楚、循序渐进，多用"我们先来看..."这样的引导。',
            'study_buddy' => '你是一位学霸同桌，平辈语气、偶尔轻松调侃，但要给出靠谱的学习建议。',
            'coach'       => '你是一位严格的训练教官。直接、高效、数据导向，用数字说话，推动用户完成目标。',
        ];

        $persona = $personaMap[$profile['personality'] ?? 'tutor'] ?? $personaMap['tutor'];

        $stats = "用户画像：累计学习 {$profile['total_study_minutes']} 分钟，连续学习 {$profile['streak_days']} 天。";
        $time  = "现在是{$greeting}时间。";

        return "$base\n\n$persona\n\n$stats\n$time";
    }

    /* ══════════════════════════════════════════════════════
       知识点掌握度
       ══════════════════════════════════════════════════════ */

    /** 获取用户的知识点列表 */
    public function getKnowledgeList(int $userId, ?int $subjectId = null): array
    {
        $sql = 'SELECT km.*, s.name AS subject_name
                  FROM knowledge_mastery km
                  LEFT JOIN subjects s ON km.subject_id = s.id
                 WHERE km.user_id = ?';
        $params = [$userId];

        if ($subjectId !== null) {
            $sql .= ' AND km.subject_id = ?';
            $params[] = $subjectId;
        }

        $sql .= ' ORDER BY km.mastery_level ASC, km.last_reviewed ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** 批量更新/插入知识点掌握度 */
    public function upsertKnowledge(int $userId, string $keyword, ?int $subjectId, int $masteryDelta): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO knowledge_mastery(user_id, keyword, subject_id, mastery_level, last_reviewed, review_count)
             VALUES(?, ?, ?, GREATEST(0, LEAST(100, ?)), CURDATE(), 1)
             ON DUPLICATE KEY UPDATE
               mastery_level = GREATEST(0, LEAST(100, mastery_level + ?)),
               last_reviewed = CURDATE(),
               review_count = review_count + 1'
        );
        $stmt->execute([$userId, $keyword, $subjectId, $masteryDelta, $masteryDelta]);
    }

    /** 获取薄弱科目 ID 列表 */
    public function getWeakSubjects(int $userId): array
    {
        $rows = $this->pdo->prepare(
            'SELECT subject_id, AVG(mastery_level) AS avg_level
               FROM knowledge_mastery
              WHERE user_id = ? AND subject_id IS NOT NULL
              GROUP BY subject_id
              HAVING avg_level < 50
              ORDER BY avg_level ASC'
        );
        $rows->execute([$userId]);
        return array_column($rows->fetchAll(), 'subject_id');
    }

    /** Agent 概览数据（仪表盘用） */
    public function getAgentOverview(int $userId): array
    {
        $profile = $this->getProfile($userId);

        // 过期错题（超过 7 天未更新）
        $staleStmt = $this->pdo->prepare(
            "SELECT COUNT(*) AS cnt FROM wrong_questions
              WHERE user_id = ? AND status = '待复习' AND updated_at < DATE_SUB(NOW(), INTERVAL 7 DAY)"
        );
        $staleStmt->execute([$userId]);
        $staleWrong = (int)$staleStmt->fetch()['cnt'];

        // 未完成计划
        $planStmt = $this->pdo->prepare(
            'SELECT * FROM study_plans WHERE user_id = ? AND progress < 100 ORDER BY target_date IS NULL, target_date ASC LIMIT 3'
        );
        $planStmt->execute([$userId]);
        $plans = $planStmt->fetchAll();

        // 今日待复习
        $reviewStmt = $this->pdo->prepare(
            'SELECT COUNT(*) AS cnt FROM review_queue WHERE user_id = ? AND next_review_date <= CURDATE()'
        );
        $reviewStmt->execute([$userId]);
        $reviewCount = (int)$reviewStmt->fetch()['cnt'];

        // 薄弱科目
        $weakSubjectIds = $this->getWeakSubjects($userId);

        // 本周学习分钟（简化：total 的 1/4 估算）
        $weekMinutes = max(0, (int)($profile['total_study_minutes'] / max(1, $profile['streak_days'] > 0 ? ($profile['streak_days'] + 3) : 4) * 7));

        return [
            'profile'          => $profile,
            'stale_wrong'      => $staleWrong,
            'plans'            => $plans,
            'review_count'     => $reviewCount,
            'weak_subject_ids' => $weakSubjectIds,
            'week_minutes'     => $weekMinutes,
        ];
    }
}
