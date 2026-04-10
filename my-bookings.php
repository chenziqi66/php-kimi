<?php
/**
 * 我的预订页面
 */
$pageTitle = '我的预订';
require_once 'includes/header.php';
require_once 'config/database.php';
require_once 'includes/auth.php';

// 需要登录
requireLogin('login.php');

try {
    $db = getDB();
    
    // 获取用户的预订列表
    $stmt = $db->prepare("
        SELECT b.*, vp.title as package_title, vp.featured_image,
               d.name as destination_name, d.country
        FROM bookings b
        JOIN vacation_packages vp ON b.package_id = vp.id
        JOIN destinations d ON b.destination_id = d.id
        WHERE b.user_id = ?
        ORDER BY b.created_at DESC
    ");
    $stmt->execute([getCurrentUserId()]);
    $bookings = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $bookings = [];
}
?>

<main class="container py-5">
    <h2 class="section-title text-center mb-5">我的预订</h2>
    
    <?php if (!empty($bookings)): ?>
        <div class="row">
            <?php foreach ($bookings as $booking): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        <img src="assets/images/packages/<?php echo e($booking['featured_image'] ?: 'default-package.jpg'); ?>" 
                             class="card-img-top" style="height: 180px; object-fit: cover;"
                             alt="<?php echo e($booking['package_title']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo e($booking['package_title']); ?></h5>
                            <p class="text-muted mb-2">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                <?php echo e($booking['destination_name']); ?>, <?php echo e($booking['country']); ?>
                            </p>
                            <p class="mb-2">
                                <small>
                                    <i class="far fa-calendar me-1"></i>
                                    <?php echo formatDate($booking['check_in_date']); ?> - <?php echo formatDate($booking['check_out_date']); ?>
                                </small>
                            </p>
                            <p class="mb-2">
                                <small>
                                    <i class="fas fa-users me-1"></i>
                                    <?php echo $booking['guests']; ?>人
                                </small>
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="fw-bold text-primary"><?php echo formatCurrency($booking['final_price']); ?></span>
                                <span class="badge status-<?php echo $booking['status']; ?>">
                                    <?php 
                                    $statusLabels = [
                                        'pending' => '待确认',
                                        'confirmed' => '已确认',
                                        'cancelled' => '已取消',
                                        'completed' => '已完成',
                                        'refunded' => '已退款'
                                    ];
                                    echo $statusLabels[$booking['status']] ?? $booking['status'];
                                    ?>
                                </span>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">预订号: <?php echo e($booking['booking_number']); ?></small>
                            </div>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="booking-detail.php?id=<?php echo $booking['id']; ?>" class="btn btn-primary btn-sm w-100">
                                查看详情
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <h5>暂无预订</h5>
            <p>您还没有任何预订记录</p>
            <a href="packages.php" class="btn btn-primary mt-3">
                <i class="fas fa-search me-2"></i>浏览套餐
            </a>
        </div>
    <?php endif; ?>
</main>

<style>
.status-pending { background: #fff3cd; color: #856404; }
.status-confirmed { background: #d4edda; color: #155724; }
.status-cancelled { background: #f8d7da; color: #721c24; }
.status-completed { background: #cce5ff; color: #004085; }
.status-refunded { background: #e2e3e5; color: #383d41; }
</style>

<?php require_once 'includes/footer.php'; ?>
