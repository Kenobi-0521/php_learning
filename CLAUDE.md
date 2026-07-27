# StudyMate AI — 项目说明

> 基于 PHP + MySQL + DeepSeek API 的智能学习与作业辅助平台。
> 运行于小皮面板（phpStudy Pro），原生 PHP 无框架，深色毛玻璃前端风格。

---

## 技术栈

| 层级 | 技术 |
|------|------|
| 后端语言 | PHP 8+（原生，无框架） |
| 数据库 | MySQL 5.7+ / 8.0（InnoDB, utf8mb4） |
| AI API | DeepSeek Chat API（`api.deepseek.com/chat/completions`） |
| 前端 | 原生 JavaScript（ES6） + CSS3（自定义，无框架） |
| HTTP 服务器 | Nginx（小皮面板默认） |
| 开发工具 | phpStudy Pro + HeidiSQL |

---

## 目录结构

```
studymate-ai/
├── index.php                 # 首页 / 着陆页
├── login.php                 # 登录
├── register.php              # 注册
├── logout.php                # 退出（销毁 session）
│
├── *.php                     # 11 个转发存根（url 兼容，-> pages/）
│
├── pages/                    # 🆕 前台功能页面（v2）
│   ├── dashboard.php         # 用户学习仪表盘
│   ├── ai_chat.php           # AI 学习对话（主界面）
│   ├── ai_history.php        # AI 历史记录列表
│   ├── notes.php             # 笔记列表（含搜索）
│   ├── note_edit.php         # 笔记新建 / 编辑（含 AI 总结）
│   ├── wrong_questions.php   # 错题本列表
│   ├── wrong_question_edit.php # 错题新建 / 编辑（含 AI 解析）
│   ├── study_plans.php       # 学习计划（含 AI 自动生成计划）
│   ├── quiz_generator.php    # AI 题目生成
│   ├── knowledge_base.php    # 收藏知识库
│   ├── review.php            # 🆕 今日复习（v3）
│   ├── practice.php          # 🆕 练习题作答（v3）
│   └── profile.php           # 个人资料编辑
│
├── services/                 # 🆕 业务逻辑层（v2）
│   ├── UserService.php       # 用户注册/登录/资料管理/后台统计
│   ├── NoteService.php       # 笔记 CRUD + 搜索
│   ├── WrongQuestionService.php # 错题 CRUD + 状态管理
│   ├── StudyPlanService.php  # 学习计划 CRUD + 进度切换
│   ├── ChatService.php       # AI 会话管理 + 消息上下文构建
│   ├── QuizService.php       # AI 题目生成记录
│   ├── KnowledgeService.php  # 知识库收藏管理
│   ├── AnnouncementService.php # 公告 CRUD
│   ├── AIService.php         # 封装 AI 客户端 + 统一 prompt 模板
│   ├── ProfileService.php    # 🆕 用户画像 + 学习时长 + 知识点（v3）
│   └── ReviewService.php     # 🆕 SM-2 间隔复习（v3）
│
├── config/                   # 配置文件目录（不变）
│   ├── database.php          # 数据库连接配置
│   ├── app.php               # 应用配置
│   └── ai.php                # DeepSeek API 配置
│
├── database/                 # 数据库脚本目录（不变）
│   ├── schema.sql            # 建表语句（14 张表）
│   └── seed.sql              # 初始数据
│
├── includes/                 # PHP 基础层（v2 精简）
│   ├── bootstrap.php         # 入口加载器 + Service 自动加载
│   ├── db.php                # PDO 数据库连接
│   ├── functions.php         # 全局工具函数
│   ├── auth.php              # 🆕 认证函数（拆自 functions）
│   ├── ai_client.php         # DeepSeek API 客户端
│   ├── header.php            # 页面头部（导航栏 + 提示）
│   ├── sidebar.php           # 前台用户侧边栏
│   ├── admin_sidebar.php     # 后台管理侧边栏
│   └── footer.php            # 页面底部
│
├── api/                      # AJAX 接口目录（v2 扩展）
│   ├── ai_chat_send.php      # AI 对话发送（POST）
│   ├── favorite_toggle.php   # 收藏 AI 回复（POST）
│   ├── note_save.php         # 🆕 保存笔记（POST）
│   ├── note_delete.php       # 🆕 删除笔记（POST）
│   ├── wrong_save.php        # 🆕 保存错题（POST）
│   ├── wrong_delete.php      # 🆕 删除错题（POST）
│   ├── plan_save.php         # 🆕 创建计划（POST）
│   ├── plan_toggle.php       # 🆕 切换计划状态（POST）
│   ├── knowledge_delete.php  # 🆕 删除收藏（POST）
│   ├── heartbeat.php         # 🆕 学习时长心跳（v3 POST）
│   ├── review_rate.php       # 🆕 复习评分（v3 POST）
│   ├── review_skip.php       # 🆕 跳过复习（v3 POST）
│   ├── chat_delete.php       # 🆕 删除AI对话（POST）
│   ├── subject_save.php      # 🆕 用户自建科目（POST）
├── subject_delete.php    # 🆕 用户删除自建科目（POST）
│   ├── quiz_rename.php       # 🆕 重命名题目记录（POST）
│   └── plan_delete.php       # 🆕 删除学习计划（POST）
│
├── admin/                    # 后台管理目录（v2 使用 Service）
│   ├── index.php             # 数据总览
│   ├── users.php             # 用户管理（含删除）
│   ├── notes.php             # 笔记管理
│   ├── wrong_questions.php   # 错题管理
│   ├── ai_logs.php           # AI 对话记录
│   ├── announcements.php     # 公告管理
│   └── settings.php          # 系统设置引导
│
├── assets/                   # 静态资源目录
│   ├── css/
│   │   ├── style.css         # 主样式入口（@import 5 模块）
│   │   ├── tokens.css        # 设计令牌
│   │   ├── base.css          # 重置 / 排版
│   │   ├── layout.css        # 布局 / 光斑
│   │   ├── components.css    # 组件
│   │   └── animations.css    # 动效
│   ├── js/
│   │   ├── main.js           # 全局 JS（Toast / 涟漪 / CSRF）
│   │   ├── ai_chat.js        # AI 对话异步交互
│   │   ├── dashboard.js      # （占位）
│   │   └── quiz.js           # （占位）
│   └── img/
│       └── default-avatar.svg
│
├── uploads/                  # 🆕 用户上传目录（预留）
│   └── .gitkeep
│
├── .gitignore                # 🆕 Git 忽略规则
├── nginx.htaccess            # Nginx 兼容占位文件
├── README.md                 # 安装说明
└── CLAUDE.md                 # 本文件
```

