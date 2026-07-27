<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$service  = new NoteService($pdo);
$subjects = get_subjects($pdo, current_user()['id']);
$uid      = current_user()['id'];
$id       = (int)($_GET['id'] ?? 0);
$note     = ['title' => '', 'content' => '', 'subject_id' => '', 'summary' => ''];

if ($id) {
    $note = $service->getById($id, $uid);
    if (!$note) {
        flash('error', '笔记不存在。');
        redirect('notes.php');
    }
}

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';

    if ($action === 'delete' && $id) {
        $service->delete($id, $uid);
        flash('success', '笔记已删除。');
        redirect('notes.php');
    }

    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($action === 'summary' && $content !== '') {
        $ai = new AIService();
        $summary = $ai->summarizeNote($content);
        if ($summary) {
            $note['summary'] = $summary;
            $_POST['summary'] = $summary;
        } else {
            flash('error', 'AI 总结生成失败，请稍后重试。');
        }
    }

    $data = [
        'title'      => $title,
        'content'    => $content,
        'subject_id' => $_POST['subject_id'] ?? null,
        'summary'    => $note['summary'] ?? ($_POST['summary'] ?? ''),
    ];

    $savedId = $service->save($uid, $id, $data);

    // v3: Agent 反馈——提取关键词 + 加入复习队列
    $ai       = new AIService();
    $keywords = $ai->extractKeywords($content);
    $profileSvc = new ProfileService($pdo);
    foreach ($keywords as $kw) {
        $profileSvc->upsertKnowledge($uid, $kw, $_POST['subject_id'] ?: null, 30);
    }

    $reviewSvc = new ReviewService($pdo);
    $reviewSvc->enqueue($uid, 'note', $savedId);

    $keywordStr = $keywords ? '提取关键词：' . implode('、', $keywords) : '';
    $tip = $keywordStr
         ? "{$keywordStr}。3 天后我会提醒你复习。要基于这篇笔记生成练习题吗？"
         : '笔记已保存。要基于这篇笔记生成练习题吗？';

    flash('agent_tip', json_encode([
        'message' => $tip,
        'action_label' => '生成练习题',
        'action_url' => url('pages/practice.php?note_id=' . $savedId),
    ], JSON_UNESCAPED_UNICODE));

    flash('success', $action === 'summary' ? 'AI 总结已生成并保存。' : '笔记已保存。');
    redirect('note_edit.php?id=' . $savedId);
}

$title = $id ? '编辑笔记' : '新建笔记';
$current_page = 'notes';
include __DIR__ . '/../includes/header.php';
?>

<div class="layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<section class="content">
<h1 class="page-title"><?= e($title) ?></h1>

<form class="card form" method="post">
<?= csrf_field() ?>

<label>标题</label>
<input name="title" value="<?= e($note['title']) ?>" required>

<label>科目</label>
<div style="display:flex;gap:var(--space-xs);align-items:center">
  <select name="subject_id" id="subject-select" style="flex:1;margin:0">
    <option value="">未分类</option>
    <?php foreach ($subjects as $s): ?>
      <option value="<?= $s['id'] ?>" <?= ($note['subject_id'] ?? '') == $s['id'] ? 'selected' : '' ?><?= $s['user_id'] ? ' data-owned="1"' : '' ?>><?= e($s['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <button type="button" class="tiny ghost" id="btn-del-subject" style="white-space:nowrap;display:none;color:var(--danger)">✕ 删除</button>
  <button type="button" class="tiny ghost" id="btn-add-subject" style="white-space:nowrap">+ 新增</button>
</div>
<div id="add-subject-form" style="display:none;margin-top:var(--space-sm)">
  <div style="display:flex;gap:var(--space-xs);align-items:center">
    <input name="new_subject_name" id="new-subject-input" placeholder="输入科目名称" style="margin:0;flex:1">
    <button type="button" class="tiny warm" id="btn-save-subject">添加</button>
    <button type="button" class="tiny ghost" id="btn-cancel-subject">取消</button>
  </div>
</div>

<label>内容</label>
<textarea name="content" rows="12" required><?= e($note['content']) ?></textarea>

<label>AI 总结</label>
<textarea name="summary" rows="5"><?= e($note['summary'] ?? '') ?></textarea>

<div class="actions">
  <button class="btn" name="action" value="save">保存</button>
  <button class="btn ghost" name="action" value="summary">AI 总结</button>
  <?php if ($id): ?>
    <button class="btn danger" name="action" value="delete" data-confirm="确定删除这条笔记？">删除</button>
  <?php endif; ?>
</div>
</form>

</section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
// 新增 & 删除科目交互
(function(){
  var select = document.getElementById('subject-select');
  var btnAdd = document.getElementById('btn-add-subject');
  var btnDel = document.getElementById('btn-del-subject');
  var formDiv = document.getElementById('add-subject-form');
  var input = document.getElementById('new-subject-input');
  var csrfMeta = document.querySelector('meta[name="csrf-token"]');

  // 切换删除按钮显示
  function updateDelBtn() {
    var opt = select.options[select.selectedIndex];
    btnDel.style.display = opt && opt.dataset.owned ? '' : 'none';
  }
  select.addEventListener('change', updateDelBtn);
  updateDelBtn();

  // 删除科目
  btnDel.addEventListener('click', async function() {
    var opt = select.options[select.selectedIndex];
    if (!opt || !opt.dataset.owned) return;
    if (!confirm('确定删除科目「' + opt.text + '」？')) return;
    var fd = new FormData();
    fd.append('csrf_token', csrfMeta ? csrfMeta.content : '');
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

  // 新增科目
  if (btnAdd) {
    btnAdd.addEventListener('click', function() {
      formDiv.style.display = '';
      this.style.display = 'none';
    });
    document.getElementById('btn-cancel-subject').addEventListener('click', function() {
      formDiv.style.display = 'none';
      btnAdd.style.display = '';
    });
    document.getElementById('btn-save-subject').addEventListener('click', async function() {
      var name = input.value.trim();
      if (!name) { alert('请输入科目名称'); return; }
      var fd = new FormData();
      fd.append('csrf_token', csrfMeta ? csrfMeta.content : '');
      fd.append('name', name);
      try {
        var resp = await fetch('/api/subject_save.php', { method: 'POST', body: fd });
        var json = await resp.json();
        if (json.ok) {
          var opt = document.createElement('option');
          opt.value = json.id;
          opt.text = json.name;
          opt.dataset.owned = '1';
          opt.selected = true;
          select.appendChild(opt);
          formDiv.style.display = 'none';
          input.value = '';
          btnAdd.style.display = '';
          updateDelBtn();
        } else {
          alert(json.error || '添加失败');
        }
      } catch (err) {
        alert('请求失败：' + err.message);
      }
    });
  }
})();
</script>
