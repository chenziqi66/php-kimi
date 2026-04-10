<?php
/**
 * 后台 - 套餐管理
 */
$pageTitle = '套餐管理';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../config/database.php';

requireAdmin('../index.php');

try {
    $db = getDB();
    
    $stmt = $db->query("
        SELECT vp.*, d.name as destination_name
        FROM vacation_packages vp
        JOIN destinations d ON vp.destination_id = d.id
        ORDER BY vp.created_at DESC
    ");
    $packages = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $packages = [];
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 admin-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><i class="fas fa-umbrella-beach me-2"></i>套餐管理</h1>
                <a href="package-edit.php" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>添加套餐
                </a>
            </div>
            
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>套餐名称</th>
                                    <th>目的地</th>
                                    <th>价格</th>
                                    <th>状态</th>
                                    <th>操作</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($packages as $pkg): ?>
                                <tr>
                                    <td><?php echo $pkg['id']; ?></td>
                                    <td><?php echo e($pkg['title']); ?></td>
                                    <td><?php echo e($pkg['destination_name']); ?></td>
                                    <td><?php echo formatCurrency($pkg['price_per_person']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $pkg['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo $pkg['status'] === 'active' ? '在售' : '下架'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="package-edit.php?id=<?php echo $pkg['id']; ?>" class="btn btn-sm btn-primary">编辑</a>
                                    </td>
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