---

## 前端目录

| 路径 | 说明 |
|------|------|
| `assets/css/style.css` | 主样式入口（@import 合并 5 个模块，v1） |
| `assets/css/tokens.css` | 设计令牌：色彩、字体、间距、圆角、阴影（v1） |
| `assets/css/base.css` | 重置、排版层级、表单、表格、代码块（v1） |
| `assets/css/layout.css` | 导航栏、侧边栏、Hero、网格、光斑（v1） |
| `assets/css/components.css` | 按钮、卡片、徽章、进度、消息气泡、Toast（v1） |
| `assets/css/animations.css` | 入场、思考中、涟漪、光斑呼吸关键帧（v1） |
| `assets/css/style.v0.bak.css` | 原始版本零备份（2 行压缩 CSS） |
| `assets/js/main.js` | 全局 JS：Toast 通知、知识涟漪、收藏操作（v1） |
| `assets/js/ai_chat.js` | AI 对话：消息入场动画、思考中三点跳动（v1） |
| `assets/js/dashboard.js` | （空文件，占位） |
| `assets/js/quiz.js` | （空文件，占位） |
| `assets/img/default-avatar.svg` | 默认 SVG 头像 |

前端特点：无外部依赖、纯 CSS 深色主题（v1 "深夜图书馆"）、移动端响应式、克制动效系统。

---

## 后端目录

