<?php
/**
 * 后台 - 预订管理
 */
$pageTitle = '预订管理';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../config/database.php';

// 验证管理员权限
requireAdmin('../index.php');

try {
    $db = getDB();
    
    // 获取筛选参数
    $status = $_GET['status'] ?? '';
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $perPage = 20;
    
    // 构建查询
    $where = "1=1";
    $params = [];
    if ($status) {
        $where .= " AND b.status = ?";
        $params[] = $status;
    }
    
    // 获取总数
    $stmt = $db->prepare("SELECT COUNT(*) FROM bookings b WHERE $where");
    $stmt->execute($params);
    $total = (int)$stmt->fetchColumn();
    
    // 分页
    $pagination = paginate($total, $page, $perPage);
    
    // 获取预订列表
    $stmt = $db->prepare("
        SELECT b.*, u.username, u.email, u.phone, vp.title as package_title
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN vacation_packages vp ON b.package_id = vp.id
        WHERE $where
        ORDER BY b.created_at DESC
        LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}
    ");
    $stmt->execute($params);
    $bookings = $stmt->fetchAll();
    
    // 获取统计数据
    $stats = [];
    $stmt = $db->query("SELECT status, COUNT(*) as count FROM bookings GROUP BY status");
    while ($row = $stmt->fetch()) {
        $stats[$row['status']] = $row['count'];
    }
    
} catch (PDOException $e) {
    $bookings = [];
    $pagination = paginate(0, 1, $perPage);
    $stats = [];
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 admin-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><i class="fas fa-calendar-check me-2"></i>预订管理</h1>
            </div>
            
            <!-- 统计 -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h4><?php echo $stats['pending'] ?? 0; ?></h4>
                            <span>待确认</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h4><?php echo $stats['confirmed'] ?? 0; ?></h4>
                            <span>已确认</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h4><?php echo $stats['completed'] ?? 0; ?></h4>
                            <span>已完成</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h4><?php echo $stats['cancelled'] ?? 0; ?></h4>
                            <span>已取消</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 筛选 -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">所有状态</option>
                                <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>待确认</option>
                                <option value="confirmed" <?php echo $status === 'confirmed' ? 'selected' : ''; ?>>已确认</option>
                                <option value="completed" <?php echo $status === 'completed' ? 'selected' : ''; ?>>已完成</option>
                                <option value="cancelled" <?php echo $status === 'cancelled' ? 'selected' : ''; ?>>已取消</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary">筛选</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- 预订列表 -->
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>预订编号</th>
                                    <th>用户</th>
                                    <th>套餐</th>
                                    <th>入住日期</th>
                                    <th>金额</th>
                                    <th>状态</th>
                                    <th>操作</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td><?php echo e($booking['booking_number']); ?></td>
                                    <td>
                                        <?php echo e($booking['username']); ?><br>
                                        <small class="text-muted"><?php echo e($booking['phone']); ?></small>
                                    </td>
                                    <td><?php echo e(truncateText($booking['package_title'], 30)); ?></td>
                                    <td><?php echo formatDate($booking['check_in_date']); ?></td>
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
                                    <td>
                                        <a href="booking-detail.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-primary">查看</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <?php if ($pagination['total_pages'] > 1): ?>
                <div class="mt-4">
                    <?php echo generatePaginationLinks($pagination, 'bookings.php' . ($status ? '?status=' . $status . '&' : '?')); ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

</body>
</html>
