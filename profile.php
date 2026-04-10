<?php
/**
 * 个人中心页面
 */
$pageTitle = '个人中心';
require_once 'includes/header.php';
require_once 'config/database.php';
require_once 'includes/auth.php';

// 需要登录
requireLogin('login.php');

$user = getUserById(getCurrentUserId());
$error = '';
$success = '';

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = '安全验证失败';
    } else {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'update_profile') {
            // 更新资料
            $data = [
                'first_name' => $_POST['first_name'] ?? '',
                'last_name' => $_POST['last_name'] ?? '',
                'phone' => $_POST['phone'] ?? ''
            ];
            
            $result = updateUserProfile(getCurrentUserId(), $data);
            if ($result['success']) {
                $success = $result['message'];
                $user = getUserById(getCurrentUserId()); // 刷新数据
            } else {
                $error = $result['message'];
            }
        } elseif ($action === 'change_password') {
            // 修改密码
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            if ($newPassword !== $confirmPassword) {
                $error = '两次输入的新密码不一致';
            } else {
                $result = changePassword(getCurrentUserId(), $currentPassword, $newPassword);
                if ($result['success']) {
                    $success = $result['message'];
                } else {
                    $error = $result['message'];
                }
            }
        }
    }
}

$csrfToken = generateCSRFToken();
?>

<main class="container py-5">
    <div class="row">
        <!-- 侧边栏 -->
        <div class="col-lg-3 mb-4">
            <div class="profile-sidebar">
                <div class="text-center mb-4">
                    <img src="assets/images/avatars/<?php echo e($user['avatar'] ?: 'default-avatar.png'); ?>" 
                         alt="头像" class="rounded-circle mb-3" width="100" height="100">
                    <h5><?php echo e($user['username']); ?></h5>
                    <p class="text-muted mb-0"><?php echo e($user['email']); ?></p>
                </div>
                <nav class="nav flex-column profile-menu">
                    <a class="nav-link active" href="profile.php">
                        <i class="fas fa-user"></i>个人资料
                    </a>
                    <a class="nav-link" href="my-bookings.php">
                        <i class="fas fa-calendar-check"></i>我的预订
                    </a>
                    <a class="nav-link" href="favorites.php">
                        <i class="fas fa-heart"></i>我的收藏
                    </a>
                    <a class="nav-link" href="logout.php">
                        <i class="fas fa-sign-out-alt"></i>退出登录
                    </a>
                </nav>
            </div>
        </div>
        
        <!-- 主内容区 -->
        <div class="col-lg-9">
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i><?php echo e($success); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo e($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <!-- 个人资料 -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>个人资料</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        <input type="hidden" name="action" value="update_profile">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">用户名</label>
                                <input type="text" class="form-control" value="<?php echo e($user['username']); ?>" readonly>
                                <div class="form-text">用户名不可修改</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">电子邮箱</label>
                                <input type="email" class="form-control" value="<?php echo e($user['email']); ?>" readonly>
                                <div class="form-text">邮箱不可修改</div>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">名字</label>
                                <input type="text" class="form-control" name="first_name" 
                                       value="<?php echo e($user['first_name']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">姓氏</label>
                                <input type="text" class="form-control" name="last_name" 
                                       value="<?php echo e($user['last_name']); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">手机号码</label>
                            <input type="tel" class="form-control" name="phone" 
                                   value="<?php echo e($user['phone']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">注册时间</label>
                            <input type="text" class="form-control" 
                                   value="<?php echo formatDateTime($user['created_at']); ?>" readonly>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>保存修改
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- 修改密码 -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-lock me-2"></i>修改密码</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        <input type="hidden" name="action" value="change_password">
                        
                        <div class="mb-3">
                            <label class="form-label">当前密码</label>
                            <input type="password" class="form-control" name="current_password" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">新密码</label>
                            <input type="password" class="form-control" name="new_password" required
                                   minlength="8" placeholder="至少8位，包含大小写字母和数字">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">确认新密码</label>
                            <input type="password" class="form-control" name="confirm_password" required>
                        </div>
                        
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-key me-2"></i>修改密码
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
