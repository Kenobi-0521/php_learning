<?php
/* ============================================================
   StudyMate AI — api/quiz_rename.php
   重命名题目生成记录（AJAX）
   ============================================================ */

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
verify_csrf();

$uid   = current_user()['id'];
$setId = (int)($_POST['set_id'] ?? 0);
$title = trim($_POST['title'] ?? '');

if (!$setId || $title === '') {
    json_response(['ok' => false, 'error' => '参数不完整'], 400);
}

$stmt = $pdo->prepare('UPDATE quiz_sets SET title = ? WHERE id = ? AND user_id = ?');
$stmt->execute([$title, $setId, $uid]);

if ($stmt->rowCount() > 0) {
    json_response(['ok' => true]);
} else {
    json_response(['ok' => false, 'error' => '记录不存在或无权修改'], 404);
}
