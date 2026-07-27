USE studymate_ai;
INSERT INTO users(username,email,password,role,status,created_at) VALUES
('admin','admin@example.com','$2y$12$47aA2lETNdFR8q1xMfNdcuaiIBnVRXFFQ5WAznJZLkgOJ.ldTus4i','admin',1,NOW()),
('student','student@example.com','$2y$12$47aA2lETNdFR8q1xMfNdcuaiIBnVRXFFQ5WAznJZLkgOJ.ldTus4i','user',1,NOW());

INSERT INTO subjects(user_id,name,color) VALUES
(NULL,'PHP','#7c3aed'),(NULL,'MySQL','#06b6d4'),(NULL,'英语','#22c55e'),(NULL,'高等数学','#f59e0b'),(NULL,'数据结构','#ef4444');

INSERT INTO announcements(title,content,status,created_at) VALUES
('欢迎使用 StudyMate AI','请先在 config/database.php 配置数据库，在 config/ai.php 填写 DeepSeek API Key。',1,NOW()),
('默认账号','管理员：admin / 123456；普通用户：student / 123456。',1,NOW());

INSERT INTO notes(user_id,subject_id,title,content,summary,created_at,updated_at) VALUES
(2,1,'PDO 数据库连接笔记','PDO 是 PHP 连接数据库的常用方式，可以配合预处理语句降低 SQL 注入风险。','PDO 核心：连接、预处理、执行、获取结果。',NOW(),NOW());

INSERT INTO wrong_questions(user_id,subject_id,title,question,answer,analysis,status,created_at,updated_at) VALUES
(2,2,'SQL 查询条件错误','查询 notes 表中 user_id=2 的所有笔记，应该怎么写？','SELECT * FROM notes WHERE user_id = 2;','WHERE 用来限制查询条件，字段名和值要匹配。','待复习',NOW(),NOW());

/* v3 新增 —— Agent 画像初始数据 */
INSERT INTO user_profile(user_id, total_study_minutes, streak_days, last_study_date) VALUES
(1,0,0,NULL),
(2,0,0,NULL);
