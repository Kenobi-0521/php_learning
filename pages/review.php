<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$userId       = current_user()['id'];
$reviewSvc    = new ReviewService($pdo);
$profileSvc   = new ProfileService($pdo);
$reviews      = $reviewSvc->getTodayReviews($userId);

$title = '今日复习';
$current_page = '';
include __DIR__ . '/../includes/header.php';
?>

<div class="layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<section class="content">

<div class="page-head">
  <h1 class="page-title">📝 今日复习</h1>
  <?php if ($reviews): ?>
    <span class="badge"><?= count($reviews) ?> 项待复习</span>
  <?php endif; ?>
</div>

<?php if ($reviews): ?>
  <div class="cards">
    <?php foreach ($reviews as $r): ?>
      <article class="card" id="review-<?= $r['id'] ?>">
        <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:var(--space-sm)">
          <div>
            <span class="badge <?= $r['item_type'] === 'wrong_question' ? '' : 'info' ?>">
              <?= $r['item_type'] === 'note' ? '📄 笔记' : '❌ 错题' ?>
            </span>
            <span class="badge info"><?= e($r['subject_name'] ?? '未分类') ?></span>
            <h3 style="margin-top:var(--space-sm)"><?= e($r['item_title']) ?></h3>
          </div>
          <div style="text-align:right">
            <small>上次复习：<?= e($r['next_review_date']) ?> 前</small><br>
            <small>掌握度：<?= $r['mastery_score'] ?>%</small>
          </div>
        </div>

        <p class="muted" style="margin-top:var(--space-sm)"><?= e(mb_substr(strip_tags($r['item_content']), 0, 150)) ?>…</p>

        <!-- 展开查看（简版） -->
        <details style="margin-top:var(--space-sm)">
          <summary style="cursor:pointer;color:var(--accent)">查看完整内容</summary>
          <div class="ai-box" style="margin-top:var(--space-sm)"><?= nl2br(e($r['item_content'])) ?></div>
        </details>

        <!-- 评分按钮 -->
        <div class="actions" style="margin-top:var(--space-md)">
          <span style="font-size:0.82rem;color:var(--text-muted);margin-right:var(--space-sm)">掌握程度：</span>
          <button class="btn tiny danger"  onclick="rateReview(<?= $r['id'] ?>, 1)">😰 不会</button>
          <button class="btn tiny ghost"   onclick="rateReview(<?= $r['id'] ?>, 2)">🤔 还行</button>
          <button class="btn tiny warm"    onclick="rateReview(<?= $r['id'] ?>, 3)">💪 简单</button>
          <button class="btn tiny ghost"   onclick="skipReview(<?= $r['id'] ?>)" style="margin-left:auto">跳过</button>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="empty-state">
    <div class="empty-icon">🎉</div>
    <h3>今日没有待复习项</h3>
    <p>干得漂亮！所有知识点都在计划中。</p>
    <a class="btn ghost" href="<?= url('pages/dashboard.php') ?>">返回仪表盘</a>
  </div>
<?php endif; ?>

</section>
</div>

<script>
const csrfMeta = document.querySelector('meta[name="csrf-token"]');
const csrfToken = csrfMeta ? csrfMeta.content : '';

async function rateReview(queueId, score) {
  const card = document.getElementById('review-' + queueId);
  const fd = new FormData();
  fd.append('csrf_token', csrfToken);
  fd.append('queue_id', queueId);
  fd.append('score', score);
  try {
    const resp = await fetch('/api/review_rate.php', { method: 'POST', body: fd });
    const json = await resp.json();
    if (json.ok) {
      card.style.transition = 'all 0.4s ease-out';
      card.style.opacity = '0';
      card.style.transform = 'translateX(40px)';
      setTimeout(() => card.remove(), 400);
      showToast
        ? showToast('✅ 评分完成，下次复习：' + json.next_review, 'success')
        : alert('评分完成，下次复习：' + json.next_review);
    } else {
      alert(json.error || '操作失败');
    }
  } catch(e) {
    alert('请求失败：' + e.message);
  }
}

async function skipReview(queueId) {
  const card = document.getElementById('review-' + queueId);
  const fd = new FormData();
  fd.append('csrf_token', csrfToken);
  fd.append('queue_id', queueId);
  try {
    const resp = await fetch('/api/review_skip.php', { method: 'POST', body: fd });
    const json = await resp.json();
    if (json.ok) {
      card.style.transition = 'all 0.3s ease-out';
      card.style.opacity = '0';
      card.style.transform = 'translateY(-20px)';
      setTimeout(() => card.remove(), 300);
    }
  } catch(e) {
    alert('请求失败：' + e.message);
  }
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
