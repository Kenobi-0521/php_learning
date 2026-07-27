<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$kbService = new KnowledgeService($pdo);
$uid       = current_user()['id'];

if (is_post()) {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($kbService->delete($id, $uid)) {
        flash('success', '收藏已删除。');
    }
    redirect('knowledge_base.php');
}

$items = $kbService->listByUser($uid);

$title = '收藏知识库';
$current_page = 'kb';
include __DIR__ . '/../includes/header.php';
?>

<div class="layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<section class="content">
<h1 class="page-title">收藏知识库</h1>

<div class="cards">
  <?php if ($items): ?>
    <?php foreach ($items as $k): ?>
      <article class="card">
        <span class="badge"><?= e($k['source_type']) ?></span>
        <h3><?= e($k['title']) ?></h3>
        <p><?= nl2br(e(short_text($k['content'], 220))) ?></p>
        <form method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= $k['id'] ?>">
          <button class="btn danger">删除</button>
        </form>
      </article>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="empty-state" style="grid-column: 1 / -1;">
      <div class="empty-icon">📚</div>
      <h3>知识库还是空的</h3>
      <p>在 AI 对话中收藏有价值的回复，它们会出现在这里</p>
    </div>
  <?php endif; ?>
</div>

</section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
