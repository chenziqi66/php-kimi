<?php
/**
 * 后台 - 系统设置
 */
$pageTitle = '系统设置';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../config/database.php';

requireAdmin('../index.php');

try {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM settings");
    $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    $settings = [];
}

include 'includes/admin-header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 admin-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2"><i class="fas fa-cog me-2"></i>系统设置</h1>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="">
                        <h5 class="mb-4">基本设置</h5>
                        
                        <div class="mb-3">
                            <label class="form-label">网站名称</label>
                            <input type="text" class="form-control" name="site_name" 
                                   value="<?php echo e($settings['site_name'] ?? '梦想度假'); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">网站描述</label>
                            <textarea class="form-control" name="site_description" rows="2"><?php echo e($settings['site_description'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">联系邮箱</label>
                            <input type="email" class="form-control" name="contact_email" 
                                   value="<?php echo e($settings['contact_email'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">联系电话</label>
                            <input type="text" class="form-control" name="contact_phone" 
                                   value="<?php echo e($settings['contact_phone'] ?? ''); ?>">
                        </div>
                        
                        <hr class="my-4">
                        
                        <h5 class="mb-4">功能设置</h5>
                        
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enable_registration" 
                                       name="enable_registration" value="1" 
                                       <?php echo ($settings['enable_registration'] ?? '1') == '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="enable_registration">允许用户注册</label>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enable_reviews" 
                                       name="enable_reviews" value="1"
                                       <?php echo ($settings['enable_reviews'] ?? '1') == '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="enable_reviews">启用评价系统</label>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="review_approval_required" 
                                       name="review_approval_required" value="1"
                                       <?php echo ($settings['review_approval_required'] ?? '1') == '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="review_approval_required">评价需要审核</label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>保存设置
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
