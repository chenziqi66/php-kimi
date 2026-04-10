<?php
/**
 * 我的收藏页面
 */
$pageTitle = '我的收藏';
require_once 'includes/header.php';
require_once 'config/database.php';
require_once 'includes/auth.php';

// 需要登录
requireLogin('login.php');

try {
    $db = getDB();
    
    // 获取用户的收藏列表
    $stmt = $db->prepare("
        SELECT vp.*, d.name as destination_name, d.country
        FROM favorites f
        JOIN vacation_packages vp ON f.package_id = vp.id
        JOIN destinations d ON vp.destination_id = d.id
        WHERE f.user_id = ? AND vp.status = 'active'
        ORDER BY f.created_at DESC
    ");
    $stmt->execute([getCurrentUserId()]);
    $favorites = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $favorites = [];
}
?>

<main class="container py-5">
    <h2 class="section-title text-center mb-5">我的收藏</h2>
    
    <?php if (!empty($favorites)): ?>
        <div class="row g-4">
            <?php foreach ($favorites as $package): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card package-card h-100">
                        <div class="position-relative">
                            <img src="assets/images/packages/<?php echo e($package['featured_image'] ?: 'default-package.jpg'); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo e($package['title']); ?>">
                            <button class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 remove-favorite" 
                                    data-package-id="<?php echo $package['id']; ?>">
                                <i class="fas fa-heart-broken"></i>
                            </button>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="destination">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <?php echo e($package['destination_name']); ?>, <?php echo e($package['country']); ?>
                            </div>
                            <h5 class="card-title"><?php echo e($package['title']); ?></h5>
                            <p class="card-text text-muted flex-grow-1">
                                <?php echo e(truncateText($package['short_description'], 80)); ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    <span class="price"><?php echo formatCurrency($package['price_per_person']); ?></span>
                                    <small class="text-muted d-block">/人起</small>
                                </div>
                                <a href="package-detail.php?id=<?php echo $package['id']; ?>" class="btn btn-primary btn-sm">
                                    查看详情
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-heart"></i>
            <h5>暂无收藏</h5>
            <p>您还没有收藏任何套餐</p>
            <a href="packages.php" class="btn btn-primary mt-3">
                <i class="fas fa-search me-2"></i>浏览套餐
            </a>
        </div>
    <?php endif; ?>
</main>

<script>
// 移除收藏
document.querySelectorAll('.remove-favorite').forEach(btn => {
    btn.addEventListener('click', function() {
        if (!confirm('确定要取消收藏这个套餐吗？')) {
            return;
        }
        
        const packageId = this.dataset.packageId;
        const card = this.closest('.col-md-6');
        
        fetch('ajax/favorite.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'package_id=' + packageId + '&action=remove'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                card.remove();
                // 如果没有收藏了，刷新页面显示空状态
                if (document.querySelectorAll('.remove-favorite').length === 0) {
                    location.reload();
                }
            } else {
                alert(data.message || '操作失败');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('操作失败，请重试');
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
