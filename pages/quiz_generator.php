<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$uid       = current_user()['id'];
$aiService = new AIService();
$quizSvc   = new QuizService($pdo);
$subjects  = get_subjects($pdo, $uid);
$generated = null;

// 删除记录
if (is_post() && isset($_POST['action']) && $_POST['action'] === 'delete_quiz') {
    verify_csrf();
    $setId = (int)($_POST['set_id'] ?? 0);
    if ($setId) {
        $pdo->prepare('DELETE FROM quiz_questions WHERE quiz_set_id = ?')->execute([$setId]);
        $pdo->prepare('DELETE FROM quiz_sets WHERE id = ? AND user_id = ?')->execute([$setId, $uid]);
    }
    flash('success', '记录已删除。');
    redirect('quiz_generator.php');
}

// 加入错题本
if (is_post() && isset($_POST['action']) && $_POST['action'] === 'add_wrong') {
    verify_csrf();
    $wrongSvc = new WrongQuestionService($pdo);
    $wrongSvc->save($uid, 0, [
        'title'      => trim($_POST['title'] ?? ''),
        'question'   => trim($_POST['question'] ?? ''),
        'answer'     => trim($_POST['answer'] ?? ''),
        'analysis'   => trim($_POST['analysis'] ?? ''),
        'subject_id' => $_POST['subject_id'] ?: null,
        'status'     => '待复习',
    ]);
    flash('success', '已加入错题本！');
    redirect('quiz_generator.php?view=' . (int)($_POST['set_id'] ?? 0));
}

// 查看历史记录
$viewSetId = (int)($_GET['view'] ?? 0);
$viewQuestions = [];
$viewSet = null;
if ($viewSetId) {
    $checkSet = $pdo->prepare('SELECT * FROM quiz_sets WHERE id = ? AND user_id = ?');
    $checkSet->execute([$viewSetId, $uid]);
    $viewSet = $checkSet->fetch();
    if ($viewSet) {
        $stmt = $pdo->prepare('SELECT * FROM quiz_questions WHERE quiz_set_id = ? ORDER BY id ASC');
        $stmt->execute([$viewSetId]);
        $viewQuestions = $stmt->fetchAll();
    } else {
        $viewSetId = 0;
    }
}

