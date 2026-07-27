<?php
/* ============================================================
   StudyMate AI — api/review_skip.php v3
   跳过复习（推迟到明天）
   ============================================================ */

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
verify_csrf();

$service = new ReviewService($pdo);
$uid     = current_user()['id'];
$queueId = (int)($_POST['queue_id'] ?? 0);

if (!$queueId) {
    json_response(['ok' => false, 'error' => '参数不完整']);
}

$service->skip($uid, $queueId);
json_response(['ok' => true]);
