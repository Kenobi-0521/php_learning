<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$annService = new AnnouncementService($pdo);

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';
    if ($action === 'delete') {
        $annService->delete((int)$_POST['id']);
    } else {
        $annService->create($_POST['title'], $_POST['content']);
    }
    redirect('admin/announcements.php');
}

$rows  = $annService->listAll();
$title = '公告管理'; $current_page = 'admin_ann';
include __DIR__ . '/../includes/header.php';
?>
<div class="layout">
<?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
<section class="content">
<h1 class="page-title">公告管理</h1>

<form class="card form" method="post">
  <?= csrf_field() ?>
  <input name="title" placeholder="公告标题" required>
  <textarea name="content" placeholder="公告内容" required></textarea>
  <button class="btn">发布公告</button>
</form>

<div class="cards">
  <?php foreach ($rows as $r): ?>
    <article class="card">
      <h3><?= e($r['title']) ?></h3>
      <p><?= e($r['content']) ?></p>
      <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button class="btn danger" name="action" value="delete">删除</button>
      </form>
    </article>
  <?php endforeach; ?>
</div>
</section>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
