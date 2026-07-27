<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$userService = new UserService($pdo);
$stats = $userService->getStats();

// 近7天注册统计
$weekUsers = $pdo->query(
    "SELECT DATE(created_at) AS d, COUNT(*) AS c FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) GROUP BY DATE(created_at) ORDER BY d ASC"
)->fetchAll();

// 所有用户数
$totalUsers = $pdo->query("SELECT COUNT(*) AS c FROM users")->fetch()['c'];

$title = '后台数据总览';
$current_page = 'admin';
include __DIR__ . '/../includes/header.php';
?>
<div class="layout">
<?php include __DIR__ . '/../includes/admin_sidebar.php'; ?>
<section class="content">
<h1 class="page-title">数据总览</h1>
<p class="muted" style="margin-bottom:var(--space-md)">所有用户数据概览。系统注册用户 <?= $totalUsers ?> 人。</p>

<div class="stats">
  <?php foreach ($stats as $k => $v): ?>
    <div>
      <span class="stat-number"><?= $v ?></span>
      <span class="stat-label"><?= e($k) ?></span>
    </div>
  <?php endforeach; ?>
</div>

<!-- 近7天注册趋势 -->
<div class="card">
  <h3>近 7 天注册趋势</h3>
  <div style="display:flex;align-items:end;gap:var(--space-sm);height:120px;padding:var(--space-sm) 0">
    <?php
    $maxCount = max(array_column($weekUsers, 'c') ?: [1]);
    $dayNames = ['周日','周一','周二','周三','周四','周五','周六'];
    foreach ($weekUsers as $row):
        $h = round(((int)$row['c'] / $maxCount) * 100);
        $dayOfWeek = date('w', strtotime($row['d']));
    ?>
      <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px">
        <span style="font-size:0.72rem;color:var(--text-muted)"><?= $h > 0 ? $row['c'] : '' ?></span>
        <div style="width:100%;max-width:40px;height:<?= $h ?>%;background:var(--accent);border-radius:var(--radius-sm) var(--radius-sm) 0 0;min-height:4px;transition:height 0.5s var(--ease-out)"></div>
        <span style="font-size:0.65rem;color:var(--text-muted)"><?= $dayNames[$dayOfWeek] ?></span>
      </div>
    <?php endforeach; ?>
    <?php if (empty($weekUsers)): ?>
      <p class="muted">本周暂无新用户注册。</p>
    <?php endif; ?>
  </div>
</div>

</section>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
