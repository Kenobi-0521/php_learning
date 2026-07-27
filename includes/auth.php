<?php
/* ============================================================
   StudyMate AI — auth.php v2
   认证相关函数（从 functions.php 拆出）
   ============================================================ */

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}

function require_login(): void
{
    if (!current_user()) {
        header('Location: ' . url('pages/auth/login.php'));
        exit;
    }
}

function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        exit('无权限访问后台。');
    }
}
