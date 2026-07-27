<?php
/* ============================================================
   StudyMate AI — api/wrong_save.php v2
   保存错题（AJAX）
   ============================================================ */

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
verify_csrf();

$service = new WrongQuestionService($pdo);
$uid     = current_user()['id'];
$id      = (int)($_POST['id'] ?? 0);

try {
    $itemId = $service->save($uid, $id, $_POST);
    json_response(['ok' => true, 'id' => $itemId]);
} catch (Exception $e) {
    json_response(['ok' => false, 'error' => '保存失败：' . $e->getMessage()], 500);
}