| 路径 | 说明 |
|------|------|
| `config/` | 数据库、应用、AI 三项配置 |
| `includes/` | 基础层：bootstrap、PDO、工具函数、认证、AI 客户端、布局模板 |
| `services/` | 🆕 业务逻辑层：11 个 Service 类，封装全部数据库操作和 AI 调用 |
| `api/` | 16 个 AJAX 接口（JSON 响应），覆盖全部异步操作 |
| `admin/` | 7 个后台管理页面（需 admin 角色），调用 Service |
| `pages/` | 🆕 11 个前台功能页面，通过 Service 获取数据，专注展示 |
| 根目录 `*.php` | 4 个入口页（index/login/register/logout）+ 11 个转发存根 |

架构模式：**页面 → Service → PDO / AI Client**，三层分离。无 MVC 框架。

---

## 数据库配置

**文件：** `config/database.php`

```php
return [
    'host'     => '127.0.0.1',
    'port'     => 3306,
    'database' => 'studymate_ai',
    'username' => 'root',
    'password' => 'root',
    'charset'  => 'utf8mb4',
];
```

连接方式：PDO（`includes/db.php`），单例连接，异常模式，FETCH_ASSOC 默认。

### 数据库表（共 14 张）

| 表名 | 核心字段 | 用途 |
|------|---------|------|
| `users` | id, username, email, password(bcrypt), role(user/admin), status | 用户认证与权限 |
| `subjects` | id, user_id, name, color | 科目分类 |
| `notes` | id, user_id, subject_id, title, content, summary | 学习笔记 |
| `wrong_questions` | id, user_id, subject_id, title, question, answer, analysis, status | 错题本 |
| `study_plans` | id, user_id, subject_id, title, target_date, progress, status, ai_plan | 学习计划 |
| `ai_chats` | id, user_id, title | AI 对话会话 |
| `ai_messages` | id, chat_id, role(user/assistant/system), content | AI 对话消息 |
| `quiz_sets` | id, user_id, subject_id, title, prompt | 题目生成集 |
| `quiz_questions` | id, quiz_set_id, question, type, options_json, answer, explanation | 题目详情 |
| `knowledge_items` | id, user_id, source_type, source_id, title, content | AI 回复收藏 |
| `announcements` | id, title, content, status | 系统公告 |
| `user_profile` | 🆕 user_id, total_study_minutes, streak_days, personality | 用户画像（v3） |
| `knowledge_mastery` | 🆕 user_id, keyword, mastery_level, review_count | 知识点掌握度（v3） |
| `review_queue` | 🆕 user_id, item_type, item_id, next_review_date | 复习队列 SM-2（v3） |

---

## 接口文件

| 接口 | 方法 | 路径 | 功能 |
|------|------|------|------|
| AI 对话发送 | POST | `api/ai_chat_send.php` | 接收消息 → 存数据库 → 调 DeepSeek API → 返回回复 |
| 收藏切换 | POST | `api/favorite_toggle.php` | AI 回复收藏到知识库（支持去重 + 取消） |
| 保存笔记 | POST | `api/note_save.php` | 🆕 新建或更新笔记 |
| 删除笔记 | POST | `api/note_delete.php` | 🆕 删除笔记（权限校验） |
| 保存错题 | POST | `api/wrong_save.php` | 🆕 新建或更新错题 |
| 删除错题 | POST | `api/wrong_delete.php` | 🆕 删除错题（权限校验） |
| 创建计划 | POST | `api/plan_save.php` | 🆕 创建学习计划（可选 AI 生成） |
| 切换计划状态 | POST | `api/plan_toggle.php` | 🆕 切换计划完成状态 |
| 删除收藏 | POST | `api/knowledge_delete.php` | 🆕 删除知识库收藏 |
| AI 对话删除 | POST | `api/chat_delete.php` | 🆕 删除 AI 会话 |
| 自建科目 | POST | `api/subject_save.php` | 🆕 用户添加自定义科目 |
| 学习心跳 | POST | `api/heartbeat.php` | 🆕 每 30 秒记录学习时长 |
| 复习评分 | POST | `api/review_rate.php` | 🆕 SM-2 复习评分 1-3 |
| 跳过复习 | POST | `api/review_skip.php` | 🆕 推迟复习到明天 |
| 重命名记录 | POST | `api/quiz_rename.php` | 🆕 重命名题目生成记录 |
| 删除计划 | POST | `api/plan_delete.php` | 🆕 删除学习计划 |
| 删除科目 | POST | `api/subject_delete.php` | 🆕 用户删除自己创建的科目 |

