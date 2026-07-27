<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$uid         = current_user()['id'];
$planService = new StudyPlanService($pdo);
$aiService   = new AIService();
$subjects    = get_subjects($pdo, $uid);

// 删除计划
if (is_post() && ($_POST['action'] ?? '') === 'delete') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $pdo->prepare('DELETE FROM study_plans WHERE id = ? AND user_id = ?')->execute([$id, $uid]);
        flash('success', '计划已删除。');
    }
    redirect('study_plans.php');
}

// 切换完成状态 — 优先处理，避免被创建逻辑截胡
if (is_post() && ($_POST['action'] ?? '') === 'toggle') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id) {
        $planService->toggleStatus($id, $uid);
    }
    redirect('study_plans.php');
}

// 创建新计划
if (is_post()) {
    verify_csrf();
    $action     = $_POST['action'] ?? 'save';
    $title      = trim($_POST['title'] ?? '');
    $targetDate = $_POST['target_date'] ?: null;
    $subjectId  = $_POST['subject_id'] ?: null;
    $aiPlan     = '';

    if ($title === '') {
        flash('error', '请填写计划标题。');
        redirect('study_plans.php');
    }

    if ($action === 'ai') {
        $aiPlan = $aiService->generatePlan($title, $targetDate);
        if (!$aiPlan) {
            flash('error', 'AI 计划生成失败。');
        }
    }

    $planService->create($uid, $title, $targetDate, $subjectId ? (int)$subjectId : null, $aiPlan);
    flash('success', '学习计划已创建。');
    redirect('study_plans.php');
}

$plans = $planService->listByUser($uid);

$title = '学习计划';
$current_page = 'plans';
include __DIR__ . '/../includes/header.php';
?>

<div class="layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<section class="content">

<h1 class="page-title">学习计划</h1>

<form class="card" method="post" style="display:flex;flex-wrap:wrap;gap:var(--space-sm);align-items:end">
<?= csrf_field() ?>
<div style="flex:3;min-width:180px">
  <label style="font-size:0.82rem;color:var(--text-secondary);display:block;margin-bottom:2px">目标标题</label>
  <input name="title" placeholder="例如：两周学完 PHP PDO" required style="margin:0">
