<?php

/* ============================================================
   StudyMate AI — functions.php v2
   全局工具函数（认证函数已拆至 auth.php）
   ============================================================ */

/* ── 应用配置 ── */
function app_config(): array
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../config/app.php';
        date_default_timezone_set($config['timezone'] ?? 'Asia/Shanghai');
    }
    return $config;
}

function base_path(): string
{
    return rtrim(app_config()['base_path'] ?? '', '/');
}

function url(string $path = ''): string
{
    $path = '/' . ltrim($path, '/');
    return base_path() . ($path === '/' ? '/' : $path);
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/* ── 输出转义 ── */
function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/* ── 请求判断 ── */
function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/* ── CSRF 保护 ── */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    if (!is_post()) return;

    $token = $_POST['csrf_token'] ?? '';

    if ($token === '' || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('CSRF 校验失败，请返回重试。');
    }
}

/* ── Flash 消息 ── */
function flash(string $key, ?string $value = null): ?string
{
    if ($value !== null) {
        $_SESSION['flash'][$key] = $value;
        return null;
    }
    $v = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $v;
}

/* ── 文本工具 ── */
function short_text(string $text, int $len = 120): string
{
    $text = trim(strip_tags($text));
    return mb_strlen($text) > $len ? mb_substr($text, 0, $len) . '...' : $text;
}

/* ── JSON 响应 ── */
function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/* ── 科目 ── */
function get_subjects(PDO $pdo, ?int $userId = null): array
{
    $stmt = $pdo->prepare('SELECT * FROM subjects WHERE user_id IS NULL OR user_id = ? ORDER BY id ASC');
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

/* ── 知识库 ── */
function save_knowledge(PDO $pdo, int $userId, string $sourceType, ?int $sourceId, string $title, string $content): void
{
    $stmt = $pdo->prepare(
        'INSERT INTO knowledge_items(user_id, source_type, source_id, title, content, created_at) VALUES(?,?,?,?,?,NOW())'
    );
    $stmt->execute([$userId, $sourceType, $sourceId, $title, $content]);
}

/* ── 加载认证模块 ── */
require_once __DIR__ . '/auth.php';
