<aside class="sidecard" style="background:var(--bg-overlay);border-left:3px solid var(--accent)">
  <h3 style="margin-bottom:var(--space-sm);font-size:0.85rem;color:var(--accent);text-transform:uppercase;letter-spacing:0.06em">管理面板</h3>
  <a href="<?= url('admin/index.php') ?>"         <?= ($current_page??'')==='admin'?'class="side-active"':'' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
    数据总览
  </a>
  <a href="<?= url('admin/users.php') ?>"         <?= ($current_page??'')==='admin_users'?'class="side-active"':'' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    用户管理
  </a>
  <a href="<?= url('admin/notes.php') ?>"         <?= ($current_page??'')==='admin_notes'?'class="side-active"':'' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
    笔记管理
  </a>
  <a href="<?= url('admin/wrong_questions.php') ?>" <?= ($current_page??'')==='admin_wrong'?'class="side-active"':'' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6"/><path d="M9 9l6 6"/></svg>
    错题管理
  </a>
  <a href="<?= url('admin/ai_logs.php') ?>"       <?= ($current_page??'')==='admin_ai'?'class="side-active"':'' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="9" y1="12" x2="13" y2="12"/></svg>
    AI 记录
  </a>
  <a href="<?= url('admin/announcements.php') ?>"  <?= ($current_page??'')==='admin_ann'?'class="side-active"':'' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M22 12A10 10 0 1112 2a10 10 0 0110 10z"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
    公告管理
  </a>
  <a href="<?= url('admin/settings.php') ?>"       <?= ($current_page??'')==='admin_settings'?'class="side-active"':'' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 01-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09a1.65 1.65 0 00-1.08-1.51 1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09a1.65 1.65 0 001.51-1.08 1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001.08 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1.08z"/></svg>
    系统设置
  </a>
  <hr style="border:none;border-top:1px solid var(--border-subtle);margin:var(--space-md) 0">
  <a href="<?= url('pages/auth/logout.php') ?>" style="color:var(--text-muted);font-size:0.82rem">退出登录</a>
</aside>
