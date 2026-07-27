<?php
/* ============================================================
   StudyMate AI — api/subject_save.php
   用户创建自定义科目
   ============================================================ */

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
verify_csrf();

$uid  = current_user()['id'];
$name = trim($_POST['name'] ?? '');

if ($name === '') {
    json_response(['ok' => false, 'error' => '科目名称不能为空'], 400);
}

// 检查是否已存在同名科目（公共或用户自有）
$check = $pdo->prepare('SELECT id FROM subjects WHERE name = ? AND (user_id IS NULL OR user_id = ?)');
$check->execute([$name, $uid]);
if ($check->fetch()) {
    json_response(['ok' => false, 'error' => '该科目已存在'], 409);
}

$stmt = $pdo->prepare('INSERT INTO subjects(user_id, name, color) VALUES(?, ?, ?)');
$stmt->execute([$uid, $name, '#8B7CF6']);
$newId = (int)$pdo->lastInsertId();

json_response(['ok' => true, 'id' => $newId, 'name' => $name]);