所有 API 接口统一返回 JSON，均含 CSRF 校验。

---

## 启动方式

1. 将 `studymate-ai` 文件夹放入小皮面板（phpStudy Pro）网站目录
2. 创建数据库 `studymate_ai`，字符集 `utf8mb4`
3. 在数据库工具（HeidiSQL 等）中依次导入：
   - `database/schema.sql`
   - `database/seed.sql`
4. 修改 `config/database.php`：填写 MySQL 用户名、密码、端口
5. 修改 `config/ai.php`：填写 DeepSeek API Key
6. 浏览器访问站点（如 `http://studymate.test`）

### 默认账号

| 角色 | 用户名 | 密码 |
|------|--------|------|
| 管理员 | admin | 123456 |
| 普通用户 | student | 123456 |

> 如果使用 `http://localhost/studymate-ai` 子目录访问，需将 `config/app.php` 的 `base_path` 改为 `/studymate-ai`。

---

## 已完成的全部功能

### 👤 用户系统
- [x] 注册（用户名 + 邮箱 + 密码，bcrypt 哈希）
- [x] 登录（用户名或邮箱匹配）
- [x] Session 会话管理 + CSRF 保护
- [x] 个人资料编辑
- [x] 角色权限（user / admin）

### 🤖 AI 对话
- [x] 多会话管理（新建、切换、历史列表）
- [x] 异步对话（fetch + DeepSeek API）
- [x] 最近 10 条上下文传递
- [x] 回复一键收藏到知识库
- [x] 删除对话会话

### 📝 笔记系统
- [x] 完整 CRUD（新建、编辑、删除）
- [x] 按科目分类（支持自建科目和删除自建科目）
- [x] AI 一键总结笔记
- [x] 标题 + 内容全文搜索

### ❌ 错题本
- [x] 完整 CRUD
- [x] AI 自动解析（解题思路 + 易错点 + 同类题方法）
- [x] 掌握状态管理（待复习 / 已掌握）
- [x] 做题答错一键加入错题本

### 📅 学习计划
- [x] 创建计划（标题 + 截止日期 + 科目）
- [x] 进度条 + 完成状态切换
- [x] AI 自动生成详细阶段计划
- [x] 已完成计划灰显置底
- [x] 删除计划

### 🧪 AI 题目生成
- [x] 按科目/难度/数量生成练习题
- [x] 生成后直接逐题作答（选择题/简答题）
- [x] 生成历史记录保存
- [x] 历史记录可再次查看做题
- [x] 记录可删除、可重命名

### 📚 知识库
- [x] AI 回复收藏
- [x] 条目查看与删除

### 🛠️ 后台管理（admin）
- [x] 数据总览仪表盘（含注册趋势图）
- [x] 用户管理（启用/禁用/删除）
- [x] 笔记管理（查看/删除）
- [x] 错题管理（查看/删除）
- [x] AI 对话记录查看
- [x] 公告系统（发布/删除）
- [x] 系统设置引导页

### 🎨 前端 UI（v1 "深夜图书馆"）
- [x] 深色主题 + 四级背景纵深
- [x] 柔和紫 + 蒂芙尼青 + 琥珀暖黄三色体系
- [x] 卡片三级分层（实体 → 浮起 → 玻璃）
- [x] 响应式适配 + 动效系统
- [x] 粘性导航栏 + 台灯光晕背景
- [x] Toast 通知 + 知识涟漪反馈
- [x] 日间/夜间模式切换（localStorage 持久化）

### 🤖 Agent 学习系统（v3）
- [x] 学习画像：学习时长追踪（30秒心跳）、连续天数、薄弱知识点检测
- [x] AI 助教人格设置：家教老师 / 学霸同桌 / 训练教官 三种风格
- [x] 今日概览面板：登录时展示学习数据 + AI 个性化建议
- [x] 关键节点 Agent 反馈：写完笔记/错题后主动给出下一步建议
- [x] 间隔复习系统（SM-2 简化版）：自动安排复习周期 + 评分反馈（1/2/3）
- [x] AI 自动出题：根据笔记内容生成结构化练习题（选择/简答）
- [x] 错题掌握后自动生成同类练习题

