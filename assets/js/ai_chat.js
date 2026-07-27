/* ============================================================
   StudyMate AI — ai_chat.js v1
   AI 对话异步交互：消息入场动画、思考中动画、收藏涟漪
   ============================================================ */

const form = document.getElementById('chatForm');
const box = document.getElementById('messages');

/* ── 添加消息到对话区 ── */
function addMsg(role, text, msgId) {
  const div = document.createElement('div');
  div.className = 'msg ' + role;
  div.textContent = text;

  if (role === 'assistant' && msgId) {
    const btn = document.createElement('button');
    btn.className = 'tiny';
    btn.dataset.save = msgId;
    btn.textContent = '收藏';
    div.appendChild(document.createElement('br'));
    div.appendChild(btn);
  }

  box.appendChild(div);
  box.scrollTo({ top: box.scrollHeight, behavior: 'smooth' });
}

/* ── 显示 AI 思考中（三个跳动的点）── */
function showThinking() {
  const div = document.createElement('div');
  div.className = 'thinking-dots';
  div.innerHTML = '<span></span><span></span><span></span>';
  box.appendChild(div);
  box.scrollTo({ top: box.scrollHeight, behavior: 'smooth' });
  return div;
}

if (form) {
  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const ta = form.querySelector('textarea');
    const text = ta.value.trim();
    if (!text) return;

    // 显示用户消息
    addMsg('user', text);
    ta.value = '';

    // 思考中动画
    const thinkingEl = showThinking();
    form.querySelector('button').disabled = true;

    // 构建请求（含 CSRF token）
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const fd = new FormData();
    fd.append('csrf_token', csrfMeta ? csrfMeta.content : '');
    fd.append('chat_id', form.dataset.chatId);
    fd.append('message', text);

    try {
      const res = await fetch('/api/ai_chat_send.php', { method: 'POST', body: fd });
      const json = await res.json();

      // 移除思考动画
      thinkingEl.remove();

      if (json.ok) {
        addMsg('assistant', json.reply, json.message_id);
      } else {
        addMsg('assistant', json.error || 'AI 请求失败', null);
      }
    } catch (err) {
      thinkingEl.remove();
      addMsg('assistant', '请求失败：' + err.message, null);
    }

    form.querySelector('button').disabled = false;
  });
}
