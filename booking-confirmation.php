<?php
/**
 * 预订确认页面
 */
$pageTitle = '预订确认';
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
               d.name as destination_name, d.country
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
    
} catch (PDOException $e) {
    setFlashMessage('error', '加载预订信息失败');
    redirect('my-bookings.php');
}
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="mb-3">预订提交成功！</h2>
                    <p class="text-muted mb-4">您的预订已成功提交，我们会尽快为您确认</p>
                    
                    <div class="bg-light rounded p-4 mb-4 text-start">
                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <small class="text-muted">预订编号</small>
                                <p class="fw-bold mb-0"><?php echo e($booking['booking_number']); ?></p>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-muted">预订状态</small>
                                <p class="mb-0">
                                    <span class="badge bg-warning">待确认</span>
                                </p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <small class="text-muted">套餐名称</small>
                                <p class="mb-0"><?php echo e($booking['package_title']); ?></p>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-muted">目的地</small>
                                <p class="mb-0"><?php echo e($booking['destination_name']); ?>, <?php echo e($booking['country']); ?></p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <small class="text-muted">入住日期</small>
                                <p class="mb-0"><?php echo formatDate($booking['check_in_date']); ?></p>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-muted">退房日期</small>
                                <p class="mb-0"><?php echo formatDate($booking['check_out_date']); ?></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <small class="text-muted">客人数</small>
                                <p class="mb-0"><?php echo $booking['guests']; ?>人</p>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-muted">订单总额</small>
                                <p class="fw-bold text-primary mb-0"><?php echo formatCurrency($booking['final_price']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="my-bookings.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-list me-2"></i>查看我的预订
                        </a>
                        <a href="index.php" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-home me-2"></i>返回首页
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 text-center">
                <p class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    如有疑问，请联系客服：400-888-8888
                </p>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
