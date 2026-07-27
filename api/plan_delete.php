<?php
/* ============================================================
   StudyMate AI — api/plan_delete.php
   删除学习计划（AJAX）
   ============================================================ */

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
verify_csrf();

$uid = current_user()['id'];
$id  = (int)($_POST['id'] ?? 0);

if (!$id) {
    json_response(['ok' => false, 'error' => '参数不完整'], 400);
}

$stmt = $pdo->prepare('DELETE FROM study_plans WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $uid]);

if ($stmt->rowCount() > 0) {
    json_response(['ok' => true]);
} else {
    json_response(['ok' => false, 'error' => '计划不存在或无权删除'], 404);
}
