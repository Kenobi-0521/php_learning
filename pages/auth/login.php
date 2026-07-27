<?php require_once __DIR__ . '/../../includes/bootstrap.php';
if (current_user()) redirect(current_user()['role']==='admin'?'admin/index.php':'pages/dashboard.php');
if (is_post()) { verify_csrf();
    $account=trim($_POST['account']??''); $password=$_POST['password']??'';
    $stmt=$pdo->prepare('SELECT * FROM users WHERE (username=? OR email=?) AND status=1 LIMIT 1'); $stmt->execute([$account,$account]); $user=$stmt->fetch();
    if ($user && password_verify($password,$user['password'])) { $_SESSION['user']=['id'=>$user['id'],'username'=>$user['username'],'email'=>$user['email'],'role'=>$user['role']]; redirect($user['role']==='admin'?'admin/index.php':'pages/dashboard.php'); }
    flash('error','账号或密码错误。');
}
$title='登录'; include __DIR__ . '/../../includes/header.php'; ?>
<div class="auth-wrap"><form class="auth-card glass" method="post"><?= csrf_field() ?><h2>欢迎回来</h2><p>默认管理员：admin / 123456</p>
<input name="account" placeholder="用户名或邮箱" required><input type="password" name="password" placeholder="密码" required>
<button class="btn full">登录</button><p class="muted">没有账号？<a href="<?= url('pages/auth/register.php') ?>">去注册</a></p></form></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
