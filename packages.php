<?php
/**
 * 度假套餐列表页面
 */
$pageTitle = '度假套餐';
require_once 'includes/header.php';
require_once 'config/database.php';

// 获取搜索参数
$destinationId = isset($_GET['destination']) ? (int)$_GET['destination'] : 0;
$searchDate = isset($_GET['date']) ? sanitizeInput($_GET['date']) : '';
$budget = isset($_GET['budget']) ? sanitizeInput($_GET['budget']) : '';
$sort = isset($_GET['sort']) ? sanitizeInput($_GET['sort']) : 'newest';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 12;

try {
    $db = getDB();
    
    // 构建查询条件
    $whereConditions = ["vp.status = 'active'"];
    $params = [];
    
    if ($destinationId > 0) {
        $whereConditions[] = "vp.destination_id = ?";
        $params[] = $destinationId;
    }
    
    if ($searchDate) {
        $whereConditions[] = "vp.available_from <= ? AND vp.available_until >= ?";
        $params[] = $searchDate;
        $params[] = $searchDate;
    }
    
    if ($budget) {
        switch ($budget) {
            case '0-5000':
                $whereConditions[] = "vp.price_per_person <= 5000";
                break;
            case '5000-10000':
                $whereConditions[] = "vp.price_per_person BETWEEN 5000 AND 10000";
                break;
            case '10000-20000':
                $whereConditions[] = "vp.price_per_person BETWEEN 10000 AND 20000";
                break;
            case '20000+':
                $whereConditions[] = "vp.price_per_person > 20000";
                break;
        }
    }
    
    $whereClause = implode(' AND ', $whereConditions);
    
    // 排序
    $orderBy = match($sort) {
        'price_asc' => 'vp.price_per_person ASC',
        'price_desc' => 'vp.price_per_person DESC',
        'rating' => 'vp.rating DESC',
        'popular' => 'vp.review_count DESC',
        default => 'vp.is_featured DESC, vp.created_at DESC'
    };
    
    // 获取总数
    $countSql = "SELECT COUNT(*) FROM vacation_packages vp WHERE $whereClause";
    $stmt = $db->prepare($countSql);
    $stmt->execute($params);
    $total = (int)$stmt->fetchColumn();
    
    // 分页
    $pagination = paginate($total, $page, $perPage);
    
    // 获取套餐列表
    $sql = "
        SELECT vp.*, d.name as destination_name, d.country, d.city
        FROM vacation_packages vp
        JOIN destinations d ON vp.destination_id = d.id
        WHERE $whereClause
        ORDER BY $orderBy
        LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}
    ";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $packages = $stmt->fetchAll();
    
    // 获取所有目的地用于筛选
    $stmt = $db->query("SELECT id, name, country FROM destinations WHERE status = 'active' ORDER BY name");
    $destinations = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $packages = [];
    $destinations = [];
    $total = 0;
    $pagination = paginate(0, 1, $perPage);
    logError("获取套餐列表失败", ['error' => $e->getMessage()]);
}

// 构建查询字符串（用于分页链接）
$queryParams = $_GET;
unset($queryParams['page']);
$queryString = http_build_query($queryParams);
$baseUrl = 'packages.php' . ($queryString ? '?' . $queryString . '&' : '?');
?>

<main class="container py-4">
    <div class="row">
        <!-- 侧边栏筛选 -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-filter me-2"></i>筛选条件</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="">
                        <div class="mb-3">
                            <label class="form-label fw-bold">目的地</label>
                            <select name="destination" class="form-select">
                                <option value="">所有目的地</option>
                                <?php foreach ($destinations as $dest): ?>
                                    <option value="<?php echo $dest['id']; ?>" 
                                        <?php echo $destinationId == $dest['id'] ? 'selected' : ''; ?>>
                                        <?php echo e($dest['name']); ?> (<?php echo e($dest['country']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">出发日期</label>
                            <input type="date" name="date" class="form-control" 
                                   value="<?php echo e($searchDate); ?>"
                                   min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">预算范围</label>
                            <select name="budget" class="form-select">
                                <option value="">不限预算</option>
                                <option value="0-5000" <?php echo $budget === '0-5000' ? 'selected' : ''; ?>>¥5,000以下</option>
                                <option value="5000-10000" <?php echo $budget === '5000-10000' ? 'selected' : ''; ?>>¥5,000 - ¥10,000</option>
                                <option value="10000-20000" <?php echo $budget === '10000-20000' ? 'selected' : ''; ?>>¥10,000 - ¥20,000</option>
                                <option value="20000+" <?php echo $budget === '20000+' ? 'selected' : ''; ?>>¥20,000以上</option>
                            </select>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>搜索
                            </button>
                            <a href="packages.php" class="btn btn-outline-secondary mt-2">
                                <i class="fas fa-undo me-2"></i>重置
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- 套餐列表 -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">度假套餐</h4>
                <div class="d-flex align-items-center">
                    <span class="text-muted me-3">共 <?php echo $total; ?> 个套餐</span>
                    <select name="sort" class="form-select form-select-sm" style="width: auto;" onchange="window.location.href=this.value">
                        <?php
                        $sortOptions = [
                            'newest' => '最新发布',
                            'price_asc' => '价格从低到高',
                            'price_desc' => '价格从高到低',
                            'rating' => '评分最高',
                            'popular' => '最受欢迎'
                        ];
                        foreach ($sortOptions as $key => $label):
                            $url = 'packages.php?' . http_build_query(array_merge($_GET, ['sort' => $key]));
                        ?>
                            <option value="<?php echo e($url); ?>" <?php echo $sort === $key ? 'selected' : ''; ?>>
                                <?php echo e($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <?php if (!empty($packages)): ?>
                <div class="row g-4">
                    <?php foreach ($packages as $package): ?>
                        <div class="col-md-6 col-xl-4">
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
                                        <a href="package-detail.php?id=<?php echo $package['id']; ?>" class="btn btn-primary btn-sm">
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
                
                <!-- 分页 -->
                <?php if ($pagination['total_pages'] > 1): ?>
                    <div class="mt-4">
                        <?php echo generatePaginationLinks($pagination, rtrim($baseUrl, '&')); ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state bg-white rounded-xl p-5">
                    <i class="fas fa-search"></i>
                    <h5>没有找到符合条件的套餐</h5>
                    <p>请尝试调整筛选条件或搜索其他目的地</p>
                    <a href="packages.php" class="btn btn-primary mt-3">
                        <i class="fas fa-undo me-2"></i>查看全部套餐
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
