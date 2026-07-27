<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$service  = new WrongQuestionService($pdo);
$subjects = get_subjects($pdo, current_user()['id']);
$uid      = current_user()['id'];
$id       = (int)($_GET['id'] ?? 0);
$item     = ['title' => '', 'question' => '', 'answer' => '', 'analysis' => '', 'subject_id' => '', 'status' => '待复习'];

if ($id) {
    $item = $service->getById($id, $uid);
    if (!$item) {
        flash('error', '错题不存在。');
        redirect('wrong_questions.php');
    }
}

if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';

    if ($action === 'delete' && $id) {
        $service->delete($id, $uid);
        flash('success', '错题已删除。');
        redirect('wrong_questions.php');
    }

    if ($action === 'explain') {
        $ai = new AIService();
        $analysis = $ai->explainWrongQuestion(
            $_POST['question'] ?? '',
            $_POST['answer'] ?? ''
        );
        if ($analysis) {
            $_POST['analysis'] = $analysis;
        } else {
            flash('error', 'AI 解析生成失败，请稍后重试。');
        }
    }

    $savedId = $service->save($uid, $id, $_POST);

    // v3: Agent 反馈——加入复习队列 + 薄弱知识点标记
    $reviewSvc = new ReviewService($pdo);
    $reviewSvc->enqueue($uid, 'wrong_question', $savedId);

    // 如果用户标记为"待复习"，降低相关知识点掌握度
    if (($_POST['status'] ?? '') === '待复习') {
        $profileSvc = new ProfileService($pdo);
        $ai = new AIService();
        $keywords = $ai->extractKeywords(trim($_POST['question'] ?? ''), 2);
        foreach ($keywords as $kw) {
            $profileSvc->upsertKnowledge($uid, $kw, $_POST['subject_id'] ?: null, -10);
        }
    }

    // 自动生成同类练习题
    $generatedQuiz = [];
    $wrongQuestion = $_POST['question'] ?? '';
    $wrongAnswer   = $_POST['answer'] ?? '';
    if ($wrongQuestion) {
        $ai = new AIService();
        $generatedQuiz = $ai->generateQuizFromNote(
            '同类题：' . ($_POST['title'] ?? ''),
            "参考以下原题生成 2 道同类练习题。原题：{$wrongQuestion} 原题答案：{$wrongAnswer}",
            2
        );
    }

    if (!empty($generatedQuiz) && is_array($generatedQuiz)) {
        // 存入 quiz_sets 供查看
        $quizSvc = new QuizService($pdo);
        $titleText = '基于错题「' . ($_POST['title'] ?? '') . '」生成';
        $setId = $quizSvc->saveSet($uid, $_POST['subject_id'] ?: '综合', $titleText);
        $ins = $pdo->prepare(
            'INSERT INTO quiz_questions(quiz_set_id, question, type, options_json, answer, explanation) VALUES(?,?,?,?,?,?)'
        );
        foreach ($generatedQuiz as $q) {
            if (!empty($q['question'])) {
                $ins->execute([
                    $setId,
                    $q['question'] ?? '',
                    $q['type'] ?? '简答题',
                    json_encode($q['options'] ?? [], JSON_UNESCAPED_UNICODE),
                    $q['answer'] ?? '',
                    $q['explanation'] ?? '',
                ]);
            }
        }
        $tip = '为你生成了 2 道同类练习题，快去练练手！';
        $actionLabel = '开始练习';
        $actionUrl = url('pages/quiz_generator.php?view=' . $setId);
    } else {
        $tip = '这道错题已加入复习队列。建议你再做 2 道同类题巩固。';
        $actionLabel = '生成同类练习题';
        $actionUrl = url('pages/quiz_generator.php');
    }

    flash('agent_tip', json_encode([
        'message'      => $tip,
        'action_label' => $actionLabel,
        'action_url'   => $actionUrl,
    ], JSON_UNESCAPED_UNICODE));

    flash('success', $action === 'explain' ? 'AI 解析已生成并保存。' : '错题已保存。');
}

$title = $id ? '编辑错题' : '添加错题';
$current_page = 'wrong';
include __DIR__ . '/../includes/header.php';
?>

<div class="layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<section class="content">
<h1 class="page-title"><?= e($title) ?></h1>

<form class="card form" method="post">
<?= csrf_field() ?>

<label>标题</label>
<input name="title" value="<?= e($item['title']) ?>" required>

<label>科目</label>
<div style="display:flex;gap:var(--space-xs);align-items:center">
  <select name="subject_id" id="subject-select" style="flex:1;margin:0">
    <option value="">未分类</option>
    <?php foreach ($subjects as $s): ?>
      <option value="<?= $s['id'] ?>" <?= ($item['subject_id'] ?? '') == $s['id'] ? 'selected' : '' ?><?= $s['user_id'] ? ' data-owned="1"' : '' ?>><?= e($s['name']) ?></option>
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

<label>题目</label>
<textarea name="question" rows="6" required><?= e($item['question']) ?></textarea>

<label>答案</label>
<textarea name="answer" rows="4"><?= e($item['answer']) ?></textarea>

<label>AI 解析</label>
<textarea name="analysis" rows="6"><?= e($item['analysis']) ?></textarea>

<label>状态</label>
<select name="status">
  <option <?= ($item['status'] ?? '') === '待复习' ? 'selected' : '' ?>>待复习</option>
  <option <?= ($item['status'] ?? '') === '已掌握' ? 'selected' : '' ?>>已掌握</option>
</select>

<div class="actions">
  <button class="btn" name="action" value="save">保存</button>
  <button class="btn ghost" name="action" value="explain">AI 解析</button>
  <?php if ($id): ?>
    <button class="btn danger" name="action" value="delete" data-confirm="确定删除这道错题？">删除</button>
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
  var csrfToken = csrfMeta ? csrfMeta.content : '';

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