// 生成新题目（结构化 JSON 格式）
if (is_post() && ($_POST['action'] ?? '') === 'generate') {
    verify_csrf();
    $subject    = trim($_POST['subject'] ?? '综合');
    $difficulty = $_POST['difficulty'] ?? '中等';
    $count      = (int)($_POST['count'] ?? 5);

    $prompt = "请生成 {$count} 道{$difficulty}难度的{$subject}练习题，包含选择题和简答题。输出严格 JSON 格式：";
    $prompt .= '[{"question":"题目","type":"选择题","options":["A","B","C","D"],"answer":"正确答案","explanation":"解析"}]';

    $generated = $aiService->generateQuizFromNote($subject, $prompt, $count);

    if (!empty($generated) && is_array($generated)) {
        $setId = $quizSvc->saveSet($uid, $subject, $count . '道' . $difficulty . '的' . $subject . '题');
        $ins = $pdo->prepare(
            'INSERT INTO quiz_questions(quiz_set_id, question, type, options_json, answer, explanation) VALUES(?,?,?,?,?,?)'
        );
        foreach ($generated as $q) {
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
        redirect('quiz_generator.php?view=' . $setId);
    } else {
        flash('error', 'AI 生成失败，请稍后重试。');
    }
}

$sets = $quizSvc->recentByUser($uid);

$title = 'AI 题目生成';
$current_page = 'quiz';
include __DIR__ . '/../includes/header.php';
?>

<div class="layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<section class="content">
<h1 class="page-title">AI 题目生成</h1>

<form class="card form inline" method="post">
<?= csrf_field() ?>
<input name="subject" placeholder="科目/知识点，例如 PHP 表单处理" required>
<select name="difficulty">
  <option>简单</option>
  <option selected>中等</option>
  <option>困难</option>
</select>
<select name="count">
  <option>3</option>
  <option selected>5</option>
  <option>8</option>
</select>
<button class="btn" name="action" value="generate">生成题目</button>
</form>

<?php if ($viewSetId && $viewSet && $viewQuestions): ?>
  <div class="card" style="margin-top:var(--space-md)">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:var(--space-sm)">
      <h3 style="margin:0">
        <span id="set-title-display"><?= e($viewSet['title']) ?></span>
        <button type="button" class="tiny ghost" id="btn-rename" style="margin-left:var(--space-xs)" title="重命名">&#9998;</button>
      </h3>
      <small><?= e($viewSet['created_at']) ?></small>
    </div>
    <div id="rename-form" style="display:none;margin:var(--space-sm) 0">
      <div style="display:flex;gap:var(--space-sm);align-items:center">
        <input id="rename-input" value="<?= e($viewSet['title']) ?>" style="margin:0;flex:1">
        <button class="tiny warm" id="btn-save-rename">保存</button>
        <button class="tiny ghost" id="btn-cancel-rename">取消</button>
      </div>
    </div>
    <div style="display:flex;gap:var(--space-sm);margin-top:var(--space-sm)">
      <form method="post" onsubmit="return confirm('确定删除这条记录？')">
        <?= csrf_field() ?>
        <input type="hidden" name="set_id" value="<?= $viewSetId ?>">
        <button class="tiny danger" name="action" value="delete_quiz">删除记录</button>
      </form>
    </div>

    <div id="quiz-area" style="margin-top:var(--space-md)">
      <?php foreach ($viewQuestions as $i => $q): ?>
        <?php
          $options = json_decode($q['options_json'] ?? '[]', true);
          $wrongTitle = $q['question'];
          $wrongTitle = mb_strlen($wrongTitle) > 40 ? mb_substr($wrongTitle, 0, 40) . '...' : $wrongTitle;
        ?>
        <article class="card" id="q-<?= $i ?>" <?= $i > 0 ? 'style="display:none"' : '' ?>>
          <span class="badge">第 <?= $i + 1 ?> / <?= count($viewQuestions) ?> 题</span>
          <span class="badge info"><?= e($q['type'] ?? '简答题') ?></span>

          <h3 style="margin-top:var(--space-md)"><?= e($q['question']) ?></h3>

          <?php if (($q['type'] ?? '') === '选择题' && !empty($options)): ?>
            <div style="display:flex;flex-direction:column;gap:var(--space-xs);margin:var(--space-md) 0">
              <?php foreach ($options as $opt): ?>
                <label style="display:flex;align-items:center;gap:var(--space-sm);padding:var(--space-sm);background:var(--bg-base);border:1px solid var(--border-subtle);border-radius:var(--radius-md);cursor:pointer">
                  <input type="radio" name="answer-<?= $i ?>" value="<?= e($opt) ?>">
                  <?= e($opt) ?>
                </label>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <textarea id="text-answer-<?= $i ?>" rows="3" placeholder="输入你的答案…" style="margin:var(--space-md) 0"></textarea>
          <?php endif; ?>

          <div class="actions">
            <button class="btn" onclick="checkAnswer(<?= $i ?>)">提交答案</button>
            <?php if ($i < count($viewQuestions) - 1): ?>
              <button class="btn ghost" onclick="showQuestion(<?= $i + 1 ?>)">跳过 →</button>
            <?php endif; ?>
          </div>

          <div id="result-<?= $i ?>" style="display:none;margin-top:var(--space-md)"></div>
        </article>
      <?php endforeach; ?>

      <div id="quiz-done" style="display:none">
        <div class="empty-state">
          <div class="empty-icon">🎉</div>
          <h3>全部完成！</h3>
          <p>你已完成所有 <?= count($viewQuestions) ?> 道练习题。</p>
          <div class="actions" style="justify-content:center;margin-top:var(--space-md)">
            <a class="btn" href="<?= url('pages/quiz_generator.php') ?>">返回列表</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
  var answers = <?= json_encode(array_map(function($q) {
      return [
          'id'          => (int)$q['id'],
          'question'    => $q['question'],
          'type'        => $q['type'],
          'options'     => json_decode($q['options_json'] ?? '[]', true),
          'answer'      => $q['answer'],
          'explanation' => $q['explanation'],
      ];
  }, $viewQuestions), JSON_UNESCAPED_UNICODE) ?>;

  var set_id = <?= $viewSetId ?>;

  function showQuestion(i) {
    document.querySelectorAll('#quiz-area > article').forEach(function(el) { el.style.display = 'none'; });
    var target = document.getElementById('q-' + i);
    if (target) target.style.display = '';
    document.getElementById('quiz-done').style.display = 'none';
  }

  function checkAnswer(i) {
    var q = answers[i];
    var userAnswer = '';
    var checkedRadio = document.querySelector('input[name="answer-' + i + '"]:checked');
    if (checkedRadio) {
      userAnswer = checkedRadio.value;
    } else {
      var ta = document.getElementById('text-answer-' + i);
      if (ta) userAnswer = ta.value.trim();
    }
    if (!userAnswer) { alert('请先作答'); return; }

    var resultDiv = document.getElementById('result-' + i);

    if (q.type === '选择题') {
      var correct = userAnswer === q.answer;
      resultDiv.innerHTML = correct
        ? '<div class="alert success">✅ 正确！</div>'
        : '<div class="alert error">❌ 不正确。正确答案是：<strong>' + esc(q.answer) + '</strong>' +
          '<form method="post" style="display:inline;margin-left:var(--space-sm)">' +
          '<input type="hidden" name="csrf_token" value="' + csrfToken() + '">' +
          '<input type="hidden" name="action" value="add_wrong">' +
          '<input type="hidden" name="set_id" value="' + set_id + '">' +
          '<input type="hidden" name="title" value="' + esc(q.question.substring(0,40)) + '">' +
          '<input type="hidden" name="question" value="' + esc(q.question) + '">' +
          '<input type="hidden" name="answer" value="' + esc(q.answer) + '">' +
          '<input type="hidden" name="analysis" value="' + esc(q.explanation || '') + '">' +
          '<input type="hidden" name="subject_id" value="">' +
          '<button class="tiny warn" style="background:var(--warm);color:#fff;border:none;border-radius:var(--radius-sm);padding:4px 10px;cursor:pointer">加入错题本</button>' +
          '</form></div>';
    } else {
      resultDiv.innerHTML = '<div class="alert info">📝 参考答案：</div><div class="ai-output" style="margin-top:var(--space-sm)">' + nl2br(esc(q.answer)) + '</div>';
    }

    if (q.explanation && q.type === '简答题') {
      resultDiv.innerHTML += '<div class="ai-box" style="margin-top:var(--space-sm)">💡 解析：' + nl2br(esc(q.explanation)) + '</div>';
    }
    resultDiv.style.display = '';

    var next = i + 1;
    if (next < answers.length) {
      setTimeout(function() { showQuestion(next); }, 1200);
    } else {
      setTimeout(function() {
        document.querySelectorAll('#quiz-area > article').forEach(function(el) { el.style.display = 'none'; });
        document.getElementById('quiz-done').style.display = '';
      }, 1200);
    }
  }

  function esc(s) { return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
  function nl2br(s) { return s.replace(/\n/g, '<br>'); }
  function csrfToken() {
    var m = document.querySelector('meta[name="csrf-token"]');
    return m ? m.content : '';
  }

  // 重命名
  var btnRename = document.getElementById('btn-rename');
  if (btnRename) {
    btnRename.addEventListener('click', function() {
      document.getElementById('rename-form').style.display = '';
      btnRename.style.display = 'none';
    });
    document.getElementById('btn-cancel-rename').addEventListener('click', function() {
      document.getElementById('rename-form').style.display = 'none';
      btnRename.style.display = '';
    });
    document.getElementById('btn-save-rename').addEventListener('click', async function() {
      var title = document.getElementById('rename-input').value.trim();
      if (!title) { alert('名称不能为空'); return; }
      var fd = new FormData();
      fd.append('csrf_token', csrfToken());
      fd.append('set_id', set_id);
      fd.append('title', title);
      try {
        var resp = await fetch('/api/quiz_rename.php', { method: 'POST', body: fd });
        var json = await resp.json();
        if (json.ok) {
          document.getElementById('set-title-display').textContent = title;
          document.getElementById('rename-form').style.display = 'none';
          btnRename.style.display = '';
        } else { alert(json.error || '改名失败'); }
      } catch(err) { alert('请求失败'); }
    });
  }
  </script>

<?php elseif ($viewSetId && !$viewQuestions): ?>
  <div class="empty-state" style="margin-top:var(--space-md)">
    <div class="empty-icon">📝</div>
    <h3>该记录暂无题目数据</h3>
    <form method="post" onsubmit="return confirm('确定删除？')">
      <?= csrf_field() ?>
      <input type="hidden" name="set_id" value="<?= $viewSetId ?>">
      <button class="tiny danger" name="action" value="delete_quiz">删除此记录</button>
    </form>
  </div>
<?php endif; ?>

<div class="card" style="margin-top:var(--space-md)">
  <h3>最近生成记录</h3>
  <?php if ($sets): ?>
    <?php foreach ($sets as $s): ?>
      <div class="list-row">
        <a href="<?= url('pages/quiz_generator.php?view=' . $s['id']) ?>" style="color:var(--accent);font-weight:500"><?= e($s['title']) ?></a>
        <small><?= e($s['created_at']) ?></small>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p class="muted">暂无生成记录。</p>
  <?php endif; ?>
</div>

</section>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
