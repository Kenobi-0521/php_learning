<?php
/* ============================================================
   StudyMate AI — UserService v2
   用户注册、登录、资料管理
   ============================================================ */

class UserService
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** 注册新用户 */
    public function register(string $username, string $email, string $password): array
    {
        if ($username === '' || $email === '' || strlen($password) < 6) {
            return ['ok' => false, 'error' => '请填写完整信息，密码至少 6 位。'];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO users(username, email, password, role, status, created_at) VALUES(?,?,?,"user",1,NOW())'
            );
            $stmt->execute([$username, $email, $hash]);
            return ['ok' => true, 'id' => $this->pdo->lastInsertId()];
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                return ['ok' => false, 'error' => '注册失败：用户名或邮箱可能已存在。'];
            }
            return ['ok' => false, 'error' => '注册失败，请稍后重试。'];
        }
    }

    /** 登录 */
    public function login(string $account, string $password): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM users WHERE (username = ? OR email = ?) AND status = 1 LIMIT 1'
        );
        $stmt->execute([$account, $account]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id'       => $user['id'],
                'username' => $user['username'],
                'email'    => $user['email'],
                'role'     => $user['role'],
            ];
            return $_SESSION['user'];
        }
        return null;
    }

    /** 更新个人资料 */
    public function updateProfile(int $userId, string $username, string $bio): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE users SET username = ?, bio = ?, updated_at = NOW() WHERE id = ?'
        );
        $stmt->execute([$username, $bio, $userId]);
        $_SESSION['user']['username'] = $username;
    }

    /** 获取用户信息 */
    public function getById(int $userId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: null;
    }

    /** 管理员：切换用户状态 */
    public function toggleStatus(int $userId, int $operatorId): void
    {
        if ($userId === $operatorId) return; // 不能操作自己
        $user = $this->getById($userId);
        if (!$user) return;
        $newStatus = $user['status'] ? 0 : 1;
        $this->pdo->prepare('UPDATE users SET status = ? WHERE id = ?')->execute([$newStatus, $userId]);
    }

    /** 管理员：删除用户 */
    public function deleteUser(int $userId, int $operatorId): bool
    {
        if ($userId === $operatorId) return false; // 不能删除自己
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        return $stmt->rowCount() > 0;
    }

    /** 管理员：获取全部用户 */
    public function listAll(): array
    {
        return $this->pdo->query('SELECT * FROM users ORDER BY id DESC')->fetchAll();
    }

    /** 统计系统数据 */
    public function getStats(): array
    {
        $tables = ['users' => '用户', 'notes' => '笔记', 'wrong_questions' => '错题', 'study_plans' => '计划', 'ai_chats' => 'AI 会话'];
        $stats = [];
        foreach ($tables as $t => $label) {
            $stats[$label] = $this->pdo->query("SELECT COUNT(*) c FROM $t")->fetch()['c'];
        }
        return $stats;
    }
}
