<?php
/* ============================================================
   StudyMate AI — api/review_rate.php v3
   复习评分接口
   ============================================================ */

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
verify_csrf();

$service = new ReviewService($pdo);
$uid     = current_user()['id'];
$queueId = (int)($_POST['queue_id'] ?? 0);
$score   = (int)($_POST['score'] ?? 0);

if (!$queueId || $score < 1 || $score > 3) {
    json_response(['ok' => false, 'error' => '参数不完整']);
}

$result = $service->rate($uid, $queueId, $score);
json_response($result);
