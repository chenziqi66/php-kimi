<?php
/**
 * 用户认证处理文件
 * 处理注册、登录、登出等操作
 */

// 防止重复引入
if (defined('AUTH_LOADED')) {
    return;
}
define('AUTH_LOADED', true);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

/**
 * 用户注册
 * @param array $data 用户数据
 * @return array [success, message, user_id]
 */
function registerUser(array $data): array {
    try {
        $db = getDB();

        // 验证必填字段
        $required = ['username', 'email', 'password', 'confirm_password'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['success' => false, 'message' => '请填写所有必填字段'];
            }
        }

        // 清理输入
        $username = sanitizeInput($data['username']);
        $email = sanitizeInput(strtolower($data['email']));
        $password = $data['password'];
        $confirmPassword = $data['confirm_password'];
        $firstName = sanitizeInput($data['first_name'] ?? '');
        $lastName = sanitizeInput($data['last_name'] ?? '');
        $phone = sanitizeInput($data['phone'] ?? '');

        // 验证用户名
        if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
            return ['success' => false, 'message' => '用户名必须是3-20个字符，只能包含字母、数字和下划线'];
        }

        // 验证邮箱
        if (!isValidEmail($email)) {
            return ['success' => false, 'message' => '请输入有效的电子邮箱地址'];
        }

        // 验证密码强度
        if (strlen($password) < 8) {
            return ['success' => false, 'message' => '密码长度至少为8个字符'];
        }
        if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            return ['success' => false, 'message' => '密码必须包含大小写字母和数字'];
        }

        // 验证密码确认
        if ($password !== $confirmPassword) {
            return ['success' => false, 'message' => '两次输入的密码不一致'];
        }

        // 检查用户名是否已存在
        $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => '该用户名已被注册'];
        }

        // 检查邮箱是否已存在
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => '该邮箱已被注册'];
        }

        // 密码哈希
        $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

        // 插入用户数据
        $stmt = $db->prepare("
            INSERT INTO users (username, email, password_hash, first_name, last_name, phone, status, email_verified)
            VALUES (?, ?, ?, ?, ?, ?, 'active', 0)
        ");
        
        $stmt->execute([$username, $email, $passwordHash, $firstName, $lastName, $phone]);
        $userId = (int)$db->lastInsertId();

        // 记录注册日志
        logError("新用户注册", ['user_id' => $userId, 'username' => $username, 'email' => $email]);

        return [
            'success' => true,
            'message' => '注册成功！请登录',
            'user_id' => $userId
        ];

    } catch (PDOException $e) {
        logError("注册失败", ['error' => $e->getMessage()]);
        return ['success' => false, 'message' => '注册失败，请稍后重试'];
    }
}

/**
 * 用户登录
 * @param string $email 邮箱或用户名
 * @param string $password 密码
 * @param bool $remember 是否记住我
 * @return array [success, message, user]
 */
function loginUser(string $email, string $password, bool $remember = false): array {
    try {
        $db = getDB();

        // 查找用户（支持邮箱或用户名登录）
        $stmt = $db->prepare("
            SELECT id, username, email, password_hash, first_name, last_name, role, status, email_verified, avatar
            FROM users 
            WHERE email = ? OR username = ?
        ");
        $stmt->execute([$email, $email]);
        $user = $stmt->fetch();

        // 验证用户存在
        if (!$user) {
            return ['success' => false, 'message' => '邮箱或密码错误'];
        }

        // 验证账户状态
        if ($user['status'] !== 'active') {
            if ($user['status'] === 'banned') {
                return ['success' => false, 'message' => '您的账户已被禁用，请联系客服'];
            }
            return ['success' => false, 'message' => '您的账户尚未激活'];
        }

        // 验证密码
        if (!password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'message' => '邮箱或密码错误'];
        }

        // 检查是否需要重新哈希密码（PHP建议）
        if (password_needs_rehash($user['password_hash'], PASSWORD_BCRYPT)) {
            $newHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $stmt->execute([$newHash, $user['id']]);
        }

        // 设置会话
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['avatar'] = $user['avatar'];

        // 更新最后登录时间
        $stmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);

        // 记住我功能
        if ($remember) {
            $token = generateRandomString(32);
            $expiry = date('Y-m-d H:i:s', strtotime('+30 days'));
            
            $stmt = $db->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
            $stmt->execute([$token, $user['id']]);
            
            // 设置Cookie（30天）
            setcookie('remember_token', $token, [
                'expires' => time() + 30 * 24 * 60 * 60,
                'path' => '/',
                'secure' => true,
                'httponly' => true,
                'samesite' => 'Strict'
            ]);
            setcookie('remember_user', $user['id'], [
                'expires' => time() + 30 * 24 * 60 * 60,
                'path' => '/',
                'secure' => true,
                'httponly' => true,
                'samesite' => 'Strict'
            ]);
        }

        // 记录登录日志
        logError("用户登录", ['user_id' => $user['id'], 'username' => $user['username']]);

        return [
            'success' => true,
            'message' => '登录成功',
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role'],
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name']
            ]
        ];

    } catch (PDOException $e) {
        logError("登录失败", ['error' => $e->getMessage()]);
        return ['success' => false, 'message' => '登录失败，请稍后重试'];
    }
}

/**
 * 用户登出
 */
