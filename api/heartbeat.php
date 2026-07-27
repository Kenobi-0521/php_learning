<?php
/* ============================================================
   StudyMate AI — api/heartbeat.php v3
   学习时长追踪（每 30 秒发一次）
   ============================================================ */

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();

$service = new ProfileService($pdo);
$result  = $service->heartbeat(current_user()['id']);

json_response(['ok' => true] + $result);
