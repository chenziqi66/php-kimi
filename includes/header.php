<?php
/**
 * 页面头部模板
 */
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';

// 获取当前用户信息
$currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="梦想度假 - 您的专属度假套餐预订平台，提供全球精选度假套餐">
    <meta name="keywords" content="度假,旅游,套餐,预订,酒店,机票">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' - ' : ''; ?>梦想度假</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+SC:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- 自定义样式 -->
    <link href="assets/css/style.css" rel="stylesheet">
    
    <?php if (isset($extraCss)): ?>
        <?php echo $extraCss; ?>
    <?php endif; ?>
</head>
<body>
    <!-- 导航栏 -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-plane-departure me-2"></i>梦想度假
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>" href="index.php">
                            <i class="fas fa-home me-1"></i>首页
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'packages.php' ? 'active' : ''; ?>" href="packages.php">
                            <i class="fas fa-umbrella-beach me-1"></i>度假套餐
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'destinations.php' ? 'active' : ''; ?>" href="destinations.php">
                            <i class="fas fa-map-marker-alt me-1"></i>目的地
                        </a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'my-bookings.php' ? 'active' : ''; ?>" href="my-bookings.php">
                            <i class="fas fa-calendar-check me-1"></i>我的预订
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <img src="assets/images/avatars/<?php echo e($_SESSION['avatar'] ?? 'default-avatar.png'); ?>" 
                                     alt="头像" class="rounded-circle" width="30" height="30">
                                <span class="ms-2"><?php echo e($_SESSION['first_name'] ?: $_SESSION['username']); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i>个人中心</a></li>
                                <li><a class="dropdown-item" href="my-bookings.php"><i class="fas fa-calendar-check me-2"></i>我的预订</a></li>
                                <li><a class="dropdown-item" href="favorites.php"><i class="fas fa-heart me-2"></i>我的收藏</a></li>
                                <?php if (isAdmin()): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="admin/"><i class="fas fa-cog me-2"></i>管理后台</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>退出登录</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt me-1"></i>登录</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-light btn-sm text-primary ms-2 px-3" href="register.php">注册</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- 闪存消息 -->
    <div class="container mt-3">
        <?php echo displayFlashMessages(); ?>
    </div>
