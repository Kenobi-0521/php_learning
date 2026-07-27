<?php
/* ============================================================
   StudyMate AI — api/wrong_delete.php v2
   删除错题（AJAX）
   ============================================================ */

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
verify_csrf();

$service = new WrongQuestionService($pdo);
$uid     = current_user()['id'];
$id      = (int)($_POST['id'] ?? 0);

if ($service->delete($id, $uid)) {
    json_response(['ok' => true]);
} else {
    json_response(['ok' => false, 'error' => '错题不存在或无权删除'], 404);
}
