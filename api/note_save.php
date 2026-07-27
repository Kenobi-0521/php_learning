<?php
/* ============================================================
   StudyMate AI — api/note_save.php v2
   保存笔记（AJAX）
   ============================================================ */

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
verify_csrf();

$service = new NoteService($pdo);
$uid     = current_user()['id'];
$id      = (int)($_POST['id'] ?? 0);

try {
    $noteId = $service->save($uid, $id, $_POST);
    json_response(['ok' => true, 'id' => $noteId]);
} catch (Exception $e) {
    json_response(['ok' => false, 'error' => '保存失败：' . $e->getMessage()], 500);
}
