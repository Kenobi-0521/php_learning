<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$service = new WrongQuestionService($pdo);
$uid     = current_user()['id'];
$items   = $service->listByUser($uid);

$title = '错题本';
$current_page = 'wrong';
include __DIR__ . '/../includes/header.php';
?>

<div class="layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<section class="content">

<div class="page-head">
  <h1 class="page-title">错题本</h1>
  <a class="btn" href="<?= url('pages/wrong_question_edit.php') ?>">添加错题</a>
</div>

<div class="cards">
  <?php if ($items): ?>
    <?php foreach ($items as $w): ?>
      <article class="card">
        <span class="badge <?= ($w['status'] ?? '') === '已掌握' ? 'warm' : '' ?>"><?= e($w['subject'] ?? '未分类') ?> · <?= e($w['status']) ?></span>
        <h3><?= e($w['title']) ?></h3>
        <p><?= e(short_text($w['question'])) ?></p>
        <?php if ($w['analysis']): ?>
          <div class="ai-box">解析：<?= e(short_text($w['analysis'], 100)) ?></div>
        <?php endif; ?>
        <a class="btn ghost" href="<?= url('pages/wrong_question_edit.php?id=' . $w['id']) ?>">查看/编辑</a>
      </article>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="empty-state" style="grid-column: 1 / -1;">
      <div class="empty-icon">✅</div>
      <h3>错题本空空如也</h3>
      <p>把做错的题目记录下来，AI 会帮你分析</p>
      <a class="btn" href="<?= url('pages/wrong_question_edit.php') ?>">添加第一道错题</a>
    </div>
  <?php endif; ?>
</div>

</section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
