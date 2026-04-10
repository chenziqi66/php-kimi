<?php
/**
 * 预订详情页面
 */
$pageTitle = '预订详情';
require_once 'includes/header.php';
require_once 'config/database.php';
require_once 'includes/auth.php';

// 需要登录
requireLogin('login.php');

// 获取预订ID
$bookingId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($bookingId <= 0) {
    setFlashMessage('error', '无效的预订ID');
    redirect('my-bookings.php');
}

try {
    $db = getDB();
    
    // 获取预订详情
    $stmt = $db->prepare("
        SELECT b.*, vp.title as package_title, vp.featured_image, vp.duration_days,
               vp.description as package_description, vp.accommodation_type,
               d.name as destination_name, d.country, d.city
        FROM bookings b
        JOIN vacation_packages vp ON b.package_id = vp.id
        JOIN destinations d ON b.destination_id = d.id
        WHERE b.id = ? AND b.user_id = ?
    ");
    $stmt->execute([$bookingId, getCurrentUserId()]);
    $booking = $stmt->fetch();
    
    if (!$booking) {
        setFlashMessage('error', '预订不存在');
        redirect('my-bookings.php');
    }
    
    $guestDetails = json_decode($booking['guest_details'] ?? '[]', true);
    
} catch (PDOException $e) {
    setFlashMessage('error', '加载预订信息失败');
    redirect('my-bookings.php');
}
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- 面包屑导航 -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">首页</a></li>
                    <li class="breadcrumb-item"><a href="my-bookings.php">我的预订</a></li>
                    <li class="breadcrumb-item active">预订详情</li>
                </ol>
            </nav>
            
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">预订详情</h5>
                        <span class="badge bg-light text-dark"><?php echo e($booking['booking_number']); ?></span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- 状态 -->
                    <div class="text-center mb-4">
                        <?php
                        $statusLabels = [
                            'pending' => ['label' => '待确认', 'class' => 'bg-warning'],
                            'confirmed' => ['label' => '已确认', 'class' => 'bg-success'],
                            'completed' => ['label' => '已完成', 'class' => 'bg-info'],
                            'cancelled' => ['label' => '已取消', 'class' => 'bg-danger'],
                            'refunded' => ['label' => '已退款', 'class' => 'bg-secondary']
                        ];
                        $statusInfo = $statusLabels[$booking['status']] ?? ['label' => $booking['status'], 'class' => 'bg-secondary'];
                        ?>
                        <span class="badge <?php echo $statusInfo['class']; ?> fs-6 px-4 py-2">
                            <?php echo $statusInfo['label']; ?>
                        </span>
                    </div>
                    
                    <!-- 套餐信息 -->
                    <div class="d-flex mb-4">
                        <img src="assets/images/packages/<?php echo e($booking['featured_image'] ?: 'default-package.jpg'); ?>" 
                             alt="" class="rounded" style="width: 120px; height: 90px; object-fit: cover;">
                        <div class="ms-3">
                            <h5><?php echo e($booking['package_title']); ?></h5>
                            <p class="text-muted mb-1">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                <?php echo e($booking['destination_name']); ?>, <?php echo e($booking['country']); ?>
                            </p>
                            <p class="text-muted mb-0">
                                <i class="fas fa-hotel me-1"></i>
                                <?php echo e($booking['accommodation_type']); ?>
                            </p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- 预订信息 -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>预订信息</h6>
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <td class="text-muted">预订编号</td>
                                    <td><?php echo e($booking['booking_number']); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">预订日期</td>
                                    <td><?php echo formatDateTime($booking['created_at']); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">入住日期</td>
                                    <td><?php echo formatDate($booking['check_in_date']); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">退房日期</td>
                                    <td><?php echo formatDate($booking['check_out_date']); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">行程天数</td>
                                    <td><?php echo $booking['duration_days']; ?>天</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">客人数</td>
                                    <td><?php echo $booking['guests']; ?>人</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>费用明细</h6>
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <td class="text-muted">订单总额</td>
                                    <td><?php echo formatCurrency($booking['total_price']); ?></td>
                                </tr>
                                <?php if ($booking['discount_amount'] > 0): ?>
                                <tr>
                                    <td class="text-muted">优惠金额</td>
                                    <td class="text-success">-<?php echo formatCurrency($booking['discount_amount']); ?></td>
                                </tr>
                                <?php endif; ?>
                                <tr class="fw-bold">
                                    <td>应付金额</td>
                                    <td class="text-primary"><?php echo formatCurrency($booking['final_price']); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">支付状态</td>
                                    <td>
                                        <?php
                                        $paymentLabels = [
                                            'pending' => '待支付',
                                            'paid' => '已支付',
                                            'partial' => '部分支付',
                                            'refunded' => '已退款',
                                            'failed' => '支付失败'
                                        ];
                                        echo $paymentLabels[$booking['payment_status']] ?? $booking['payment_status'];
                                        ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <?php if (!empty($booking['special_requests'])): ?>
                    <hr>
                    <div class="mb-4">
                        <h6>特殊要求</h6>
                        <p class="text-muted"><?php echo e($booking['special_requests']); ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($booking['notes'])): ?>
                    <hr>
                    <div class="mb-4">
                        <h6>管理员备注</h6>
                        <p class="text-muted"><?php echo e($booking['notes']); ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <hr>
                    
                    <!-- 操作按钮 -->
                    <div class="d-flex justify-content-between">
                        <a href="my-bookings.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>返回列表
                        </a>
                        <div>
                            <?php if ($booking['status'] === 'pending'): ?>
                                <a href="booking-cancel.php?id=<?php echo $booking['id']; ?>" 
                                   class="btn btn-danger"
                                   onclick="return confirm('确定要取消这个预订吗？')">
                                    <i class="fas fa-times me-2"></i>取消预订
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
