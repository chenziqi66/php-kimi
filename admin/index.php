<?php
/**
 * 后台管理首页
 */
$pageTitle = '管理后台';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../config/database.php';

// 验证管理员权限
requireAdmin('../index.php');

try {
    $db = getDB();
    
    // 获取统计数据
    $stats = [];
    
    // 用户总数
    $stmt = $db->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
    $stats['total_users'] = (int)$stmt->fetchColumn();
    
    // 今日新用户
    $stmt = $db->query("SELECT COUNT(*) FROM users WHERE role = 'user' AND DATE(created_at) = CURDATE()");
    $stats['new_users_today'] = (int)$stmt->fetchColumn();
    
    // 套餐总数
    $stmt = $db->query("SELECT COUNT(*) FROM vacation_packages");
    $stats['total_packages'] = (int)$stmt->fetchColumn();
    
    // 活跃套餐
    $stmt = $db->query("SELECT COUNT(*) FROM vacation_packages WHERE status = 'active'");
    $stats['active_packages'] = (int)$stmt->fetchColumn();
    
    // 预订总数
    $stmt = $db->query("SELECT COUNT(*) FROM bookings");
    $stats['total_bookings'] = (int)$stmt->fetchColumn();
    
    // 待处理预订
    $stmt = $db->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'");
    $stats['pending_bookings'] = (int)$stmt->fetchColumn();
    
    // 本月预订数
    $stmt = $db->query("SELECT COUNT(*) FROM bookings WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())");
    $stats['monthly_bookings'] = (int)$stmt->fetchColumn();
    
    // 本月收入
    $stmt = $db->query("SELECT COALESCE(SUM(final_price), 0) FROM bookings WHERE status IN ('confirmed', 'completed') AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())");
    $stats['monthly_revenue'] = (float)$stmt->fetchColumn();
    
    // 待审核评价
    $stmt = $db->query("SELECT COUNT(*) FROM reviews WHERE status = 'pending'");
    $stats['pending_reviews'] = (int)$stmt->fetchColumn();
    
    // 最近预订
    $stmt = $db->query("
        SELECT b.*, u.username, u.email, vp.title as package_title
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN vacation_packages vp ON b.package_id = vp.id
        ORDER BY b.created_at DESC
        LIMIT 5
    ");
    $recentBookings = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $stats = [
        'total_users' => 0, 'new_users_today' => 0,
        'total_packages' => 0, 'active_packages' => 0,
        'total_bookings' => 0, 'pending_bookings' => 0,
        'monthly_bookings' => 0, 'monthly_revenue' => 0,
        'pending_reviews' => 0
    ];
    $recentBookings = [];
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 admin-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><i class="fas fa-tachometer-alt me-2"></i>管理后台</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <span class="text-muted"><?php echo date('Y年m月d日 l'); ?></span>
                </div>
            </div>
            
            <!-- 统计卡片 -->
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="stats-card primary">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="stats-value"><?php echo number_format($stats['total_users']); ?></div>
                                <div class="stats-label">总用户数</div>
                            </div>
                            <div class="stats-icon"><i class="fas fa-users"></i></div>
                        </div>
                        <div class="mt-2">
                            <small>今日新增: +<?php echo $stats['new_users_today']; ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stats-card success">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="stats-value"><?php echo number_format($stats['total_packages']); ?></div>
                                <div class="stats-label">套餐总数</div>
                            </div>
                            <div class="stats-icon"><i class="fas fa-umbrella-beach"></i></div>
                        </div>
                        <div class="mt-2">
                            <small>在售: <?php echo $stats['active_packages']; ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stats-card warning">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="stats-value"><?php echo number_format($stats['total_bookings']); ?></div>
                                <div class="stats-label">预订总数</div>
                            </div>
                            <div class="stats-icon"><i class="fas fa-calendar-check"></i></div>
                        </div>
                        <div class="mt-2">
                            <small>待处理: <?php echo $stats['pending_bookings']; ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stats-card danger">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="stats-value"><?php echo formatCurrency($stats['monthly_revenue']); ?></div>
                                <div class="stats-label">本月收入</div>
                            </div>
                            <div class="stats-icon"><i class="fas fa-yen-sign"></i></div>
                        </div>
                        <div class="mt-2">
                            <small>本月订单: <?php echo $stats['monthly_bookings']; ?></small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 快捷操作 -->
            <div class="row mt-4">
                <div class="col-md-8">
                    <div class="admin-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-calendar-check me-2"></i>最近预订</span>
                            <a href="bookings.php" class="btn btn-sm btn-primary">查看全部</a>
                        </div>
                        <div class="card-body p-0">
                            <?php if (!empty($recentBookings)): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>预订编号</th>
                                                <th>用户</th>
                                                <th>套餐</th>
                                                <th>金额</th>
                                                <th>状态</th>
                                                <th>时间</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recentBookings as $booking): ?>
                                                <tr>
                                                    <td><a href="booking-detail.php?id=<?php echo $booking['id']; ?>"><?php echo e($booking['booking_number']); ?></a></td>
                                                    <td><?php echo e($booking['username']); ?></td>
                                                    <td><?php echo e(truncateText($booking['package_title'], 20)); ?></td>
                                                    <td><?php echo formatCurrency($booking['final_price']); ?></td>
                                                    <td>
                                                        <?php
                                                        $statusLabels = [
                                                            'pending' => ['label' => '待确认', 'class' => 'bg-warning'],
                                                            'confirmed' => ['label' => '已确认', 'class' => 'bg-success'],
                                                            'completed' => ['label' => '已完成', 'class' => 'bg-info'],
                                                            'cancelled' => ['label' => '已取消', 'class' => 'bg-danger']
                                                        ];
                                                        $statusInfo = $statusLabels[$booking['status']] ?? ['label' => $booking['status'], 'class' => 'bg-secondary'];
                                                        ?>
                                                        <span class="badge <?php echo $statusInfo['class']; ?>"><?php echo $statusInfo['label']; ?></span>
                                                    </td>
                                                    <td><?php echo formatDateTime($booking['created_at']); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p class="text-center text-muted py-4">暂无预订数据</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="admin-card">
                        <div class="card-header">
                            <span><i class="fas fa-bolt me-2"></i>快捷操作</span>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="bookings.php" class="btn btn-outline-primary">
                                    <i class="fas fa-calendar-check me-2"></i>管理预订
                                    <?php if ($stats['pending_bookings'] > 0): ?>
                                        <span class="badge bg-danger ms-2"><?php echo $stats['pending_bookings']; ?></span>
                                    <?php endif; ?>
                                </a>
                                <a href="packages.php" class="btn btn-outline-primary">
                                    <i class="fas fa-umbrella-beach me-2"></i>管理套餐
                                </a>
                                <a href="users.php" class="btn btn-outline-primary">
                                    <i class="fas fa-users me-2"></i>管理用户
                                </a>
                                <a href="reviews.php" class="btn btn-outline-primary">
                                    <i class="fas fa-comments me-2"></i>审核评价
                                    <?php if ($stats['pending_reviews'] > 0): ?>
                                        <span class="badge bg-warning text-dark ms-2"><?php echo $stats['pending_reviews']; ?></span>
                                    <?php endif; ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