</div>
<div style="flex:1;min-width:120px">
  <label style="font-size:0.82rem;color:var(--text-secondary);display:block;margin-bottom:2px">科目</label>
  <div style="display:flex;gap:var(--space-xs);align-items:center">
    <select name="subject_id" id="subject-select" style="margin:0;flex:1">
      <option value="">未分类</option>
      <?php foreach ($subjects as $s): ?>
        <option value="<?= $s['id'] ?>"<?= $s['user_id'] ? ' data-owned="1"' : '' ?>><?= e($s['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="button" class="tiny ghost" id="btn-del-subject" style="white-space:nowrap;margin:0;display:none;color:var(--danger)">✕</button>
    <button type="button" class="tiny ghost" id="btn-add-subject" style="white-space:nowrap;margin:0">+</button>
  </div>
  <div id="add-subject-form" style="display:none;margin-top:var(--space-xs)">
    <div style="display:flex;gap:var(--space-xs);align-items:center">
      <input name="new_subject_name" id="new-subject-input" placeholder="新科目" style="margin:0;flex:1">
      <button type="button" class="tiny warm" id="btn-save-subject" style="margin:0">添加</button>
      <button type="button" class="tiny ghost" id="btn-cancel-subject" style="margin:0">取消</button>
    </div>
  </div>
</div>
<div style="flex:1;min-width:120px">
  <label style="font-size:0.82rem;color:var(--text-secondary);display:block;margin-bottom:2px">截止日期</label>
  <input type="date" name="target_date" style="margin:0">
</div>
<div style="display:flex;gap:var(--space-xs);align-items:end;flex-wrap:wrap">
  <button class="btn" name="action" value="save">创建</button>
  <button class="btn ghost" name="action" value="ai">AI 生成</button>
</div>
</form>

<div class="cards" style="margin-top:var(--space-lg)">
  <?php if ($plans): ?>
    <?php foreach ($plans as $p): ?>
      <?php $done = ($p['status'] ?? '') === '已完成'; ?>
      <article class="card" style="<?= $done ? 'opacity:0.6;filter:grayscale(0.5);order:99' : '' ?>">
        <span class="badge <?= $done ? 'warm' : '' ?>"><?= e($p['subject'] ?? '未分类') ?> · <?= e($p['status']) ?></span>
        <h3 style="<?= $done ? 'text-decoration:line-through;color:var(--text-muted)' : '' ?>"><?= e($p['title']) ?></h3>
        <?php if ($p['target_date']): ?>
          <p style="font-size:0.82rem;color:var(--text-muted)">截止 <?= e($p['target_date']) ?></p>
        <?php endif; ?>
        <div class="progress"><span class="progress-fill" style="width:<?= (int)$p['progress'] ?>%"></span></div>
        <?php if ($p['ai_plan']): ?>
          <p><?= nl2br(e(short_text($p['ai_plan'], 180))) ?></p>
        <?php endif; ?>
        <form method="post" style="margin-top:var(--space-sm)">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button class="btn ghost" name="action" value="toggle">切换完成状态</button>
        </form>
        <?php if (!$done): ?>
        <form method="post" style="margin-top:var(--space-xs)" onsubmit="return confirm('确定删除计划「<?= e($p['title']) ?>」？')">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button class="tiny danger" name="action" value="delete">删除</button>
        </form>
        <?php else: ?>
        <form method="post" style="margin-top:var(--space-xs)" onsubmit="return confirm('确定删除计划「<?= e($p['title']) ?>」？')">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button class="tiny danger" name="action" value="delete">删除</button>
        </form>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  <?php else: ?>
    <div class="empty-state" style="grid-column: 1 / -1;">
      <div class="empty-icon">📅</div>
      <h3>还没有学习计划</h3>
      <p>制定你的学习目标，AI 可以帮你生成详细阶段计划</p>
    </div>
  <?php endif; ?>
</div>

</section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
(function(){
  var select = document.getElementById('subject-select');
  var btnAdd = document.getElementById('btn-add-subject');
  var btnDel = document.getElementById('btn-del-subject');
  var formDiv = document.getElementById('add-subject-form');
  var input = document.getElementById('new-subject-input');
  var csrfMeta = document.querySelector('meta[name="csrf-token"]');
  var csrfToken = csrfMeta ? csrfMeta.content : '';

  // 切换删除按钮显示
  function updateDelBtn() {
    var opt = select.options[select.selectedIndex];
    if (btnDel) btnDel.style.display = opt && opt.dataset.owned ? '' : 'none';
  }
  select.addEventListener('change', updateDelBtn);
  updateDelBtn();

  // 删除科目
  if (btnDel) {
    btnDel.addEventListener('click', async function() {
      var opt = select.options[select.selectedIndex];
      if (!opt || !opt.dataset.owned) return;
      if (!confirm('确定删除科目「' + opt.text + '」？')) return;
      var fd = new FormData();
      fd.append('csrf_token', csrfToken);
      fd.append('id', opt.value);
      try {
        var resp = await fetch('/api/subject_delete.php', { method: 'POST', body: fd });
        var json = await resp.json();
        if (json.ok) {
          opt.remove();
          select.value = '';
          updateDelBtn();
        } else {
          alert(json.error || '删除失败');
        }
      } catch (err) {
        alert('请求失败：' + err.message);
      }
    });
  }

  if (!btnAdd) return;
  btnAdd.addEventListener('click', function() { formDiv.style.display = ''; btnAdd.style.display = 'none'; });
  document.getElementById('btn-cancel-subject').addEventListener('click', function() { formDiv.style.display = 'none'; btnAdd.style.display = ''; });
  document.getElementById('btn-save-subject').addEventListener('click', async function() {
    var name = input.value.trim();
    if (!name) { alert('请输入科目名称'); return; }
    var fd = new FormData();
    fd.append('csrf_token', csrfToken); fd.append('name', name);
    try {
      var resp = await fetch('/api/subject_save.php', { method: 'POST', body: fd });
      var json = await resp.json();
      if (json.ok) {
        var opt = document.createElement('option');
        opt.value = json.id; opt.text = json.name; opt.selected = true;
        opt.dataset.owned = '1';
        select.appendChild(opt);
        formDiv.style.display = 'none'; input.value = ''; btnAdd.style.display = '';
        updateDelBtn();
      } else { alert(json.error || '添加失败'); }
    } catch(err) { alert('请求失败：' + err.message); }
  });
})();
</script>
