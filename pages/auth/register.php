<?php require_once __DIR__ . '/../../includes/bootstrap.php';
if (current_user()) redirect('pages/dashboard.php');
if (is_post()) { verify_csrf();
    $username=trim($_POST['username']??''); $email=trim($_POST['email']??''); $password=$_POST['password']??'';
    if ($username===''||$email===''||strlen($password)<6) flash('error','请填写完整信息，密码至少 6 位。');
    else {
        try { $stmt=$pdo->prepare('INSERT INTO users(username,email,password,role,status,created_at) VALUES(?,?,?,"user",1,NOW())'); $stmt->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT)]); flash('success','注册成功，请登录。'); redirect('pages/auth/login.php'); }
        catch(PDOException $e){ flash('error','注册失败：用户名或邮箱可能已存在。'); }
    }
}
$title='注册'; include __DIR__ . '/../../includes/header.php'; ?>
<div class="auth-wrap"><form class="auth-card glass" method="post"><?= csrf_field() ?><h2>创建账号</h2><p>开始使用 StudyMate AI</p>
<input name="username" placeholder="用户名" required><input type="email" name="email" placeholder="邮箱" required><input type="password" name="password" placeholder="密码至少 6 位" required>
<button class="btn full">注册</button><p class="muted">已有账号？<a href="<?= url('pages/auth/login.php') ?>">去登录</a></p></form></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
