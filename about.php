<?php
/**
 * 关于我们页面
 */
$pageTitle = '关于我们';
require_once 'includes/header.php';
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="section-title text-center mb-5">关于我们</h2>
            
            <div class="card shadow-sm mb-4">
                <div class="card-body p-5">
                    <h4 class="mb-4">梦想度假</h4>
                    <p class="lead">我们致力于为您提供最优质的度假套餐预订服务。</p>
                    <p>梦想度假成立于2026年，是一家专注于度假旅游服务的在线平台。我们与全球各地的优质酒店、航空公司和旅游服务商建立了深度合作关系，为您精心挑选每一个度假套餐。</p>
                    <p>无论您是想要浪漫的海岛蜜月、温馨的家庭度假，还是刺激的探险之旅，我们都能为您提供完美的解决方案。</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div class="p-4">
                        <i class="fas fa-award fa-3x text-primary mb-3"></i>
                        <h5>品质保证</h5>
                        <p class="text-muted">所有套餐经过严格筛选，确保品质</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="p-4">
                        <i class="fas fa-headset fa-3x text-primary mb-3"></i>
                        <h5>专业服务</h5>
                        <p class="text-muted">7x24小时客服支持</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="p-4">
                        <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                        <h5>安全保障</h5>
                        <p class="text-muted">安全支付，隐私保护</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
