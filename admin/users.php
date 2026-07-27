<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$userService = new UserService($pdo);

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? 'toggle';
    $id     = (int)$_POST['id'];

    if ($action === 'delete') {
        if ($id !== current_user()['id']) {
            $userService->deleteUser($id, current_user()['id']);
        }
    } else {
        $status = (int)$_POST['status'];
        $userService->toggleStatus($id, current_user()['id']);
    }
    redirect('admin/users.php');
}

$users = $userService->listAll();
$title = '用户管理'; $current_page = 'admin_users';
include __DIR__ . '/../includes/header.php';
?>
<div class="layout">
<?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
<section class="content">
<h1 class="page-title">用户管理</h1>
<table>
  <tr><th>ID</th><th>用户名</th><th>邮箱</th><th>角色</th><th>状态</th><th>操作</th></tr>
  <?php foreach ($users as $u): ?>
    <tr>
      <td><?= $u['id'] ?></td>
      <td><?= e($u['username']) ?></td>
      <td><?= e($u['email']) ?></td>
      <td><?= e($u['role']) ?></td>
      <td><?= $u['status'] ? '正常' : '禁用' ?></td>
      <td>
        <div style="display:flex;gap:6px">
          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $u['id'] ?>">
            <input type="hidden" name="status" value="<?= $u['status'] ? 0 : 1 ?>">
            <button class="tiny" name="action" value="toggle"><?= $u['status'] ? '禁用' : '启用' ?></button>
          </form>
          <?php if ($u['id'] !== current_user()['id']): ?>
            <form method="post" onsubmit="return confirm('确定删除用户 <?= e($u['username']) ?>？关联数据也将一并删除。')">
              <?= csrf_field() ?>
              <input type="hidden" name="id" value="<?= $u['id'] ?>">
              <button class="tiny danger" name="action" value="delete">删除</button>
            </form>
          <?php endif; ?>
        </div>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</section>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
