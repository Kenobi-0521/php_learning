<!doctype html><html lang="zh-CN"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?= e(csrf_token()) ?>">
<title><?= e($title) ?> - StudyMate AI</title>
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>?v=<?= time() ?>">
<script>
(function(){
  var theme = localStorage.getItem('studymate-theme') || 'light';
  document.documentElement.setAttribute('data-theme', theme);
})();
</script>
</head>
<body>
<!-- 台灯光斑 -->
<div class="orb orb--warm"></div>
<div class="orb orb--soft-purple"></div>
<div class="orb orb--cyan"></div>
<div class="orb orb--bottom"></div>

<header class="topbar">
  <a class="brand" href="<?= url('index.php') ?>"><span class="brand-dot"></span>StudyMate AI</a>
  <nav>
    <?php if (current_user()): ?>
      <?php if (is_admin()): ?>
        <a href="<?= url('admin/index.php') ?>"     <?= ($current_page??'')==='admin'?'class="nav-active"':'' ?>>数据总览</a>
        <a href="<?= url('admin/users.php') ?>"      <?= ($current_page??'')==='admin_users'?'class="nav-active"':'' ?>>用户管理</a>
        <a href="<?= url('admin/announcements.php') ?>" <?= ($current_page??'')==='admin_ann'?'class="nav-active"':'' ?>>公告</a>
        <a href="<?= url('admin/settings.php') ?>"   <?= ($current_page??'')==='admin_settings'?'class="nav-active"':'' ?>>设置</a>
      <?php else: ?>
        <a href="<?= url('pages/dashboard.php') ?>"      <?= ($current_page??'')==='dashboard'?'class="nav-active"':'' ?>>控制台</a>
        <a href="<?= url('pages/ai_chat.php') ?>"         <?= ($current_page??'')==='ai_chat'?'class="nav-active"':'' ?>>AI 对话</a>
        <a href="<?= url('pages/notes.php') ?>"           <?= ($current_page??'')==='notes'?'class="nav-active"':'' ?>>笔记</a>
        <a href="<?= url('pages/wrong_questions.php') ?>" <?= ($current_page??'')==='wrong'?'class="nav-active"':'' ?>>错题</a>
        <a href="<?= url('pages/study_plans.php') ?>"     <?= ($current_page??'')==='plans'?'class="nav-active"':'' ?>>计划</a>
      <?php endif; ?>
      <a class="btn ghost" href="<?= url('pages/auth/logout.php') ?>">退出</a>
    <?php else: ?>
      <a href="<?= url('pages/auth/login.php') ?>">登录</a><a class="btn" href="<?= url('pages/auth/register.php') ?>">注册</a>
    <?php endif; ?>
    <!-- 主题切换 -->
    <button id="theme-toggle" class="tiny ghost" style="margin-left:var(--space-xs)" title="切换日间/夜间模式">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
    </button>
  </nav>
</header>

<main class="container">
<?php if ($msg = flash('success')): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('error')): ?><div class="alert error"><?= e($msg) ?></div><?php endif; ?>
<?php
$agentTipJson = flash('agent_tip');
if ($agentTipJson):
    $agentTip = json_decode($agentTipJson, true);
    if ($agentTip && !empty($agentTip['message'])):
?>
<div class="alert info sticky" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--space-sm);background:var(--info-soft);color:var(--info);border:1px solid rgba(0,168,150,0.20)">
  <span>&#9432; <?= e($agentTip['message']) ?></span>
  <?php if (!empty($agentTip['action_label'])): ?>
    <a class="btn tiny warm" href="<?= e($agentTip['action_url'] ?? '#') ?>"><?= e($agentTip['action_label']) ?></a>
  <?php endif; ?>
</div>
<?php endif; endif; ?>

<script>
(function(){
  var btn = document.getElementById('theme-toggle');
  if (btn) {
    btn.addEventListener('click', function() {
      var root = document.documentElement;
      var current = root.getAttribute('data-theme') || 'light';
      var next = current === 'light' ? 'dark' : 'light';
      root.setAttribute('data-theme', next);
      localStorage.setItem('studymate-theme', next);
    });
  }
})();
</script>
