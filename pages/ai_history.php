<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$chatService = new ChatService($pdo);
$uid         = current_user()['id'];
$chats       = $chatService->listByUser($uid);

$title = 'AI 历史记录';
$current_page = 'ai_chat';
include __DIR__ . '/../includes/header.php';
?>

<div class="layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<section class="content">

<h1 class="page-title">AI 历史记录</h1>

<div class="cards">
  <?php if ($chats): ?>
    <?php foreach ($chats as $c): ?>
      <article class="card">
        <h3><?= e($c['title']) ?></h3>
        <p><?= (int)($c['message_count'] ?? 0) ?> 条消息 · <?= e($c['updated_at']) ?></p>
        <a class="btn ghost" href="<?= url('pages/ai_chat.php?chat_id=' . $c['id']) ?>">继续对话</a>
      </article>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="empty-state" style="grid-column: 1 / -1;">
      <div class="empty-icon">💬</div>
      <h3>还没有 AI 对话记录</h3>
      <p>开始和 AI 助教对话，帮你解答学习问题</p>
      <a class="btn" href="<?= url('pages/ai_chat.php?new=1') ?>">开始对话</a>
    </div>
  <?php endif; ?>
</div>

</section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
