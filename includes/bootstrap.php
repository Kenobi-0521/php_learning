<?php
/* ============================================================
   StudyMate AI — bootstrap.php v2
   统一入口：Session、工具函数、数据库、Service 自动加载
   ============================================================ */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

/* ── Service 自动加载 ── */
spl_autoload_register(function (string $class) {
    $file = __DIR__ . '/../services/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});
