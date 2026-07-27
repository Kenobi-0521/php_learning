<?php
/* ============================================================
   StudyMate AI — AIService v2
   封装 AI 客户端，提供统一 prompt 模板
   ============================================================ */

require_once __DIR__ . '/../includes/ai_client.php';

class AIService
{
    /** 通用 AI 对话 */
    public function chat(array $messages, array $options = []): array
    {
        return ai_chat($messages, $options);
    }

    /** 生成笔记总结 */
    public function summarizeNote(string $content): string
    {
        $result = ai_chat([
            ['role' => 'system', 'content' => ai_system_prompt()],
            ['role' => 'user', 'content' => "请总结下面学习笔记，输出：核心概念、重点、复习建议。\n" . $content],
        ]);
        return $result['ok'] ? $result['content'] : '';
    }

    /** 生成错题解析 */
    public function explainWrongQuestion(string $question, string $answer): string
    {
        $result = ai_chat([
            ['role' => 'system', 'content' => ai_system_prompt()],
            ['role' => 'user', 'content' => "请解析这道错题，包含解题思路、易错点、同类题方法。\n题目：" . $question . "\n我的答案/正确答案：" . $answer],
        ]);
        return $result['ok'] ? $result['content'] : '';
    }

    /** 生成学习计划 */
    public function generatePlan(string $goal, ?string $targetDate): string
    {
        $prompt = "请为这个学习目标生成清晰可执行的学习计划，包含阶段、每日任务、复习建议。\n目标：" . $goal;
        if ($targetDate) {
            $prompt .= "\n截止日期：" . $targetDate;
        }
        $result = ai_chat([
            ['role' => 'system', 'content' => ai_system_prompt()],
            ['role' => 'user', 'content' => $prompt],
        ]);
        return $result['ok'] ? $result['content'] : '';
    }

    /** 生成练习题 */
    public function generateQuiz(string $subject, string $difficulty, int $count): string
    {
        $result = ai_chat([
            ['role' => 'system', 'content' => ai_system_prompt()],
            ['role' => 'user', 'content' => "请生成 {$count} 道{$difficulty}难度的{$subject}练习题。输出格式必须清晰：题目、答案、解析。可以包含选择题和简答题。"],
        ]);
        return $result['ok'] ? $result['content'] : '';
    }

    /** v3：根据笔记内容生成结构化练习题 */
    public function generateQuizFromNote(string $noteTitle, string $noteContent, int $count = 3): array
    {
        $prompt = <<<PROMPT
你是一个出题专家。请根据以下学习笔记的内容，生成 {$count} 道练习题。

笔记标题：{$noteTitle}
笔记内容：{$noteContent}

请严格按照以下 JSON 格式输出（不要输出其他内容）：

```json
[
  {
    "question": "题目内容",
    "type": "选择题",
    "options": ["选项A", "选项B", "选项C", "选项D"],
    "answer": "正确选项的完整文本",
    "explanation": "题目解析，解释为什么选这个"
  }
]
```

如果是简答题，type 填"简答题"，options 留空数组 []。
PROMPT;

        $result = ai_chat([
            ['role' => 'system', 'content' => '你是一个出题专家。只输出 JSON，不要输出其他内容。'],
            ['role' => 'user', 'content' => $prompt],
        ]);

        if (!$result['ok']) {
            return [];
        }

        // 提取 JSON（可能包裹在 ```json 代码块中）
        $raw = $result['content'];
        $raw = preg_replace('/^```(?:json)?\s*/i', '', trim($raw));
        $raw = preg_replace('/\s*```$/', '', $raw);

        $parsed = json_decode($raw, true);
        return is_array($parsed) ? $parsed : [];
    }

    /** v3：提取笔记关键词 */
    public function extractKeywords(string $content, int $maxCount = 3): array
    {
        $result = ai_chat([
            ['role' => 'system', 'content' => '你是一个知识提取器。只输出 JSON 数组，不要输出其他内容。'],
            ['role' => 'user', 'content' => "从以下学习笔记中提取 {$maxCount} 个最核心的技术关键词（如\"PDO\"、\"预处理语句\"、\"SQL注入\"）。输出 JSON 数组：\n\n" . $content],
        ]);

        if (!$result['ok']) return [];

        $raw = trim($result['content']);
        $parsed = json_decode($raw, true);
        return is_array($parsed) ? array_slice($parsed, 0, $maxCount) : [];
    }

    /** v3：根据用户画像生成 Agent 今日建议 */
    public function generateDailyTip(array $overview, string $personality): string
    {
        $prompt = "用户画像：连续学习 {$overview['profile']['streak_days']} 天，累计 {$overview['profile']['total_study_minutes']} 分钟。";
        $prompt .= " 过期错题 {$overview['stale_wrong']} 道，待复习 {$overview['review_count']} 项。";
        if (!empty($overview['plans'])) {
            $plan = $overview['plans'][0];
            $prompt .= " 最紧急计划：「{$plan['title']}」进度 {$plan['progress']}%。";
        }

        $personaMap = [
            'tutor'       => '你是专业耐心的家教老师。请给一条 30 字以内的今日学习建议，温和、引导性。',
            'study_buddy' => '你是学霸同桌。请给一条 30 字以内的今日学习建议，轻松、带点调侃。',
            'coach'       => '你是严格训练教官。请给一条 30 字以内的今日学习建议，直接、高效。',
        ];

        $personaPrompt = $personaMap[$personality] ?? $personaMap['tutor'];

        $result = ai_chat([
            ['role' => 'system', 'content' => $personaPrompt],
            ['role' => 'user', 'content' => $prompt . "\n\n请根据以上数据，给出一条今日学习建议（纯文本，不超过30字）。"],
        ]);

        return $result['ok'] ? trim($result['content']) : '';
    }
}
