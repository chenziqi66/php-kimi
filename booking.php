<?php
/**
 * 预订页面
 */
$pageTitle = '预订套餐';
require_once 'includes/header.php';
require_once 'config/database.php';
require_once 'includes/auth.php';

// 需要登录
requireLogin('login.php');

// 获取套餐ID
$packageId = isset($_GET['package_id']) ? (int)$_GET['package_id'] : 0;

if ($packageId <= 0) {
    setFlashMessage('error', '无效的套餐ID');
    redirect('packages.php');
}

try {
    $db = getDB();
    
    // 获取套餐信息
    $stmt = $db->prepare("
        SELECT vp.*, d.name as destination_name, d.country, d.city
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
    
    // 获取用户信息
    $user = getUserById(getCurrentUserId());
    
} catch (PDOException $e) {
    setFlashMessage('error', '加载信息失败');
    redirect('packages.php');
}

$error = '';

// 处理预订提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 验证CSRF令牌
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = '安全验证失败';
    } else {
        $checkInDate = $_POST['check_in_date'] ?? '';
        $guests = (int)($_POST['guests'] ?? 1);
        $guestDetails = $_POST['guest_details'] ?? [];
        $specialRequests = sanitizeInput($_POST['special_requests'] ?? '');
        
        // 验证
        if (empty($checkInDate)) {
            $error = '请选择入住日期';
        } elseif ($guests < 1 || $guests > $package['max_guests']) {
            $error = '客人数必须在1-' . $package['max_guests'] . '人之间';
        } elseif (strtotime($checkInDate) < strtotime(date('Y-m-d'))) {
            $error = '入住日期不能早于今天';
        } elseif (strtotime($checkInDate) < strtotime($package['available_from']) || 
                  strtotime($checkInDate) > strtotime($package['available_until'])) {
            $error = '所选日期不在可预订范围内';
        } else {
            // 计算退房日期
            $checkOutDate = date('Y-m-d', strtotime($checkInDate . ' + ' . $package['duration_days'] . ' days'));
            
            // 计算总价
            $totalPrice = $package['price_per_person'] * $guests;
            $finalPrice = $totalPrice;
            
            // 生成预订编号
            $bookingNumber = generateBookingNumber();
            
            try {
                $stmt = $db->prepare("
                    INSERT INTO bookings (
                        booking_number, user_id, package_id, destination_id,
                        check_in_date, check_out_date, guests, guest_details,
                        total_price, final_price, special_requests, status, payment_status
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'pending')
                ");
                
                $stmt->execute([
                    $bookingNumber,
                    getCurrentUserId(),
                    $packageId,
                    $package['destination_id'],
                    $checkInDate,
                    $checkOutDate,
                    $guests,
                    json_encode($guestDetails),
                    $totalPrice,
                    $finalPrice,
                    $specialRequests
                ]);
                
                $bookingId = $db->lastInsertId();
                
                setFlashMessage('success', '预订提交成功！您的预订编号是：' . $bookingNumber);
                redirect('booking-confirmation.php?id=' . $bookingId);
                
            } catch (PDOException $e) {
                logError("预订失败", ['error' => $e->getMessage()]);
                $error = '预订失败，请稍后重试';
            }
        }
    }
}

$csrfToken = generateCSRFToken();
?>

