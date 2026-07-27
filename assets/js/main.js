/* ============================================================
   StudyMate AI — main.js v1
   全局交互：Toast 通知、知识涟漪、收藏操作、确认对话框
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {

  /* ══════════════════════════════════════════════════════
     Toast 容器初始化
     ══════════════════════════════════════════════════════ */
  const toastContainer = document.createElement('div');
  toastContainer.className = 'toast-container';
  document.body.appendChild(toastContainer);

  window.showToast = function (message, type, duration) {
    type = type || 'info';
    duration = duration || 3000;
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = message;
    toastContainer.appendChild(toast);

    setTimeout(() => {
      toast.classList.add('removing');
      toast.addEventListener('animationend', () => toast.remove());
    }, duration);
  };

  /* ══════════════════════════════════════════════════════
     知识涟漪
     ══════════════════════════════════════════════════════ */
  window.spawnRipple = function (x, y) {
    const ripple = document.createElement('div');
    ripple.className = 'ripple';
    ripple.style.left = x + 'px';
    ripple.style.top = y + 'px';
    document.body.appendChild(ripple);
    ripple.addEventListener('animationend', () => ripple.remove());
  };

  /* ══════════════════════════════════════════════════════
     收藏 / 取消收藏
     ══════════════════════════════════════════════════════ */
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-save]');
    if (!btn) return;

    const messageId = btn.getAttribute('data-save');
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.content : '';

    const fd = new FormData();
    fd.append('csrf_token', csrfToken);
    fd.append('source_type', 'ai_message');
    fd.append('source_id', messageId);
    fd.append('title', 'AI 回复收藏');

    try {
      const resp = await fetch('/api/favorite_toggle.php', { method: 'POST', body: fd });
      const json = await resp.json().catch(() => ({ ok: false, error: '请求失败' }));

      if (json.ok) {
        const rect = btn.getBoundingClientRect();
        const cx = rect.left + rect.width / 2;
        const cy = rect.top + rect.height / 2;
        spawnRipple(cx, cy);

        if (json.action === 'added') {
          btn.textContent = '已收藏';
          btn.classList.add('warm');
          showToast('✅ 已收藏到知识库', 'success');
        } else {
          btn.textContent = '收藏';
          btn.classList.remove('warm');
          showToast('已取消收藏', 'info');
        }
      } else {
        showToast(json.error || '操作失败', 'error');
      }
    } catch (err) {
      showToast('请求失败: ' + err.message, 'error');
    }
  });

  /* ══════════════════════════════════════════════════════
     确认对话框
     ══════════════════════════════════════════════════════ */
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-confirm]');
    if (!btn) return;
    const msg = btn.dataset.confirm;
    if (!confirm(msg)) {
      e.preventDefault();
      e.stopPropagation();
      return false;
    }
  });

  /* ══════════════════════════════════════════════════════
     Alert 自动消失
     ══════════════════════════════════════════════════════ */
  document.querySelectorAll('.alert:not(.sticky)').forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.4s ease-out';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 400);
    }, 5000);
  });

});
