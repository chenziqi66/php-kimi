<?php
/**
 * 后台 - 目的地管理
 */
$pageTitle = '目的地管理';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../config/database.php';

requireAdmin('../index.php');

try {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM destinations ORDER BY name");
    $destinations = $stmt->fetchAll();
} catch (PDOException $e) {
    $destinations = [];
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 admin-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><i class="fas fa-map-marker-alt me-2"></i>目的地管理</h1>
            </div>
            
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>名称</th>
                                    <th>国家</th>
                                    <th>城市</th>
                                    <th>状态</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($destinations as $dest): ?>
                                <tr>
                                    <td><?php echo $dest['id']; ?></td>
                                    <td><?php echo e($dest['name']); ?></td>
                                    <td><?php echo e($dest['country']); ?></td>
                                    <td><?php echo e($dest['city']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $dest['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo $dest['status'] === 'active' ? '启用' : '禁用'; ?>
                                        </span>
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
