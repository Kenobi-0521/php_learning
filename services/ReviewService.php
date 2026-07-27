<?php
/* ============================================================
   StudyMate AI — ReviewService v3
   间隔复习系统（SM-2 简化版）
   ============================================================ */

class ReviewService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /* ── SM-2 间隔映射 ── */
    private function getInterval(int $reviewCount): int
    {
        $map = [1 => 1, 2 => 3, 3 => 7, 4 => 14, 5 => 30];
        return $map[$reviewCount] ?? 30;
    }

    /* ── 加入复习队列 ── */
    public function enqueue(int $userId, string $itemType, int $itemId): void
    {
        // 查重：如果已在队列中则跳过
        $check = $this->pdo->prepare(
            'SELECT id FROM review_queue WHERE user_id = ? AND item_type = ? AND item_id = ?'
        );
        $check->execute([$userId, $itemType, $itemId]);
        if ($check->fetch()) return;

        $nextDate = date('Y-m-d', strtotime('+1 day'));
        $this->pdo->prepare(
            'INSERT INTO review_queue(user_id, item_type, item_id, next_review_date, review_count, interval_days, mastery_score)
             VALUES(?, ?, ?, ?, 0, 1, 0)'
        )->execute([$userId, $itemType, $itemId, $nextDate]);
    }

    /* ── 获取今日复习列表 ── */
    public function getTodayReviews(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT rq.*,
                    CASE rq.item_type
                      WHEN "note" THEN n.title
                      WHEN "wrong_question" THEN wq.title
                    END AS item_title,
                    CASE rq.item_type
                      WHEN "note" THEN n.content
                      WHEN "wrong_question" THEN wq.question
                    END AS item_content,
                    CASE rq.item_type
                      WHEN "note" THEN s_n.name
                      WHEN "wrong_question" THEN s_w.name
                    END AS subject_name
               FROM review_queue rq
               LEFT JOIN notes n ON rq.item_type = "note" AND rq.item_id = n.id
               LEFT JOIN subjects s_n ON n.subject_id = s_n.id
               LEFT JOIN wrong_questions wq ON rq.item_type = "wrong_question" AND rq.item_id = wq.id
               LEFT JOIN subjects s_w ON wq.subject_id = s_w.id
              WHERE rq.user_id = ? AND rq.next_review_date <= CURDATE()
              ORDER BY rq.next_review_date ASC
              LIMIT 20'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** 获取过期复习数量 */
    public function getReviewCount(int $userId): int
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) AS cnt FROM review_queue WHERE user_id = ? AND next_review_date <= CURDATE()'
        );
        $stmt->execute([$userId]);
        return (int)$stmt->fetch()['cnt'];
    }

    /* ── 评分复习项 ── */
    public function rate(int $userId, int $queueId, int $score): array
    {
        // score: 1(=难), 2(=一般), 3(=容易)
        $stmt = $this->pdo->prepare('SELECT * FROM review_queue WHERE id = ? AND user_id = ?');
        $stmt->execute([$queueId, $userId]);
        $item = $stmt->fetch();
        if (!$item) {
            return ['ok' => false, 'error' => '复习项不存在'];
        }

        $newCount    = (int)$item['review_count'] + 1;
        $newInterval = $this->getInterval($newCount);
        $masteryDelta = 0;

        if ($score === 3) {
            // 容易 → 间隔升级，掌握度大幅提升
            $newInterval = $this->getInterval($newCount);
            $masteryDelta = 20;
        } elseif ($score === 2) {
            // 一般 → 间隔不变（沿用当前 interval），小幅提升
            $newInterval = (int)$item['interval_days'];
            $masteryDelta = 5;
        } else {
            // 难 → 回到第 1 天，掌握度下降
            $newInterval  = 1;
            $newCount     = 0;
            $masteryDelta = -10;
        }

        $nextDate      = date('Y-m-d', strtotime("+{$newInterval} days"));
        $newMastery    = max(0, min(100, (int)$item['mastery_score'] + $masteryDelta));

        $this->pdo->prepare(
            'UPDATE review_queue
                SET review_count = ?, interval_days = ?, mastery_score = ?,
                    next_review_date = ?
              WHERE id = ? AND user_id = ?'
        )->execute([$newCount, $newInterval, $newMastery, $nextDate, $queueId, $userId]);

        return [
            'ok'          => true,
            'next_review' => $nextDate,
            'interval'    => $newInterval,
            'mastery'     => $newMastery,
        ];
    }

    /** 跳过复习（推迟到明天） */
    public function skip(int $userId, int $queueId): void
    {
        $this->pdo->prepare(
            'UPDATE review_queue SET next_review_date = DATE_ADD(CURDATE(), INTERVAL 1 DAY)
              WHERE id = ? AND user_id = ?'
        )->execute([$queueId, $userId]);
    }
}
