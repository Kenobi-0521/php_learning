<?php
/* ============================================================
   StudyMate AI — api/plan_save.php v2
   保存学习计划（AJAX）
   ============================================================ */

require_once __DIR__ . '/../includes/bootstrap.php';
require_login();
verify_csrf();

$service    = new StudyPlanService($pdo);
$uid        = current_user()['id'];
$title      = trim($_POST['title'] ?? '');
$targetDate = $_POST['target_date'] ?: null;
$subjectId  = $_POST['subject_id'] ?: null;
$aiPlan     = '';

// 如果有 AI 生成计划的需求
if (($_POST['action'] ?? '') === 'ai') {
    $ai     = new AIService();
    $aiPlan = $ai->generatePlan($title, $targetDate);
}

if ($title === '') {
    json_response(['ok' => false, 'error' => '标题不能为空'], 400);
}

try {
    $planId = $service->create($uid, $title, $targetDate, $subjectId ? (int)$subjectId : null, $aiPlan);
    json_response(['ok' => true, 'id' => $planId, 'ai_plan' => $aiPlan]);
} catch (Exception $e) {
    json_response(['ok' => false, 'error' => '创建失败：' . $e->getMessage()], 500);
}
