<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$uid       = current_user()['id'];
$aiSvc     = new AIService();
$quizSvc   = new QuizService($pdo);
$noteId    = (int)($_GET['note_id'] ?? 0);
$questions = [];
$error     = '';
$setId     = 0;

if ($noteId) {
    $noteSvc = new NoteService($pdo);
    $note = $noteSvc->getById($noteId, $uid);
    if (!$note) {
        $error = '笔记不存在。';
    } else {
        $questions = $aiSvc->generateQuizFromNote($note['title'], $note['content'], 3);
        if ($questions && is_array($questions)) {
            // 保存到 quiz_sets + quiz_questions（在 AI 题目生成页也可查看）
            $setId = $quizSvc->saveSet($uid, $note['subject'] ?? '综合', '基于笔记「' . $note['title'] . '」生成');
            $ins = $pdo->prepare(
                'INSERT INTO quiz_questions(quiz_set_id, question, type, options_json, answer, explanation) VALUES(?,?,?,?,?,?)'
            );
            foreach ($questions as $q) {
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
        } else {
            $error = 'AI 生成题目失败，请稍后重试。';
        }
    }
}

$title = '练习题';
$current_page = '';
include __DIR__ . '/../includes/header.php';
?>

<div class="layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<section class="content">

<h1 class="page-title">练习题</h1>

<?php if ($error): ?>
  <div class="alert error"><?= e($error) ?></div>
  <a class="btn ghost" href="<?= url('pages/notes.php') ?>">← 返回笔记</a>
<?php elseif ($questions): ?>
  <p class="muted">
    基于笔记 <strong><?= e($note['title'] ?? '') ?></strong> 生成了 <?= count($questions) ?> 道题
    · <a href="<?= url('pages/quiz_generator.php?view=' . $setId) ?>" style="color:var(--accent)">在题目生成页查看记录</a>
  </p>

  <div id="quiz-area">
    <?php foreach ($questions as $i => $q): ?>
      <article class="card" id="q-<?= $i ?>" <?= $i > 0 ? 'style="display:none"' : '' ?>>
        <span class="badge">第 <?= $i + 1 ?> / <?= count($questions) ?> 题</span>
        <span class="badge info"><?= e($q['type'] ?? '简答题') ?></span>

        <h3 style="margin-top:var(--space-md)"><?= e($q['question']) ?></h3>

        <?php if (($q['type'] ?? '') === '选择题' && !empty($q['options'])): ?>
          <div style="display:flex;flex-direction:column;gap:var(--space-xs);margin:var(--space-md) 0">
            <?php foreach ($q['options'] as $oi => $opt): ?>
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
          <?php if ($i < count($questions) - 1): ?>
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
        <p>你已完成所有 <?= count($questions) ?> 道练习题。</p>
        <a class="btn" href="<?= url('pages/notes.php') ?>">返回笔记</a>
      </div>
    </div>
  </div>
<?php else: ?>
  <p class="muted">请从笔记页面点击「练一练」来生成练习题。</p>
  <a class="btn ghost" href="<?= url('pages/notes.php') ?>">← 去笔记</a>
<?php endif; ?>

</section>
</div>

<script>
var answers = <?= json_encode($questions, JSON_UNESCAPED_UNICODE) ?>;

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
      : '<div class="alert error">❌ 不正确。正确答案是：<strong>' + esc(q.answer) + '</strong></div>';
  } else {
    resultDiv.innerHTML = '<div class="alert info">📝 参考答案：</div><div class="ai-output" style="margin-top:var(--space-sm)">' + nl2br(esc(q.answer)) + '</div>';
  }
  if (q.explanation) {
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
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
