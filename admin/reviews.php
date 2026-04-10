<?php
/**
 * 后台 - 评价管理
 */
$pageTitle = '评价管理';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../config/database.php';

requireAdmin('../index.php');

try {
    $db = getDB();
    $stmt = $db->query("
        SELECT r.*, u.username, vp.title as package_title
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        JOIN vacation_packages vp ON r.package_id = vp.id
        ORDER BY r.created_at DESC
    ");
    $reviews = $stmt->fetchAll();
} catch (PDOException $e) {
    $reviews = [];
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 admin-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><i class="fas fa-comments me-2"></i>评价管理</h1>
            </div>
            
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>用户</th>
                                    <th>套餐</th>
                                    <th>评分</th>
                                    <th>内容</th>
                                    <th>状态</th>
                                    <th>时间</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reviews as $review): ?>
                                <tr>
                                    <td><?php echo $review['id']; ?></td>
                                    <td><?php echo e($review['username']); ?></td>
                                    <td><?php echo e(truncateText($review['package_title'], 20)); ?></td>
                                    <td><?php echo generateStarRating($review['rating']); ?></td>
                                    <td><?php echo e(truncateText($review['content'], 30)); ?></td>
                                    <td>
                                        <?php
                                        $statusClass = [
                                            'pending' => 'bg-warning',
                                            'approved' => 'bg-success',
                                            'rejected' => 'bg-danger'
                                        ][$review['status']] ?? 'bg-secondary';
                                        $statusLabel = [
                                            'pending' => '待审核',
                                            'approved' => '已通过',
                                            'rejected' => '已拒绝'
                                        ][$review['status']] ?? $review['status'];
                                        ?>
                                        <span class="badge <?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span>
                                    </td>
                                    <td><?php echo formatDate($review['created_at']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
