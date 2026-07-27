<aside class="sidecard">
  <div class="user-mini">
    <div class="avatar"><?= e(mb_substr(current_user()['username'] ?? 'U', 0, 1)) ?></div>
    <div>
      <b><?= e(current_user()['username'] ?? '') ?></b>
      <p><?= e(current_user()['email'] ?? '') ?></p>
    </div>
  </div>
  <a href="<?= url('pages/dashboard.php') ?>"      <?= ($current_page ?? '') === 'dashboard' ? 'class="side-active"' : '' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
    学习仪表盘
  </a>
  <a href="<?= url('pages/ai_chat.php') ?>"         <?= ($current_page ?? '') === 'ai_chat' ? 'class="side-active"' : '' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="9" y1="12" x2="13" y2="12"/></svg>
    AI 学习对话
  </a>
  <a href="<?= url('pages/review.php') ?>"          <?= ($current_page ?? '') === 'review' ? 'class="side-active"' : '' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
    今日复习
  </a>
  <a href="<?= url('pages/notes.php') ?>"           <?= ($current_page ?? '') === 'notes' ? 'class="side-active"' : '' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
    我的笔记
  </a>
  <a href="<?= url('pages/wrong_questions.php') ?>" <?= ($current_page ?? '') === 'wrong' ? 'class="side-active"' : '' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6"/><path d="M9 9l6 6"/></svg>
    错题本
  </a>
  <a href="<?= url('pages/study_plans.php') ?>"     <?= ($current_page ?? '') === 'plans' ? 'class="side-active"' : '' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="8" y1="2" x2="8" y2="4"/><line x1="16" y1="2" x2="16" y2="4"/><rect x="8" y="10" width="8" height="4" rx="1"/></svg>
    学习计划
  </a>
  <a href="<?= url('pages/quiz_generator.php') ?>"  <?= ($current_page ?? '') === 'quiz' ? 'class="side-active"' : '' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
    AI 题目生成
  </a>
  <a href="<?= url('pages/knowledge_base.php') ?>"  <?= ($current_page ?? '') === 'kb' ? 'class="side-active"' : '' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M12 8v8"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
    收藏知识库
  </a>
  <a href="<?= url('pages/profile.php') ?>"         <?= ($current_page ?? '') === 'profile' ? 'class="side-active"' : '' ?>>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    个人资料
  </a>
</aside>
