<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$service  = new NoteService($pdo);
$uid      = current_user()['id'];
$q        = trim($_GET['q'] ?? '');
$notes    = $service->listByUser($uid, $q);

$title = '我的笔记';
$current_page = 'notes';
include __DIR__ . '/../includes/header.php';
?>

<div class="layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<section class="content">

<div class="page-head">
  <h1 class="page-title">我的笔记</h1>
  <a class="btn" href="<?= url('pages/note_edit.php') ?>">新建笔记</a>
</div>

<form class="search-input-group">
  <input name="q" value="<?= e($q) ?>" placeholder="搜索笔记标题或内容…">
  <button>搜索</button>
</form>

<div class="cards">
  <?php if ($notes): ?>
    <?php foreach ($notes as $n): ?>
      <article class="card">
        <span class="badge"><?= e($n['subject'] ?? '未分类') ?></span>
        <h3><?= e($n['title']) ?></h3>
        <p><?= e(short_text($n['content'])) ?></p>
        <?php if ($n['summary']): ?>
          <div class="ai-box">AI 总结：<?= e(short_text($n['summary'], 100)) ?></div>
        <?php endif; ?>
        <a class="btn ghost" href="<?= url('pages/note_edit.php?id=' . $n['id']) ?>">编辑</a>
      </article>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="empty-state" style="grid-column: 1 / -1;">
      <div class="empty-icon">📝</div>
      <h3>还没有任何笔记</h3>
      <p>记录你的学习心得，AI 可以帮你总结</p>
      <a class="btn" href="<?= url('pages/note_edit.php') ?>">写第一篇笔记</a>
    </div>
  <?php endif; ?>
</div>

</section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