function logoutUser(): void {
    // 清除记住我Cookie
    if (isset($_COOKIE['remember_token'])) {
        setcookie('remember_token', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => true,
            'httponly' => true,
            'samesite' => 'Strict'
        ]);
        setcookie('remember_user', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => true,
            'httponly' => true,
            'samesite' => 'Strict'
        ]);

        // 清除数据库中的token
        if (isset($_SESSION['user_id'])) {
            try {
                $db = getDB();
                $stmt = $db->prepare("UPDATE users SET remember_token = NULL WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
            } catch (PDOException $e) {
                logError("清除记住我token失败", ['error' => $e->getMessage()]);
            }
        }
    }

    // 清除会话
    session_destroy();
    $_SESSION = [];
}

/**
 * 检查并处理记住我Cookie
 */
function checkRememberMe(): void {
    if (!isLoggedIn() && isset($_COOKIE['remember_token']) && isset($_COOKIE['remember_user'])) {
        try {
            $db = getDB();
            $stmt = $db->prepare("
                SELECT id, username, email, first_name, last_name, role, status, avatar
                FROM users 
                WHERE id = ? AND remember_token = ? AND status = 'active'
            ");
            $stmt->execute([$_COOKIE['remember_user'], $_COOKIE['remember_token']]);
            $user = $stmt->fetch();

            if ($user) {
                // 恢复会话
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['avatar'] = $user['avatar'];

                // 更新token
                $newToken = generateRandomString(32);
                $stmt = $db->prepare("UPDATE users SET remember_token = ?, last_login = NOW() WHERE id = ?");
                $stmt->execute([$newToken, $user['id']]);

                setcookie('remember_token', $newToken, [
                    'expires' => time() + 30 * 24 * 60 * 60,
                    'path' => '/',
                    'secure' => true,
                    'httponly' => true,
                    'samesite' => 'Strict'
                ]);
            } else {
                // 无效的token，清除cookie
                setcookie('remember_token', '', ['expires' => time() - 3600, 'path' => '/']);
                setcookie('remember_user', '', ['expires' => time() - 3600, 'path' => '/']);
            }
        } catch (PDOException $e) {
            logError("记住我验证失败", ['error' => $e->getMessage()]);
        }
    }
}

/**
 * 更新用户资料
 * @param int $userId
 * @param array $data
 * @return array
 */
function updateUserProfile(int $userId, array $data): array {
    try {
        $db = getDB();

        $allowedFields = ['first_name', 'last_name', 'phone', 'avatar'];
        $updates = [];
        $params = [];

        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updates[] = "$field = ?";
                $params[] = sanitizeInput($data[$field]);
            }
        }

        if (empty($updates)) {
            return ['success' => false, 'message' => '没有要更新的数据'];
        }

        $params[] = $userId;
        $sql = "UPDATE users SET " . implode(', ', $updates) . ", updated_at = NOW() WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        // 更新会话数据
        if (isset($data['first_name'])) {
            $_SESSION['first_name'] = sanitizeInput($data['first_name']);
        }
        if (isset($data['last_name'])) {
            $_SESSION['last_name'] = sanitizeInput($data['last_name']);
        }
        if (isset($data['avatar'])) {
            $_SESSION['avatar'] = sanitizeInput($data['avatar']);
        }

        return ['success' => true, 'message' => '资料更新成功'];

    } catch (PDOException $e) {
        logError("更新用户资料失败", ['error' => $e->getMessage(), 'user_id' => $userId]);
        return ['success' => false, 'message' => '更新失败，请稍后重试'];
    }
}

/**
 * 修改密码
 * @param int $userId
 * @param string $currentPassword
 * @param string $newPassword
 * @return array
 */
function changePassword(int $userId, string $currentPassword, string $newPassword): array {
    try {
        $db = getDB();

        // 获取当前密码哈希
        $stmt = $db->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user) {
            return ['success' => false, 'message' => '用户不存在'];
        }

        // 验证当前密码
        if (!password_verify($currentPassword, $user['password_hash'])) {
            return ['success' => false, 'message' => '当前密码不正确'];
        }

        // 验证新密码强度
        if (strlen($newPassword) < 8) {
            return ['success' => false, 'message' => '新密码长度至少为8个字符'];
        }
        if (!preg_match('/[A-Z]/', $newPassword) || !preg_match('/[a-z]/', $newPassword) || !preg_match('/[0-9]/', $newPassword)) {
            return ['success' => false, 'message' => '新密码必须包含大小写字母和数字'];
        }

        // 更新密码
        $newHash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $stmt->execute([$newHash, $userId]);

        return ['success' => true, 'message' => '密码修改成功'];

    } catch (PDOException $e) {
        logError("修改密码失败", ['error' => $e->getMessage(), 'user_id' => $userId]);
        return ['success' => false, 'message' => '修改密码失败，请稍后重试'];
    }
}

/**
 * 获取用户资料
 * @param int $userId
 * @return array|null
 */
function getUserById(int $userId): ?array {
    try {
        $db = getDB();
        $stmt = $db->prepare("
            SELECT id, username, email, first_name, last_name, phone, avatar, role, status, 
                   created_at, last_login
            FROM users 
            WHERE id = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: null;
    } catch (PDOException $e) {
        logError("获取用户信息失败", ['error' => $e->getMessage(), 'user_id' => $userId]);
        return null;
    }
}

// 检查记住我
checkRememberMe();
