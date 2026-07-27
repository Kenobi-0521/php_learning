<?php require_once __DIR__ . '/includes/bootstrap.php'; $title='首页'; include __DIR__ . '/includes/header.php'; ?>

<!-- ══════════════ Hero 区 ══════════════ -->
<section class="hero">
  <div>
    <span class="badge info">AI 驱动的智能学习伴侣</span>
    <h1 class="hero-title">让每一分钟学习<br>都有迹可循</h1>
    <p style="font-size:1.05rem;line-height:1.8">
      笔记自动总结、错题 AI 解析、学习计划生成、知识点间隔复习——<br>
      它不是工具集合，而是一位了解你、提醒你、推动你的 AI 助教。
    </p>
    <div class="hero-actions">
      <?php if (current_user()): ?>
        <a class="btn big" href="<?= url('pages/dashboard.php') ?>">进入控制台</a>
      <?php else: ?>
        <a class="btn big" href="<?= url('pages/auth/register.php') ?>">免费开始</a>
        <a class="btn ghost big" href="<?= url('pages/auth/login.php') ?>">登录</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="hero-panel">
    <h3>你的 AI 助教能做什么</h3>
    <div class="feature-grid mini">
      <div>AI 笔记总结</div>
      <div>错题智能解析</div>
      <div>个性化学习计划</div>
      <div>AI 生成练习题</div>
      <div>学习画像追踪</div>
      <div>间隔复习提醒</div>
    </div>
  </div>
</section>

<!-- ══════════════ 滚动亮点区 ══════════════ -->

<!-- 小节 1：三列亮点 -->
<section class="landing-section">
  <p class="section-eyebrow">为什么选择 StudyMate AI</p>
  <h2 class="section-title">不只是 AI 对话，是完整的<br>学习闭环</h2>
  <p class="section-lead">
    大多数学习工具只解决"学"这一步。我们覆盖学、练、测、复习四个环节，让 AI 在每一步都知道你该做什么。
  </p>

  <div class="highlight-grid">
    <div class="highlight-card reveal">
      <span class="card-icon">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--info)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
      </span>
      <h3>AI 驱动的笔记总结</h3>
      <p>写完笔记后，AI 自动提取关键词、归纳核心概念，并给出复习建议——你不用再反复翻找重点。</p>
    </div>
    <div class="highlight-card reveal reveal-delay-1">
      <span class="card-icon">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="9" y1="12" x2="13" y2="12"/></svg>
      </span>
      <h3>科学的间隔复习</h3>
      <p>基于 SM-2 算法的复习系统会自动安排每次复习的最佳时间。越熟练越少出现，越生疏越频繁——这就是自适应学习。</p>
    </div>
    <div class="highlight-card reveal reveal-delay-2">
      <span class="card-icon">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--warm)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 12l2 2 4-4"/></svg>
      </span>
      <h3>从笔记到练习题</h3>
      <p>AI 根据你的笔记内容自动生成结构化练习题（选择题 + 简答题），学完立刻检测——完成学习的闭环。</p>
    </div>
  </div>
</section>

<!-- 小节 2：数据驱动的学习 -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--space-2xl);align-items:center;padding:var(--space-3xl) 0">
  <div class="reveal" style="background:var(--bg-raised);border:1px solid var(--border-subtle);border-radius:var(--radius-xl);padding:var(--space-2xl);text-align:center;box-shadow:var(--shadow-raised)">
    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
    <p style="font-size:1.2rem;margin-top:var(--space-md);font-weight:600;color:var(--text-primary);margin-bottom:0">学习画像实时追踪</p>
  </div>
  <div class="reveal reveal-delay-1">
    <p class="section-eyebrow">数据驱动的学习</p>
    <h2 class="section-title" style="margin-bottom:var(--space-md)">你知道自己在进步</h2>
    <p style="color:var(--text-secondary);line-height:1.8;font-size:1rem;margin-bottom:var(--space-md)">
      累计学习时长、连续学习天数、知识点掌握度——每次登录时，Agent 给你一份今日概览：完成了多少、还有哪些待复习、今天该攻克什么。
    </p>
    <p style="color:var(--text-secondary);line-height:1.8;font-size:1rem">
      学习不再靠感觉，而是靠数据。
    </p>
  </div>
</div>

<!-- 小节 3：功能清单 -->
<section class="landing-section" style="text-align:center">
  <p class="section-eyebrow">核心能力一览</p>
  <h2 class="section-title">你的私人学习系统</h2>
  <p class="section-lead" style="margin:0 auto var(--space-xl)">
    集成笔记、错题、计划、题目生成、知识库——全部模块由同一个 AI 引擎驱动。
  </p>

  <div class="highlight-grid">
    <div class="highlight-card reveal">
      <span class="card-icon">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--info)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
      </span>
      <h3>笔记 · 全文搜索</h3>
      <p>按科目管理，AI 一键总结。写完自动提取关键词并加入复习队列。</p>
    </div>
    <div class="highlight-card reveal reveal-delay-1">
      <span class="card-icon">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--warm)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6"/><path d="M9 9l6 6"/></svg>
      </span>
      <h3>错题 · 掌握追踪</h3>
      <p>记录每道错题的答案和解析，AI 分析解题思路。待复习/已掌握一目了然。</p>
    </div>
    <div class="highlight-card reveal reveal-delay-2">
      <span class="card-icon">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="8" y1="2" x2="8" y2="4"/><line x1="16" y1="2" x2="16" y2="4"/><rect x="8" y="10" width="8" height="4" rx="1"/></svg>
      </span>
      <h3>计划 · AI 辅助</h3>
      <p>设定目标后 AI 自动生成详细阶段计划。进度条可视化，随时切换完成状态。</p>
    </div>
  </div>
</section>

<!-- CTA 底栏 -->
<section class="cta-strip">
  <h2>准备好开始高效学习了吗？</h2>
  <p>配置数据库和 DeepSeek API Key，5 分钟即可上线。</p>
  <?php if (!current_user()): ?>
    <a class="btn big" href="<?= url('pages/auth/register.php') ?>">免费注册</a>
  <?php endif; ?>
</section>

<!-- 滚动触发观察器 -->
<script>
(function() {
  if (window.IntersectionObserver) {
    var observer = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    document.querySelectorAll('.reveal').forEach(function(el) { observer.observe(el); });
  } else {
    document.querySelectorAll('.reveal').forEach(function(el) { el.classList.add('visible'); });
  }
})();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
