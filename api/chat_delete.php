<?php
/* ============================================================
   StudyMate AI — api/chat_delete.php
   删除 AI 对话会话（AJAX）
   ============================================================ */

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
verify_csrf();

$uid  = current_user()['id'];
$chatId = (int)($_POST['chat_id'] ?? 0);

if (!$chatId) {
    json_response(['ok' => false, 'error' => '参数不完整'], 400);
}

// 校验所有权
$check = $pdo->prepare('SELECT id FROM ai_chats WHERE id = ? AND user_id = ?');
$check->execute([$chatId, $uid]);
if (!$check->fetch()) {
    json_response(['ok' => false, 'error' => '会话不存在或无权删除'], 404);
}

$pdo->prepare('DELETE FROM ai_chats WHERE id = ? AND user_id = ?')->execute([$chatId, $uid]);
json_response(['ok' => true]);
