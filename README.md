# StudyMate AI

基于 PHP + MySQL + DeepSeek API 的智能学习与作业辅助平台。

## 安装步骤

1. 把整个 `studymate-ai` 文件夹放到小皮 phpStudyPro 的网站目录。
2. 创建数据库 `studymate_ai`，字符集选择 `utf8mb4`。
3. 在 HeidiSQL 中依次导入：
   - `database/schema.sql`
   - `database/seed.sql`
4. 修改 `config/database.php`：填写你的 MySQL 用户名、密码、端口。
5. 修改 `config/ai.php`：填写你的 DeepSeek API Key。
6. 浏览器访问你的站点，例如：`http://studymate.test`。

## 默认账号

- 管理员：admin / 123456
- 普通用户：student / 123456

## 注意

如果你使用 `http://localhost/studymate-ai` 子目录访问，请把 `config/app.php` 里的 `base_path` 改成 `/studymate-ai`。