<main class="container py-4">
    <!-- 面包屑导航 -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">首页</a></li>
            <li class="breadcrumb-item"><a href="packages.php">度假套餐</a></li>
            <li class="breadcrumb-item"><a href="package-detail.php?id=<?php echo $packageId; ?>"><?php echo e($package['title']); ?></a></li>
            <li class="breadcrumb-item active">预订</li>
        </ol>
    </nav>
    
    <div class="row">
        <!-- 预订表单 -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>填写预订信息</h5>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo e($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" id="bookingForm">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                        
                        <!-- 日期和人数 -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="check_in_date" class="form-label fw-bold">入住日期 <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="check_in_date" name="check_in_date" 
                                       required min="<?php echo date('Y-m-d'); ?>"
                                       max="<?php echo $package['available_until']; ?>"
                                       value="<?php echo $_POST['check_in_date'] ?? ''; ?>">
                                <div class="form-text">套餐可预订日期：<?php echo formatDate($package['available_from']); ?> 至 <?php echo formatDate($package['available_until']); ?></div>
                            </div>
                            <div class="col-md-6">
                                <label for="guests" class="form-label fw-bold">客人数 <span class="text-danger">*</span></label>
                                <select class="form-select" id="guests" name="guests" required>
                                    <?php for ($i = 1; $i <= $package['max_guests']; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo (isset($_POST['guests']) && $_POST['guests'] == $i) ? 'selected' : ''; ?>>
                                            <?php echo $i; ?>人
                                        </option>
                                    <?php endfor; ?>
                                </select>
                                <div class="form-text">最多可容纳 <?php echo $package['max_guests']; ?> 人</div>
                            </div>
                        </div>
                        
                        <!-- 客人信息 -->
                        <h6 class="mb-3"><i class="fas fa-users me-2"></i>客人信息</h6>
                        <div id="guestInfoContainer">
                            <!-- 动态生成客人信息表单 -->
                        </div>
                        
                        <!-- 特殊要求 -->
                        <div class="mb-4">
                            <label for="special_requests" class="form-label fw-bold">特殊要求</label>
                            <textarea class="form-control" id="special_requests" name="special_requests" 
                                      rows="3" placeholder="如有特殊要求（如饮食禁忌、房间偏好等），请在此说明"><?php echo e($_POST['special_requests'] ?? ''); ?></textarea>
                        </div>
                        
                        <!-- 联系人信息 -->
                        <h6 class="mb-3"><i class="fas fa-address-card me-2"></i>联系人信息</h6>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">姓名</label>
                                <input type="text" class="form-control" value="<?php echo e($user['first_name'] . ' ' . $user['last_name']); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">手机号码</label>
                                <input type="text" class="form-control" value="<?php echo e($user['phone']); ?>" readonly>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">电子邮箱</label>
                            <input type="email" class="form-control" value="<?php echo e($user['email']); ?>" readonly>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-check-circle me-2"></i>确认预订
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- 预订摘要 -->
        <div class="col-lg-4">
            <div class="booking-summary">
                <h5 class="mb-3"><i class="fas fa-receipt me-2"></i>预订摘要</h5>
                
                <div class="d-flex mb-3">
                    <img src="assets/images/packages/<?php echo e($package['featured_image'] ?: 'default-package.jpg'); ?>" 
                         alt="" class="rounded" style="width: 80px; height: 60px; object-fit: cover;">
                    <div class="ms-3">
                        <h6 class="mb-1"><?php echo e($package['title']); ?></h6>
                        <small class="text-muted">
                            <i class="fas fa-map-marker-alt me-1"></i><?php echo e($package['destination_name']); ?>
                        </small>
                    </div>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-between mb-2">
                    <span>单价</span>
                    <span><?php echo formatCurrency($package['price_per_person']); ?>/人</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>客人数</span>
                    <span id="summaryGuests">1人</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>行程天数</span>
                    <span><?php echo $package['duration_days']; ?>天</span>
                </div>
                
                <hr>
                
                <div class="d-flex justify-content-between booking-total">
                    <span>订单总额</span>
                    <span id="totalPrice"><?php echo formatCurrency($package['price_per_person']); ?></span>
                </div>
                
                <div class="mt-3 text-center">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>提交后需等待确认
                    </small>
                </div>
            </div>
            
            <!-- 预订须知 -->
            <div class="card mt-4">
                <div class="card-body">
                    <h6><i class="fas fa-info-circle text-primary me-2"></i>预订须知</h6>
                    <ul class="list-unstyled small text-muted mb-0">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>预订后24小时内确认</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>支持免费取消（出发前7天）</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>价格已含税费和服务费</li>
                        <li><i class="fas fa-check text-success me-2"></i>支持多种支付方式</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>

<script>
const pricePerPerson = <?php echo $package['price_per_person']; ?>;
const durationDays = <?php echo $package['duration_days']; ?>;

// 更新预订摘要
function updateSummary() {
    const guests = parseInt(document.getElementById('guests').value);
    const total = pricePerPerson * guests;
    
    document.getElementById('summaryGuests').textContent = guests + '人';
    document.getElementById('totalPrice').textContent = '¥' + total.toLocaleString('zh-CN', {minimumFractionDigits: 2});
}

// 生成客人信息表单
function generateGuestForms() {
    const container = document.getElementById('guestInfoContainer');
    const guestCount = parseInt(document.getElementById('guests').value);
    
    let html = '';
    for (let i = 1; i <= guestCount; i++) {
        html += `
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="card-title">客人 ${i}</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">姓名 <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="guest_details[${i}][name]" required 
                                   placeholder="真实姓名" value="${i === 1 ? '<?php echo e($user['first_name'] . ' ' . $user['last_name']); ?>' : ''}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">证件类型</label>
                            <select class="form-select" name="guest_details[${i}][id_type]">
                                <option value="id_card">身份证</option>
                                <option value="passport">护照</option>
                                <option value="other">其他</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">证件号码</label>
                            <input type="text" class="form-control" name="guest_details[${i}][id_number]" 
                                   placeholder="证件号码">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">联系电话</label>
                            <input type="tel" class="form-control" name="guest_details[${i}][phone]" 
                                   placeholder="联系电话" value="${i === 1 ? '<?php echo e($user['phone']); ?>' : ''}">
                        </div>
                    </div>
                </div>
            </div>
        `;
    }
    
    container.innerHTML = html;
}

// 事件监听
document.getElementById('guests').addEventListener('change', function() {
    updateSummary();
    generateGuestForms();
});

document.getElementById('check_in_date').addEventListener('change', function() {
    const checkIn = new Date(this.value);
    const checkOut = new Date(checkIn);
    checkOut.setDate(checkOut.getDate() + durationDays);
    
    // 可以在这里显示退房日期
});

// 初始化
generateGuestForms();
</script>