---

## 版本记录

### 版本 3.1（v3.1 / Bug 修复 + 科目管理）— 2026-06-23
- **Bug 修复**：`header.php` 主题切换脚本末尾多余乱码导致 JS 语法错误，日间/夜间模式切换修复
- **新功能**：用户自建科目支持删除——新增 `api/subject_delete.php`，在 `note_edit.php` / `wrong_question_edit.php` / `study_plans.php` 三个科目选择器中添加 ✕ 删除按钮，仅对用户自建科目显示

### 版本三（v3 / Agent 学习系统）— 2026-06-21
- **设计理念**：从 "被动工具" 演进为 "主动 AI 助教"——学习画像 + 任务链 + 闭环反馈
- **新增表**：`user_profile`（画像）、`knowledge_mastery`（知识掌握度）、`review_queue`（复习队列）
- **新增 Service**：`ProfileService`（画像+心脏+关键词）、`ReviewService`（SM-2 复习）
- **新增页面**：`pages/review.php`（今日复习）、`pages/practice.php`（练习题作答）
- **新增 API**：`api/heartbeat.php`、`api/review_rate.php`、`api/review_skip.php`
- **Agent 人格**：`profile.php` 支持设置 tutor/study_buddy/coach 三种 AI 风格
- **仪表盘重写**：顶部 Agent 概览卡片（学习数据 + 预警 + AI 建议）
- **笔记/错题联动**：保存时自动提取关键词、加入复习队列、弹出 Agent 提示
- **`quiz_questions` 表激活**：从死表变为结构化题目存储
- **优化改进**：AI对话删除跳转修复、计划创建/切换bug修复、已完成计划灰显、记录重命名、计划删除、夜间/日间模式切换

### 版本二（v2 / 架构重构）— 2026-06-21
- **Service 层引入**：9 个业务类（UserService、NoteService、WrongQuestionService、StudyPlanService、ChatService、QuizService、KnowledgeService、AnnouncementService、AIService），封装全部 SQL 和 AI 调用
- **页面迁移**：11 个功能页面从根目录移至 `pages/`，根目录保留转发存根兼容旧 URL
- **API 扩展**：2 个接口 → 9 个接口，覆盖所有对象 CRUD
- **认证拆分**：`current_user/is_admin/require_login/require_admin` 从 functions 拆至 `auth.php`
- **自动加载**：`spl_autoload_register` 按需加载 Service 类
- **代码格式化**：全部 PHP 从单行展开为可读多行，页面逻辑大幅精简
- **Bug 修复**：CSRF 保护扩展至 JS fetch 请求、编辑页空 ID 报错、admin 统计 class 修复、SSL 注释更正、收藏逻辑去重、API Key 环境变量建议

### 版本一（v1 / "深夜图书馆"）— 2026-06-21
- **设计概念**：从 "霓虹科技风" 扭转为 "深夜书房风"——安静、温暖、有品质感
- **文件结构**：拆分为 `tokens.css` + `base.css` + `layout.css` + `components.css` + `animations.css`，由 `style.css` @import 合并
- **色彩升级**：主紫降饱和 `#7c3aed` → `#8B7CF6`，青 `#06b6d4` → `#2DD4BF`，新增琥珀暖黄 `#F59E0B`（仅用于完成/掌握状态）
- **卡片体系**：默认实体卡片（`--bg-raised`）替代全局毛玻璃，玻璃效果仅用于悬浮面板
- **按钮改革**：主按钮从紫→青渐变改为纯柔紫色，新增琥珀色 Warm 按钮
- **导航优化**：顶部栏 72px → 56px，活跃态下划线指示器，侧边栏左侧紫色竖条
- **光斑升级**：4 个台灯光晕替代旧的 2 个 orb，极慢 60 秒呼吸周期
- **动效首次引入**：页面入场 fadeInUp、消息入场 msgIn、Toast 滑入、知识涟漪扩散、AI 思考三点跳动
- **JS 增强**：Toast 通知替代原生 alert，收藏按钮带涟漪反馈，Alert 5 秒自动消失
- **字体层次**：Hero 标题使用衬线体（Georgia / Noto Serif SC），正文保持无衬线
- **进度条**：使用 `<span class="progress-fill">` 替代裸 `<i>` 标签

