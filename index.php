<?php
/**
 * 首页
 */
$pageTitle = '首页';
require_once 'includes/header.php';
require_once 'config/database.php';

// 获取推荐套餐
try {
    $db = getDB();
    
    // 获取特色套餐
    $stmt = $db->query("
        SELECT vp.*, d.name as destination_name, d.country, d.city
        FROM vacation_packages vp
        JOIN destinations d ON vp.destination_id = d.id
        WHERE vp.status = 'active' AND vp.is_featured = 1
        ORDER BY vp.created_at DESC
        LIMIT 6
    ");
    $featuredPackages = $stmt->fetchAll();
    
    // 获取热门目的地
    $stmt = $db->query("
        SELECT * FROM destinations 
        WHERE status = 'active' 
        ORDER BY created_at DESC 
        LIMIT 4
    ");
    $destinations = $stmt->fetchAll();
    
    // 获取所有目的地用于搜索下拉框
    $stmt = $db->query("SELECT id, name, country, city FROM destinations WHERE status = 'active' ORDER BY name");
    $allDestinations = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $featuredPackages = [];
    $destinations = [];
    $allDestinations = [];
}
?>

<!-- 英雄区域 / 搜索框 -->
<section class="search-box">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h1 class="text-white text-center mb-4">发现您的梦想度假地</h1>
                <p class="text-white text-center mb-5 opacity-75">探索全球精选度假套餐，开启难忘旅程</p>
                
                <form action="packages.php" method="GET" class="search-form">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold"><i class="fas fa-map-marker-alt text-primary me-2"></i>目的地</label>
                            <select name="destination" class="form-select">
                                <option value="">所有目的地</option>
                                <?php foreach ($allDestinations as $dest): ?>
                                    <option value="<?php echo $dest['id']; ?>">
                                        <?php echo e($dest['name']); ?> (<?php echo e($dest['country']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold"><i class="fas fa-calendar-alt text-primary me-2"></i>出发日期</label>
                            <input type="date" name="date" class="form-control" min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold"><i class="fas fa-wallet text-primary me-2"></i>预算范围</label>
                            <select name="budget" class="form-select">
                                <option value="">不限预算</option>
                                <option value="0-5000">¥5,000以下</option>
                                <option value="5000-10000">¥5,000 - ¥10,000</option>
                                <option value="10000-20000">¥10,000 - ¥20,000</option>
                                <option value="20000+">¥20,000以上</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-bold">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>搜索
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<main class="container">
    <!-- 特色套餐 -->
    <section class="featured-section">
        <div class="container">
            <h2 class="section-title text-center">精选度假套餐</h2>
            <p class="text-center text-muted mb-5">为您精心挑选的热门度假目的地</p>
            
            <?php if (!empty($featuredPackages)): ?>
                <div class="row g-4">
                    <?php foreach ($featuredPackages as $package): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="card package-card h-100">
                                <div class="position-relative">
                                    <img src="assets/images/packages/<?php echo e($package['featured_image'] ?: 'default-package.jpg'); ?>" 
                                         class="card-img-top" 
                                         alt="<?php echo e($package['title']); ?>">
                                    <?php if ($package['is_featured']): ?>
                                        <span class="badge-featured text-white">
                                            <i class="fas fa-star me-1"></i>推荐
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($package['original_price'] && $package['original_price'] > $package['price_per_person']): ?>
                                        <?php $discount = round((1 - $package['price_per_person'] / $package['original_price']) * 100); ?>
                                        <span class="badge bg-danger position-absolute top-0 start-0 m-2">
                                            -<?php echo $discount; ?>%
                                        </span>
                                    <?php endif; ?>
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
                                            <?php if ($package['original_price']): ?>
                                                <span class="original-price"><?php echo formatCurrency($package['original_price']); ?></span>
                                            <?php endif; ?>
                                            <small class="text-muted d-block">/人起</small>
                                        </div>
                                        <a href="package-detail.php?id=<?php echo $package['id']; ?>" class="btn btn-primary">
                                            查看详情
                                        </a>
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <i class="far fa-clock me-1"></i><?php echo $package['duration_days']; ?>天
                                            <span class="mx-2">|</span>
                                            <i class="fas fa-star text-warning me-1"></i><?php echo number_format($package['rating'], 1); ?>
                                            (<?php echo $package['review_count']; ?>条评价)
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="text-center mt-5">
                    <a href="packages.php" class="btn btn-outline-primary btn-lg px-5">
                        查看全部套餐 <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-suitcase-rolling"></i>
                    <h5>暂无套餐</h5>
                    <p>敬请期待更多精彩度假套餐</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- 热门目的地 -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title text-center">热门目的地</h2>
            <p class="text-center text-muted mb-5">探索世界各地的精彩目的地</p>
            
            <?php if (!empty($destinations)): ?>
                <div class="row g-4">
                    <?php foreach ($destinations as $dest): ?>
                        <div class="col-md-6 col-lg-3">
                            <a href="packages.php?destination=<?php echo $dest['id']; ?>" class="text-decoration-none">
                                <div class="destination-card">
                                    <img src="assets/images/destinations/<?php echo e($dest['image'] ?: 'default-destination.jpg'); ?>" 
                                         alt="<?php echo e($dest['name']); ?>">
                                    <div class="overlay">
                                        <h5><?php echo e($dest['name']); ?></h5>
                                        <p><?php echo e($dest['country']); ?> · <?php echo e($dest['city']); ?></p>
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
        </div>
    </section>

    <!-- 为什么选择我们 -->
    <section class="py-5 bg-light rounded-xl">
        <div class="container">
            <h2 class="section-title text-center">为什么选择我们</h2>
            <div class="row g-4 mt-3">
                <div class="col-md-4 text-center">
                    <div class="p-4">
                        <div class="mb-3">
                            <i class="fas fa-shield-alt fa-3x text-primary"></i>
                        </div>
                        <h5>安全可靠</h5>
                        <p class="text-muted">所有套餐经过严格筛选，确保您的旅行安全无忧</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="p-4">
                        <div class="mb-3">
                            <i class="fas fa-tags fa-3x text-primary"></i>
                        </div>
                        <h5>价格透明</h5>
                        <p class="text-muted">明码标价，无隐藏费用，让您放心预订</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="p-4">
                        <div class="mb-3">
                            <i class="fas fa-headset fa-3x text-primary"></i>
                        </div>
                        <h5>24小时服务</h5>
                        <p class="text-muted">专业客服团队全天候为您服务</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 客户评价 -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title text-center">客户评价</h2>
            <div class="row g-4 mt-3">
                <div class="col-md-4">
                    <div class="review-card h-100">
                        <div class="reviewer-info">
                            <img src="assets/images/avatars/default-avatar.png" alt="用户" class="reviewer-avatar">
                            <div>
                                <div class="reviewer-name">张先生</div>
                                <div class="star-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p>"马尔代夫之旅太棒了！水上别墅的体验终生难忘，服务非常周到，强烈推荐！"</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="review-card h-100">
                        <div class="reviewer-info">
                            <img src="assets/images/avatars/default-avatar.png" alt="用户" class="reviewer-avatar">
                            <div>
                                <div class="reviewer-name">李女士</div>
                                <div class="star-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p>"巴厘岛的文化之旅让我印象深刻，导游很专业，行程安排合理，性价比很高。"</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="review-card h-100">
                        <div class="reviewer-info">
                            <img src="assets/images/avatars/default-avatar.png" alt="用户" class="reviewer-avatar">
                            <div>
                                <div class="reviewer-name">王先生</div>
                                <div class="star-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p>"带着全家去三亚度假，孩子们玩得很开心，亲子活动很丰富，下次还会选择这里。"</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>
