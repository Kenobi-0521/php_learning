<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$chatService = new ChatService($pdo);
$rows        = $chatService->listAllMessages();
$title       = 'AI 记录'; $current_page = 'admin_ai';
include __DIR__ . '/../includes/header.php';
?>
<div class="layout">
<?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
<section class="content">
<h1 class="page-title">AI 对话记录</h1>
<table>
  <tr><th>ID</th><th>用户</th><th>角色</th><th>内容</th><th>时间</th></tr>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= $r['id'] ?></td>
      <td><?= e($r['username']) ?></td>
      <td><?= e($r['role']) ?></td>
      <td><?= e(short_text($r['content'], 80)) ?></td>
      <td><?= e($r['created_at']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>
</section>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
