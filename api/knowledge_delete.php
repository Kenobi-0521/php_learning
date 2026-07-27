<?php
/* ============================================================
   StudyMate AI — api/knowledge_delete.php v2
   删除知识库收藏（AJAX）
   ============================================================ */

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
verify_csrf();

$service = new KnowledgeService($pdo);
$uid     = current_user()['id'];
$id      = (int)($_POST['id'] ?? 0);

if ($service->delete($id, $uid)) {
    json_response(['ok' => true]);
} else {
    json_response(['ok' => false, 'error' => '收藏不存在或无权删除'], 404);
}