### 版本零（v0）— 原始版本
- **备份文件**：[assets/css/style.v0.bak.css](assets/css/style.v0.bak.css)
- 单文件 CSS、`@import` 式合并、紫色+青色渐变、全局毛玻璃卡片、零动效

---

## 安全机制

- 密码 bcrypt 哈希（`password_hash()`）
- PDO 预处理语句防 SQL 注入
- CSRF Token 验证
- `htmlspecialchars()` 防 XSS
- Session 认证 + 路由级访问控制

---

## 下次任务清单

### ⚠️ 已知 Bug / 待修复
- [ ] **`student` 用户名字段被清空**：已发生两次，疑似 `register.php` 或某处逻辑误写 admin 的 username 为空，也可能是数据导入问题。需排查根源
- [ ] **页面背景仍是深色**（某些用户）：CSS 缓存问题——`header.php` 已加 `?v=<?= time() ?>`，但仍需用户 `Ctrl+F5`。也可考虑在 `header.php` 中明确写内联样式兜底
- [ ] **API Key 硬编码**：`config/ai.php` 中明文的 API Key 仍留在文件里

### 🔴 P0 — 必须先跑通（v3 新功能验证）
- [ ] 在 HeidiSQL 中执行新增 SQL（user_profile / knowledge_mastery / review_queue 建表 + 用户初始化：`INSERT IGNORE INTO user_profile(user_id) SELECT id FROM users;`）
- [ ] 验证 Agent 人格设置页面 `/pages/profile.php` 能否保存
- [ ] 验证心跳 `api/heartbeat.php` 是否能正常请求（看 dashboard 数据是否累加）
- [ ] 验证 dashboard 顶部 Agent 概览卡片的 AI 建议能否正常显示
- [ ] 验证写完笔记后 Agent 提示框（"提取关键词……3天后提醒复习"）是否能弹出
- [ ] 验证 `/pages/review.php` 复习评分功能（三个按钮是否工作，SM-2 间隔是否正确）
- [ ] 验证 `/pages/practice.php` 基于笔记出题功能（从 note_edit 点"练一练"）
- [ ] 验证 AI 题目生成页 quiz_generator.php 生成题目后能否跳转做题、记录查看、改名、删除

### 🟡 P1 — 体验完善
- [ ] **AI 对话流式输出**（SSE）：解决 10-30 秒等待问题，改成逐字输出
- [ ] **Notes 列表页加「练一练」按钮**：每张笔记卡片上直接跳转到 practice.php
- [ ] **通知公告展示**：公告已可正常展示在 dashboard 底部（已修复），确认学生端能看到
- [ ] **后台统计面板更新**：加上 user_profile / knowledge_mastery / review_queue 三张表的数据
- [ ] **暗色主题 alert 的 info 样式适配**：Agent feedback 卡片背景色需适配 data-theme="dark"
- [x] 暗色主题 alert 的 info 样式适配：Agent feedback 卡片背景色需适配 data-theme="dark"
- [ ] **所有列表加分页**（LIMIT + OFFSET）
- [ ] **笔记支持 Markdown + 代码高亮**
- [ ] **日间/夜间模式切换的图标切换**：当前只有一个月亮图标，白天时应该显示太阳图标

### 🟢 P2 — 产品升级
- [ ] 学习热力图（类似 GitHub 贡献图）
- [ ] 知识图谱可视化（关键词关联网络）
- [ ] 每周学习报告 AI 生成
- [ ] 学习小组功能（共享笔记、讨论）
- [ ] 错题拍照 OCR 识别
- [ ] 手机端响应式增强
- [ ] 管理端公告发布后，学生端能收到红点通知提示
