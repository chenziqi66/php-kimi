<?php
/**
 * 后台 - 预订详情
 */
$pageTitle = '预订详情';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../config/database.php';

requireAdmin('../index.php');

$bookingId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($bookingId <= 0) {
    setFlashMessage('error', '无效的预订ID');
    redirect('bookings.php');
}

try {
    $db = getDB();
    
    $stmt = $db->prepare("
        SELECT b.*, u.username, u.email, u.phone, u.first_name, u.last_name,
               vp.title as package_title, d.name as destination_name
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN vacation_packages vp ON b.package_id = vp.id
        JOIN destinations d ON b.destination_id = d.id
        WHERE b.id = ?
    ");
    $stmt->execute([$bookingId]);
    $booking = $stmt->fetch();
    
    if (!$booking) {
        setFlashMessage('error', '预订不存在');
        redirect('bookings.php');
    }
    
} catch (PDOException $e) {
    setFlashMessage('error', '加载预订信息失败');
    redirect('bookings.php');
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 admin-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">预订详情</h1>
                <a href="bookings.php" class="btn btn-outline-secondary">返回列表</a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <h5>预订编号: <?php echo e($booking['booking_number']); ?></h5>
                    <p>用户: <?php echo e($booking['username']); ?> (<?php echo e($booking['email']); ?>)</p>
                    <p>套餐: <?php echo e($booking['package_title']); ?></p>
                    <p>金额: <?php echo formatCurrency($booking['final_price']); ?></p>
                    <p>状态: <?php echo e($booking['status']); ?></p>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
