<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$userService = new UserService($pdo);
$profileSvc  = new ProfileService($pdo);
$uid         = current_user()['id'];
$profile     = $profileSvc->getProfile($uid);

if (is_post()) {
    verify_csrf();

    // 更新个人资料
    $bio      = trim($_POST['bio'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $userService->updateProfile($uid, $username, $bio);

    // 更新 Agent 人格
    $personality = $_POST['personality'] ?? 'tutor';
    if (in_array($personality, ['tutor', 'study_buddy', 'coach'])) {
        $profileSvc->setPersonality($uid, $personality);
        $profile['personality'] = $personality;
    }

    flash('success', '资料已更新。');
    redirect('profile.php');
}

$user  = $userService->getById($uid);
$title = '个人资料';
include __DIR__ . '/../includes/header.php';
?>

<div class="layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<section class="content">

<h1 class="page-title">个人资料</h1>

<!-- 基本信息 -->
<form class="card form" method="post">
<?= csrf_field() ?>
<label>用户名</label>
<input name="username" value="<?= e($user['username']) ?>">

<label>邮箱</label>
<input value="<?= e($user['email']) ?>" disabled>

<label>简介</label>
<textarea name="bio"><?= e($user['bio']) ?></textarea>

<button class="btn">保存基本信息</button>
</form>

<!-- Agent 人格设置 -->
<div class="card" style="margin-top:var(--space-md)">
  <h3>🤖 AI 助教人格</h3>
  <p class="muted">选择你喜欢的 AI 助教风格</p>

  <form method="post" style="display:flex;flex-direction:column;gap:var(--space-sm)">
    <?= csrf_field() ?>

    <?php $options = [
        'tutor'       => ['👨‍🏫', '家教老师', '专业、温和、循循善诱。一步步引导你理解知识点。'],
        'study_buddy' => ['🧑‍🎓', '学霸同桌', '平辈、轻松、偶尔调侃。像同桌一样陪你学习。'],
        'coach'       => ['🎯', '训练教官', '严格、高效、数据导向。直接告诉你该做什么。'],
    ]; ?>

    <?php foreach ($options as $key => [$emoji, $label, $desc]): ?>
      <label style="display:flex;align-items:center;gap:var(--space-sm);padding:var(--space-sm) var(--space-md);background:var(--bg-base);border:1px solid <?= ($profile['personality']??'tutor')===$key ? 'var(--accent)' : 'var(--border-subtle)' ?>;border-radius:var(--radius-md);cursor:pointer;transition:border-color var(--duration-fast) var(--ease-out)">
        <input type="radio" name="personality" value="<?= $key ?>" <?= ($profile['personality']??'tutor')===$key?'checked':'' ?> style="width:auto;margin:0">
        <span style="font-size:1.3rem"><?= $emoji ?></span>
        <div>
          <strong><?= $label ?></strong>
          <p style="font-size:0.78rem;color:var(--text-muted);margin:0"><?= $desc ?></p>
        </div>
      </label>
    <?php endforeach; ?>

    <button class="btn">保存人格设置</button>
  </form>
</div>

<!-- 学习数据 -->
<div class="card" style="margin-top:var(--space-md)">
  <h3>📊 学习数据</h3>
  <div class="stats">
    <div>
      <span class="stat-number"><?= round($profile['total_study_minutes'] / 60, 1) ?></span>
      <span class="stat-label">累计学习（小时）</span>
    </div>
    <div>
      <span class="stat-number"><?= $profile['streak_days'] ?></span>
      <span class="stat-label">连续学习（天）</span>
    </div>
  </div>
</div>

</section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
