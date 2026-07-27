<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$wrongService = new WrongQuestionService($pdo);

if (is_post()) {
    verify_csrf();
    $id = (int)$_POST['id'];
    $wrongService->deleteById($id);
    redirect('admin/wrong_questions.php');
}

$rows  = $wrongService->listAll();
$title = '错题管理'; $current_page = 'admin_wrong';
include __DIR__ . '/../includes/header.php';
?>
<div class="layout">
<?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
<section class="content">
<h1 class="page-title">错题管理</h1>
<table>
  <tr><th>ID</th><th>用户</th><th>标题</th><th>创建时间</th><th>操作</th></tr>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= $r['id'] ?></td>
      <td><?= e($r['username']) ?></td>
      <td><?= e($r['title']) ?></td>
      <td><?= e($r['created_at']) ?></td>
      <td>
        <form method="post" onsubmit="return confirm('确定删除？')">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="tiny danger">删除</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</section>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
