<?php
/**
 * 套餐详情页面
 */
$pageTitle = '套餐详情';
require_once 'includes/header.php';
require_once 'config/database.php';

// 获取套餐ID
$packageId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($packageId <= 0) {
    setFlashMessage('error', '无效的套餐ID');
    redirect('packages.php');
}

try {
    $db = getDB();
    
    // 获取套餐详情
    $stmt = $db->prepare("
        SELECT vp.*, d.name as destination_name, d.country, d.city, d.description as destination_description,
               d.climate, d.best_time_to_visit, d.popular_attractions
        FROM vacation_packages vp
        JOIN destinations d ON vp.destination_id = d.id
        WHERE vp.id = ? AND vp.status = 'active'
    ");
    $stmt->execute([$packageId]);
    $package = $stmt->fetch();
    
    if (!$package) {
        setFlashMessage('error', '套餐不存在或已下架');
        redirect('packages.php');
    }
    
    $pageTitle = $package['title'];
    
    // 获取评价
    $stmt = $db->prepare("
        SELECT r.*, u.username, u.first_name, u.last_name, u.avatar
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        WHERE r.package_id = ? AND r.status = 'approved'
        ORDER BY r.created_at DESC
        LIMIT 5
    ");
    $stmt->execute([$packageId]);
    $reviews = $stmt->fetchAll();
    
    // 获取相关套餐
    $stmt = $db->prepare("
        SELECT vp.*, d.name as destination_name, d.country
        FROM vacation_packages vp
        JOIN destinations d ON vp.destination_id = d.id
        WHERE vp.destination_id = ? AND vp.id != ? AND vp.status = 'active'
        ORDER BY vp.is_featured DESC, vp.created_at DESC
        LIMIT 3
    ");
    $stmt->execute([$package['destination_id'], $packageId]);
    $relatedPackages = $stmt->fetchAll();
    
    // 检查是否已收藏
    $isFavorited = false;
    if (isLoggedIn()) {
        $stmt = $db->prepare("SELECT id FROM favorites WHERE user_id = ? AND package_id = ?");
        $stmt->execute([getCurrentUserId(), $packageId]);
        $isFavorited = (bool)$stmt->fetch();
    }
    
    // 解析包含的服务
    $includes = json_decode($package['includes'] ?? '[]', true);
    $excludes = json_decode($package['excludes'] ?? '[]', true);
    $itinerary = json_decode($package['itinerary'] ?? '[]', true);
    $images = json_decode($package['images'] ?? '[]', true);
    $tags = explode(',', $package['tags'] ?? '');
    
} catch (PDOException $e) {
    setFlashMessage('error', '加载套餐信息失败');
    redirect('packages.php');
}
?>

<main class="container py-4 package-detail">
    <!-- 面包屑导航 -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">首页</a></li>
            <li class="breadcrumb-item"><a href="packages.php">度假套餐</a></li>
            <li class="breadcrumb-item active"><?php echo e($package['title']); ?></li>
        </ol>
    </nav>
    
    <div class="row">
        <!-- 左侧内容 -->
        <div class="col-lg-8">
            <!-- 主图 -->
            <div class="main-image mb-4">
                <img src="assets/images/packages/<?php echo e($package['featured_image'] ?: 'default-package.jpg'); ?>" 
                     alt="<?php echo e($package['title']); ?>">
            </div>
            
            <!-- 标题和基本信息 -->
            <div class="mb-4">
                <h2><?php echo e($package['title']); ?></h2>
                <div class="d-flex flex-wrap align-items-center text-muted mb-3">
                    <span class="me-4">
                        <i class="fas fa-map-marker-alt text-primary me-1"></i>
                        <?php echo e($package['destination_name']); ?>, <?php echo e($package['country']); ?>
                    </span>
                    <span class="me-4">
                        <i class="far fa-clock text-primary me-1"></i>
                        <?php echo $package['duration_days']; ?>天
                    </span>
                    <span class="me-4">
                        <?php echo generateStarRating($package['rating']); ?>
                        <span class="rating-text"><?php echo number_format($package['rating'], 1); ?> (<?php echo $package['review_count']; ?>条评价)</span>
                    </span>
                </div>
                
                <!-- 标签 -->
                <div class="mb-3">
                    <?php foreach ($tags as $tag): ?>
                        <?php if (trim($tag)): ?>
                            <span class="badge bg-light text-dark me-2"><?php echo e(trim($tag)); ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- 套餐描述 -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-info-circle text-primary me-2"></i>套餐介绍</h5>
                    <p class="card-text"><?php echo nl2br(e($package['description'])); ?></p>
                </div>
            </div>
            
            <!-- 包含/不包含 -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title text-success">
                                <i class="fas fa-check-circle me-2"></i>费用包含
                            </h5>
                            <ul class="list-unstyled mb-0">
                                <?php foreach ($includes as $item): ?>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i><?php echo e($item); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title text-danger">
                                <i class="fas fa-times-circle me-2"></i>费用不包含
                            </h5>
                            <ul class="list-unstyled mb-0">
                                <?php foreach ($excludes as $item): ?>
                                    <li class="mb-2"><i class="fas fa-times text-danger me-2"></i><?php echo e($item); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 行程安排 -->
            <?php if (!empty($itinerary)): ?>
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-route text-primary me-2"></i>行程安排</h5>
                    <div class="accordion" id="itineraryAccordion">
                        <?php foreach ($itinerary as $index => $day): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button <?php echo $index > 0 ? 'collapsed' : ''; ?>" 
                                            type="button" data-bs-toggle="collapse" 
                                            data-bs-target="#day<?php echo $index; ?>">
                                        第<?php echo $day['day'] ?? ($index + 1); ?>天: <?php echo e($day['title'] ?? ''); ?>
                                    </button>
                                </h2>
                                <div id="day<?php echo $index; ?>" 
                                     class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>"
                                     data-bs-parent="#itineraryAccordion">
                                    <div class="accordion-body">
                                        <?php echo nl2br(e($day['description'] ?? '')); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- 目的地信息 -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-map-marked-alt text-primary me-2"></i>目的地信息</h5>
                    <p><?php echo e($package['destination_description']); ?></p>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-cloud-sun me-2"></i>气候:</strong> <?php echo e($package['climate']); ?></p>
                            <p><strong><i class="fas fa-calendar-check me-2"></i>最佳旅游时间:</strong> <?php echo e($package['best_time_to_visit']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 评价 -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-comments text-primary me-2"></i>客户评价
                        <span class="text-muted fs-6">(<?php echo $package['review_count']; ?>条)</span>
                    </h5>
                    
                    <?php if (!empty($reviews)): ?>
                        <?php foreach ($reviews as $review): ?>
                            <div class="review-card">
                                <div class="reviewer-info">
                                    <img src="assets/images/avatars/<?php echo e($review['avatar'] ?: 'default-avatar.png'); ?>" 
                                         alt="" class="reviewer-avatar">
                                    <div>
                                        <div class="reviewer-name">
                                            <?php echo e($review['first_name'] ?: $review['username']); ?>
                                        </div>
                                        <div class="star-rating">
                                            <?php echo generateStarRating($review['rating']); ?>
                                        </div>
                                    </div>
                                    <span class="ms-auto text-muted small">
                                        <?php echo formatDate($review['created_at']); ?>
                                    </span>
                                </div>
                                <h6><?php echo e($review['title']); ?></h6>
                                <p><?php echo e($review['content']); ?></p>
                            </div>
                        <?php endforeach; ?>
                        
                        <?php if ($package['review_count'] > 5): ?>
                            <div class="text-center">
                                <button class="btn btn-outline-primary">查看全部评价</button>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-muted text-center py-4">暂无评价，成为第一个评价的人吧！</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- 右侧预订信息 -->
        <div class="col-lg-4">
            <div class="info-card">
                <div class="mb-3">
                    <span class="price-large"><?php echo formatCurrency($package['price_per_person']); ?></span>
                    <?php if ($package['original_price']): ?>
                        <span class="original-price fs-5"><?php echo formatCurrency($package['original_price']); ?></span>
                    <?php endif; ?>
                    <small class="text-muted d-block">/人起</small>
                </div>
                
                <hr>
                
                <div class="meta-item">
                    <i class="far fa-calendar"></i>
                    <span>行程: <?php echo $package['duration_days']; ?>天</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-users"></i>
                    <span>最多: <?php echo $package['max_guests']; ?>人</span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-hotel"></i>
                    <span>住宿: <?php echo e($package['accommodation_type']); ?></span>
                </div>
                <div class="meta-item">
                    <i class="far fa-clock"></i>
                    <span>预订截止: <?php echo formatDate($package['available_until']); ?></span>
                </div>
                
                <hr>
                
                <div class="d-grid gap-2">
                    <a href="booking.php?package_id=<?php echo $package['id']; ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-calendar-check me-2"></i>立即预订
                    </a>
                    
                    <?php if (isLoggedIn()): ?>
                        <button class="btn btn-outline-danger" id="favoriteBtn" 
                                data-package-id="<?php echo $package['id']; ?>"
                                data-favorited="<?php echo $isFavorited ? '1' : '0'; ?>">
                            <i class="<?php echo $isFavorited ? 'fas' : 'far'; ?> fa-heart me-2"></i>
                            <span><?php echo $isFavorited ? '已收藏' : '收藏'; ?></span>
                        </button>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-danger">
                            <i class="far fa-heart me-2"></i>收藏
                        </a>
                    <?php endif; ?>
                </div>
                
                <div class="mt-3 text-center">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt me-1"></i>安全支付 · 
                        <i class="fas fa-undo me-1"></i>免费取消
                    </small>
                </div>
            </div>
            
            <!-- 客服咨询 -->
            <div class="card mt-4">
                <div class="card-body text-center">
                    <h6>需要咨询？</h6>
                    <p class="text-muted small">我们的旅行顾问随时为您服务</p>
                    <a href="tel:400-888-8888" class="btn btn-outline-primary">
                        <i class="fas fa-phone me-2"></i>400-888-8888
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 相关套餐 -->
    <?php if (!empty($relatedPackages)): ?>
    <section class="mt-5">
        <h4 class="section-title">相关套餐推荐</h4>
        <div class="row g-4">
            <?php foreach ($relatedPackages as $related): ?>
                <div class="col-md-4">
                    <div class="card package-card h-100">
                        <div class="position-relative">
                            <img src="assets/images/packages/<?php echo e($related['featured_image'] ?: 'default-package.jpg'); ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo e($related['title']); ?>">
                        </div>
                        <div class="card-body">
                            <div class="destination">
                                <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                <?php echo e($related['destination_name']); ?>, <?php echo e($related['country']); ?>
                            </div>
                            <h5 class="card-title"><?php echo e($related['title']); ?></h5>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="price"><?php echo formatCurrency($related['price_per_person']); ?></span>
                                <a href="package-detail.php?id=<?php echo $related['id']; ?>" class="btn btn-primary btn-sm">
                                    查看详情
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php require_once 'includes/footer.php'; ?>

<script>
// 收藏功能
document.getElementById('favoriteBtn')?.addEventListener('click', function() {
    const btn = this;
    const packageId = btn.dataset.packageId;
    const isFavorited = btn.dataset.favorited === '1';
    
    fetch('ajax/favorite.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'package_id=' + packageId + '&action=' + (isFavorited ? 'remove' : 'add')
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            btn.dataset.favorited = isFavorited ? '0' : '1';
            btn.innerHTML = isFavorited 
                ? '<i class="far fa-heart me-2"></i><span>收藏</span>'
                : '<i class="fas fa-heart me-2"></i><span>已收藏</span>';
        } else {
            alert(data.message || '操作失败');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('操作失败，请重试');
    });
});
</script>
