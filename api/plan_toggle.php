<?php
/* ============================================================
   StudyMate AI — api/plan_toggle.php v2
   切换学习计划完成状态（AJAX）
   ============================================================ */

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
verify_csrf();

$service = new StudyPlanService($pdo);
$uid     = current_user()['id'];
$id      = (int)($_POST['id'] ?? 0);

if (!$id) {
    json_response(['ok' => false, 'error' => '参数不完整'], 400);
}

$service->toggleStatus($id, $uid);
json_response(['ok' => true]);
