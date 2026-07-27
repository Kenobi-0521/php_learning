<?php require_once __DIR__ . '/../includes/bootstrap.php'; require_login();
verify_csrf();
$uid = current_user()['id'];
$sourceType = trim($_POST['source_type'] ?? 'ai_message');
$sourceId   = (int)($_POST['source_id'] ?? 0);
$title      = trim($_POST['title'] ?? '收藏内容');
$content    = trim($_POST['content'] ?? '');

/* ── 如果是 AI 消息类型：从数据库提取内容 + 标题 ── */
if ($sourceType === 'ai_message' && $sourceId) {
    $stmt = $pdo->prepare(
        'SELECT m.content, c.title AS chat_title
           FROM ai_messages m
           JOIN ai_chats c ON m.chat_id = c.id
          WHERE m.id = ? AND c.user_id = ?'
    );
    $stmt->execute([$sourceId, $uid]);
    $row = $stmt->fetch();

    if (!$row) {
        json_response(['ok' => false, 'error' => '消息不存在'], 404);
    }

    $content = $row['content'];
    if ($title === '收藏内容' || $title === 'AI 回复收藏') {
        $title = $row['chat_title'] . ' · AI 回复';
    }
}

if ($content === '') {
    json_response(['ok' => false, 'error' => '没有可收藏的内容'], 400);
}

/* ── 检查是否已收藏（去重）── */
$check = $pdo->prepare(
    'SELECT id FROM knowledge_items
      WHERE user_id = ? AND source_type = ? AND source_id = ? AND title = ?'
);
$check->execute([$uid, $sourceType, $sourceId, $title]);

if ($check->fetch()) {
    // 已存在 → 删除（取消收藏）
    $pdo->prepare(
        'DELETE FROM knowledge_items
          WHERE user_id = ? AND source_type = ? AND source_id = ? AND title = ?'
    )->execute([$uid, $sourceType, $sourceId, $title]);

    json_response(['ok' => true, 'action' => 'removed']);
}

/* ── 新增收藏 ── */
save_knowledge($pdo, $uid, $sourceType, $sourceId, $title, $content);

json_response(['ok' => true, 'action' => 'added']);
