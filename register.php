<?php
/**
 * 用户注册页面
 */
$pageTitle = '用户注册';
require_once 'includes/functions.php';
require_once 'includes/auth.php';

// 如果已登录，重定向到首页
if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
$success = '';

// 处理注册表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 验证CSRF令牌
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = '安全验证失败，请刷新页面重试';
    } else {
        $data = [
            'username' => $_POST['username'] ?? '',
            'email' => $_POST['email'] ?? '',
            'password' => $_POST['password'] ?? '',
            'confirm_password' => $_POST['confirm_password'] ?? '',
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'phone' => $_POST['phone'] ?? ''
        ];

        $result = registerUser($data);
        
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}

$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> - 梦想度假</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card" style="max-width: 500px;">
            <div class="card-header">
                <h4><i class="fas fa-plane-departure me-2"></i>梦想度假</h4>
                <p class="mb-0 mt-2 opacity-75">创建新账户</p>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i><?php echo e($success); ?>
                        <hr>
                        <a href="login.php" class="btn btn-success btn-sm">立即登录</a>
                    </div>
                <?php else: ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo e($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" novalidate id="registerForm">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">名字</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" 
                                       placeholder="您的名字" value="<?php echo e($_POST['first_name'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">姓氏</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" 
                                       placeholder="您的姓氏" value="<?php echo e($_POST['last_name'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">用户名 <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="username" name="username" 
                                       placeholder="3-20个字符，字母数字下划线" required autofocus
                                       value="<?php echo e($_POST['username'] ?? ''); ?>">
                            </div>
                            <div class="form-text">用户名只能包含字母、数字和下划线</div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">电子邮箱 <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" 
                                       placeholder="your@email.com" required
                                       value="<?php echo e($_POST['email'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">手机号码</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       placeholder="您的手机号码" value="<?php echo e($_POST['phone'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">密码 <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="至少8位，包含大小写字母和数字" required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">
                                <small id="passwordHelp">
                                    <i class="fas fa-info-circle"></i> 
                                    密码必须包含至少8个字符，包括大小写字母和数字
                                </small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">确认密码 <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                       placeholder="再次输入密码" required>
                            </div>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="agree" name="agree" required>
                            <label class="form-check-label" for="agree">
                                我已阅读并同意 <a href="terms.php" target="_blank">服务条款</a> 和 <a href="privacy.php" target="_blank">隐私政策</a>
                            </label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>注册
                            </button>
                        </div>
                    </form>

                    <div class="social-login text-center">
                        <p class="text-muted mb-3">已有账户？</p>
                        <a href="login.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-sign-in-alt me-2"></i>立即登录
                        </a>
                    </div>

                    <div class="text-center mt-4">
                        <a href="index.php" class="text-decoration-none text-muted">
                            <i class="fas fa-arrow-left me-1"></i>返回首页
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // 密码显示/隐藏切换
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });

        // 实时密码强度检查
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const helpText = document.getElementById('passwordHelp');
            
            let strength = 0;
            if (password.length >= 8) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            
            if (strength === 4) {
                helpText.innerHTML = '<i class="fas fa-check-circle text-success"></i> 密码强度：强';
            } else if (strength >= 2) {
                helpText.innerHTML = '<i class="fas fa-exclamation-circle text-warning"></i> 密码强度：中';
            } else {
                helpText.innerHTML = '<i class="fas fa-info-circle"></i> 密码必须包含至少8个字符，包括大小写字母和数字';
            }
        });

        // 表单验证
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const agree = document.getElementById('agree').checked;

            if (!username || !email || !password || !confirmPassword) {
                e.preventDefault();
                alert('请填写所有必填字段');
                return;
            }

            if (!/^[a-zA-Z0-9_]{3,20}$/.test(username)) {
                e.preventDefault();
                alert('用户名必须是3-20个字符，只能包含字母、数字和下划线');
                return;
            }

            if (password.length < 8) {
                e.preventDefault();
                alert('密码长度至少为8个字符');
                return;
            }

            if (!/[A-Z]/.test(password) || !/[a-z]/.test(password) || !/[0-9]/.test(password)) {
                e.preventDefault();
                alert('密码必须包含大小写字母和数字');
                return;
            }

            if (password !== confirmPassword) {
                e.preventDefault();
                alert('两次输入的密码不一致');
                return;
            }

            if (!agree) {
                e.preventDefault();
                alert('请阅读并同意服务条款和隐私政策');
                return;
            }
        });
    </script>
</body>
</html>
