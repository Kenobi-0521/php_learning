<?php
function ai_is_configured(): bool {
    $cfg = require __DIR__ . '/../config/ai.php';

    return !empty($cfg['enabled'])
        && !empty($cfg['api_key'])
        && $cfg['api_key'] !== '在这里填写你的DeepSeek API Key'
        && $cfg['api_key'] !== '这里填写你的 DeepSeek API Key'
        && $cfg['api_key'] !== '你的 DeepSeek API Key';
}

function ai_chat(array $messages, array $options = []): array {
    $cfg = require __DIR__ . '/../config/ai.php';

    if (!ai_is_configured()) {
        return [
            'ok' => false,
            'error' => 'AI 功能未配置：请在 config/ai.php 中填写 DeepSeek API Key。'
        ];
    }

    $payload = [
        'model' => $options['model'] ?? $cfg['model'],
        'messages' => $messages,
        'temperature' => $options['temperature'] ?? $cfg['temperature'],
        'max_tokens' => $options['max_tokens'] ?? $cfg['max_tokens'],
        'stream' => false,
    ];

    $ch = curl_init($cfg['endpoint']);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $cfg['api_key'],
        ],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
        CURLOPT_TIMEOUT => 60,

        /* ── SSL 证书验证 ──
           本地开发环境（phpStudy / 127.0.0.1）可设为 false / 0 以绕过自签名证书问题。
           部署到正式服务器时请改为：
             CURLOPT_SSL_VERIFYPEER => true,
             CURLOPT_SSL_VERIFYHOST => 2, */
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
    ]);

    $raw = curl_exec($ch);
    $errno = curl_errno($ch);
    $err = curl_error($ch);
    $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($errno) {
        return [
            'ok' => false,
            'error' => 'cURL 错误：' . $err
        ];
    }

    $json = json_decode($raw, true);

    if ($json === null && json_last_error() !== JSON_ERROR_NONE) {
        return [
            'ok' => false,
            'error' => 'DeepSeek API 返回内容解析失败：' . json_last_error_msg() . '。原始返回：' . $raw
        ];
    }

    if ($http < 200 || $http >= 300) {
        $msg = $json['error']['message'] ?? $raw;

        return [
            'ok' => false,
            'error' => 'DeepSeek API 请求失败：HTTP ' . $http . '，' . $msg
        ];
    }

    $content = $json['choices'][0]['message']['content'] ?? '';

    if ($content === '') {
        return [
            'ok' => false,
            'error' => 'DeepSeek API 返回成功，但没有获取到回复内容。'
        ];
    }

    return [
        'ok' => true,
        'content' => $content,
        'raw' => $json
    ];
}

function ai_system_prompt(): string {
    return '你是 StudyMate AI 学习助手。回答时结构清晰、适合学生理解。遇到作业题只给思路、步骤和关键点，不直接鼓励抄袭。';
}