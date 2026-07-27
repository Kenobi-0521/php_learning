<?php
/* ============================================================
   StudyMate AI — api/subject_delete.php
   用户删除自定义科目（仅限自己创建的科目）
   ============================================================ */

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
verify_csrf();

$uid = (int)current_user()['id'];
$id  = (int)($_POST['id'] ?? 0);

if (!$id) {
    json_response(['ok' => false, 'error' => '参数错误'], 400);
}

// 只允许删除自己创建的科目（user_id 不为 null）
$check = $pdo->prepare('SELECT id, name FROM subjects WHERE id = ? AND user_id = ?');
$check->execute([$id, $uid]);
$subject = $check->fetch();

if (!$subject) {
    json_response(['ok' => false, 'error' => '科目不存在或无权删除'], 404);
}

$pdo->prepare('DELETE FROM subjects WHERE id = ? AND user_id = ?')->execute([$id, $uid]);

json_response(['ok' => true, 'id' => $id, 'name' => $subject['name']]);
