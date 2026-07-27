<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$uid         = current_user()['id'];
$chatService = new ChatService($pdo);
$aiService   = new AIService();
$chats       = $chatService->listByUser($uid);

if (isset($_GET['new'])) {
    $newId = $chatService->create($uid);
    redirect('ai_chat.php?chat_id=' . $newId);
}

$chatId = (int)($_GET['chat_id'] ?? ($chats[0]['id'] ?? 0));

if (!$chatId) {
    $chatId = $chatService->create($uid);
    redirect('ai_chat.php?chat_id=' . $chatId);
}

$chat = $chatService->getChat($chatId, $uid);
if (!$chat) {
    // 如果当前会话不存在（可能被删除），取第一个可用会话
    $firstAvailable = $chats[0] ?? null;
    if ($firstAvailable) {
        redirect('ai_chat.php?chat_id=' . $firstAvailable['id']);
    } else {
        redirect('ai_chat.php?new=1');
    }
}

$messages = $chatService->getMessages($chatId);

$title = 'AI 学习对话';
$current_page = 'ai_chat';
include __DIR__ . '/../includes/header.php';
?>

<div class="layout chat-layout">
<?php include __DIR__ . '/../includes/sidebar.php'; ?>
<section class="content chat-page">

<div class="chat-shell">

  <!-- 会话列表 -->
  <aside class="chat-list">
    <a class="btn full" href="<?= url('pages/ai_chat.php?new=1') ?>">+ 新会话</a>
    <?php foreach ($chats as $c): ?>
      <div style="position:relative">
        <a class="chat-item <?= $c['id'] == $chatId ? 'active' : '' ?>" href="<?= url('pages/ai_chat.php?chat_id=' . $c['id']) ?>">
          <?= e($c['title']) ?>
          <small><?= e($c['updated_at']) ?></small>
        </a>
        <button class="chat-delete" data-chat-id="<?= $c['id'] ?>" title="删除会话"
          style="position:absolute;top:2px;right:4px;background:none;border:none;color:var(--text-muted);cursor:pointer;padding:2px 6px;font-size:0.75rem;border-radius:var(--radius-sm)">
          &times;
        </button>
      </div>
    <?php endforeach; ?>
  </aside>

  <!-- 消息区 -->
  <div class="chat-main">
    <div class="chat-head">
      <h2><?= e($chat['title']) ?></h2>
      <span class="badge <?= ai_is_configured() ? 'info' : '' ?>"><?= ai_is_configured() ? 'AI 已配置' : 'AI 未配置' ?></span>
    </div>

    <div id="messages" class="messages">
      <?php foreach ($messages as $m): ?>
        <div class="msg <?= e($m['role']) ?>">
          <div><?= nl2br(e($m['content'])) ?></div>
          <?php if ($m['role'] === 'assistant'): ?>
            <button class="tiny" data-save="<?= e($m['id']) ?>">收藏</button>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>

    <form id="chatForm" class="chat-form" data-chat-id="<?= $chatId ?>">
      <textarea name="message" placeholder="输入你的学习问题，例如：帮我解释 PHP 的 PDO 是什么" required></textarea>
      <button class="btn">发送</button>
    </form>
  </div>
</div>

</section>
</div>

<script src="<?= url('assets/js/ai_chat.js') ?>"></script>
<script>
// 对话删除
document.querySelectorAll('.chat-delete').forEach(function(btn) {
  btn.addEventListener('click', async function(e) {
    e.preventDefault();
    e.stopPropagation();
    if (!confirm('确定删除这个会话？')) return;
    var chatId = this.dataset.chatId;
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var fd = new FormData();
    fd.append('csrf_token', csrfMeta ? csrfMeta.content : '');
    fd.append('chat_id', chatId);
    try {
      var resp = await fetch('/api/chat_delete.php', { method: 'POST', body: fd });
      var json = await resp.json();
      if (json.ok) {
        // 删除列表中的 DOM 元素
        var parentDiv = btn.closest('div');
        if (parentDiv) parentDiv.remove();
        // 如果删除的是当前会话，跳转到其他会话
        var remaining = document.querySelectorAll('.chat-delete');
        if (remaining.length === 0) {
          location.href = '<?= url('pages/ai_chat.php?new=1') ?>';
        } else {
          var currentItem = document.querySelector('.chat-item.active');
          if (!currentItem) {
            // 跳转到第一个剩余会话
            location.href = '<?= url('pages/ai_chat.php') ?>';
          }
        }
      } else {
        alert(json.error || '删除失败');
      }
    } catch (err) {
      alert('请求失败：' + err.message);
    }
  });
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
