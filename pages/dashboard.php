<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$uid         = current_user()['id'];
$profileSvc  = new ProfileService($pdo);
$aiSvc       = new AIService();
$overview    = $profileSvc->getAgentOverview($uid);
$personality = $overview['profile']['personality'] ?? 'tutor';

// 缓存 AI 建议 1 小时
$tipCacheFile = sys_get_temp_dir() . "/studymate_tip_{$uid}.txt";
$dailyTip = '';
if (file_exists($tipCacheFile) && filemtime($tipCacheFile) > time() - 3600) {
    $dailyTip = file_get_contents($tipCacheFile);
} elseif (ai_is_configured()) {
    $dailyTip = $aiSvc->generateDailyTip($overview, $personality);
    if ($dailyTip) {
        file_put_contents($tipCacheFile, $dailyTip);
    }
}

$greeting = date('H') < 12 ? '上午好' : (date('H') < 18 ? '下午好' : '晚上好');
$username = current_user()['username'];

$title = '学习仪表盘';
$current_page = 'dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<section class="content">

<!-- ═══════════ Agent 今日概览卡片 ═══════ -->
<div class="card" style="border-left: 3px solid var(--accent); margin-bottom: var(--space-lg);">
  <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:var(--space-md)">
    <div>
      <h2 style="margin:0 0 var(--space-xs);font-weight:800">
        👋 <?= $greeting ?>，<?= e($username) ?>
      </h2>
      <p style="margin:0;font-size:0.92rem">
        🔥 连续学习 <strong><?= $overview['profile']['streak_days'] ?></strong> 天
        &nbsp;·&nbsp;
        ⏱ 累计 <strong><?= round($overview['profile']['total_study_minutes'] / 60, 1) ?></strong> 小时
        &nbsp;·&nbsp;
        📅 本周约 <strong><?= round($overview['week_minutes'] / 60, 1) ?></strong> 小时
      </p>
    </div>
    <?php if ($overview['review_count'] > 0): ?>
      <a class="btn warm" href="<?= url('pages/review.php') ?>">📝 <?= $overview['review_count'] ?> 项待复习</a>
    <?php endif; ?>
  </div>

  <!-- 预警区 -->
  <?php if ($overview['stale_wrong'] > 0 || !empty($overview['plans'])): ?>
    <div style="margin-top:var(--space-md);padding:var(--space-sm) var(--space-md);background:var(--bg-base);border-radius:var(--radius-md);display:flex;flex-wrap:wrap;gap:var(--space-sm)">
      <?php if ($overview['stale_wrong'] > 0): ?>
        <span style="color:var(--warm);font-size:0.88rem">⚠️ <?= $overview['stale_wrong'] ?> 道错题超过 7 天未复习</span>
      <?php endif; ?>
      <?php foreach (array_slice($overview['plans'], 0, 2) as $plan): ?>
        <span style="font-size:0.88rem;color:var(--text-secondary)">
          📅 <strong><?= e($plan['title']) ?></strong> 进度 <?= (int)$plan['progress'] ?>%
          <?php if ($plan['target_date']): ?>
            · 截止 <?= e($plan['target_date']) ?>
          <?php endif; ?>
        </span>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <!-- AI 建议 -->
  <?php if ($dailyTip): ?>
    <div class="ai-box" style="margin-top:var(--space-md)">
      💡 <strong><?= e($personality === 'tutor' ? '老师建议' : ($personality === 'coach' ? '教官提示' : '同桌说')) ?>：</strong><?= e($dailyTip) ?>
    </div>
  <?php endif; ?>
</div>

<!-- ═══════════ 统计面板 ═══════ -->
<div class="stats">
  <?php
    $counts = [];
    foreach (['notes' => 'notes', 'wrong_questions' => 'wrong_questions', 'study_plans' => 'study_plans', 'ai_chats' => 'ai_chats'] as $k => $t) {
        $s = $pdo->prepare("SELECT COUNT(*) c FROM $t WHERE user_id = ?");
        $s->execute([$uid]);
        $counts[$k] = $s->fetch()['c'] ?? 0;
    }
  ?>
  <div><span class="stat-number"><?= $counts['notes'] ?></span><span class="stat-label">笔记</span></div>
  <div><span class="stat-number"><?= $counts['wrong_questions'] ?></span><span class="stat-label">错题</span></div>
  <div><span class="stat-number"><?= $counts['study_plans'] ?></span><span class="stat-label">计划</span></div>
  <div><span class="stat-number"><?= $counts['ai_chats'] ?></span><span class="stat-label">AI 会话</span></div>
</div>

<!-- ═══════════ 双栏 ═══════ -->
<div class="grid two">
  <div class="card">
    <h3>近期计划</h3>
    <?php if (!empty($overview['plans'])): ?>
      <?php foreach ($overview['plans'] as $p): ?>
        <div class="list-row">
          <span><?= e($p['title']) ?></span>
          <small><?= e($p['status']) ?> · <?= e($p['target_date'] ?? '无截止') ?></small>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="muted">暂无计划。</p>
    <?php endif; ?>
    <a class="btn ghost" href="<?= url('pages/study_plans.php') ?>">管理计划</a>
  </div>

  <div class="card">
    <h3>快捷操作</h3>
    <div style="display:flex;flex-direction:column;gap:var(--space-sm)">
      <a class="btn ghost full" href="<?= url('pages/review.php') ?>">📝 今日复习（<?= (int)$overview['review_count'] ?> 项）</a>
      <a class="btn ghost full" href="<?= url('pages/ai_chat.php') ?>">💬 问 AI 助教</a>
      <a class="btn ghost full" href="<?= url('pages/notes.php') ?>">📄 写笔记</a>
      <a class="btn ghost full" href="<?= url('pages/wrong_questions.php') ?>">❌ 看错题本</a>
    </div>
  </div>
</div>

<!-- 系统公告 -->
<?php
$annService = new AnnouncementService($pdo);
$announcements = $annService->listPublished();
if ($announcements):
?>
<div class="card" style="margin-top:var(--space-md)">
  <h4 style="margin:0 0 var(--space-sm);color:var(--text-muted);font-size:0.92rem">&#128240; 系统公告</h4>
  <?php foreach ($announcements as $a): ?>
    <div class="list-row" style="padding:var(--space-xs) 0">
      <span><?= e($a['title']) ?></span>
      <small><?= e(short_text($a['content'], 60)) ?></small>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

</section>
</div>

<script>
// 心跳：每 30 秒发一次
const csrfMeta = document.querySelector('meta[name="csrf-token"]');
const csrfToken = csrfMeta ? csrfMeta.content : '';
setInterval(() => {
  fetch('/api/heartbeat.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'csrf_token=' + encodeURIComponent(csrfToken)
  }).catch(() => {});
}, 30000);
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
