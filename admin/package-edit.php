<?php
/**
 * 后台 - 套餐编辑
 */
$pageTitle = '编辑套餐';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../config/database.php';

requireAdmin('../index.php');

$packageId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = $packageId > 0;

// 获取所有目的地
$db = getDB();
$destinations = $db->query("SELECT id, name FROM destinations WHERE status = 'active' ORDER BY name")->fetchAll();

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 admin-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><?php echo $isEdit ? '编辑套餐' : '添加套餐'; ?></h1>
                <a href="packages.php" class="btn btn-outline-secondary">返回列表</a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">套餐标题</label>
                            <input type="text" class="form-control" name="title" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">目的地</label>
                            <select class="form-select" name="destination_id" required>
                                <option value="">选择目的地</option>
                                <?php foreach ($destinations as $dest): ?>
                                    <option value="<?php echo $dest['id']; ?>"><?php echo e($dest['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">价格（每人）</label>
                                <input type="number" class="form-control" name="price_per_person" step="0.01" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">行程天数</label>
                                <input type="number" class="form-control" name="duration_days" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">描述</label>
                            <textarea class="form-control" name="description" rows="4"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">保存</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
