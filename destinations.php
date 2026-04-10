<?php
/**
 * 目的地列表页面
 */
$pageTitle = '热门目的地';
require_once 'includes/header.php';
require_once 'config/database.php';

try {
    $db = getDB();
    
    // 获取所有目的地
    $stmt = $db->query("
        SELECT d.*, COUNT(vp.id) as package_count
        FROM destinations d
        LEFT JOIN vacation_packages vp ON d.id = vp.destination_id AND vp.status = 'active'
        WHERE d.status = 'active'
        GROUP BY d.id
        ORDER BY d.name
    ");
    $destinations = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $destinations = [];
}
?>

<main class="container py-5">
    <h2 class="section-title text-center mb-3">热门目的地</h2>
    <p class="text-center text-muted mb-5">探索世界各地的精彩度假目的地</p>
    
    <?php if (!empty($destinations)): ?>
        <div class="row g-4">
            <?php foreach ($destinations as $dest): ?>
                <div class="col-md-6 col-lg-4">
                    <a href="packages.php?destination=<?php echo $dest['id']; ?>" class="text-decoration-none">
                        <div class="destination-card" style="height: 350px;">
                            <img src="assets/images/destinations/<?php echo e($dest['image'] ?: 'default-destination.jpg'); ?>" 
                                 alt="<?php echo e($dest['name']); ?>">
                            <div class="overlay">
                                <h5><?php echo e($dest['name']); ?></h5>
                                <p><?php echo e($dest['country']); ?> · <?php echo e($dest['city']); ?></p>
                                <span class="badge bg-primary">
                                    <?php echo $dest['package_count']; ?> 个套餐
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-globe-asia"></i>
            <h5>暂无目的地</h5>
            <p>正在添加更多精彩目的地</p>
        </div>
    <?php endif; ?>
</main>

<?php require_once 'includes/footer.php'; ?>
