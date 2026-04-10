<?php
/**
 * 联系我们页面
 */
$pageTitle = '联系我们';
require_once 'includes/header.php';
?>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="section-title text-center mb-5">联系我们</h2>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body text-center p-5">
                            <i class="fas fa-phone fa-3x text-primary mb-3"></i>
                            <h5>客服热线</h5>
                            <p class="mb-0">400-888-8888</p>
                            <small class="text-muted">周一至周日 9:00-21:00</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body text-center p-5">
                            <i class="fas fa-envelope fa-3x text-primary mb-3"></i>
                            <h5>电子邮箱</h5>
                            <p class="mb-0">contact@vacation.com</p>
                            <small class="text-muted">24小时内回复</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-body p-5">
                    <h5 class="mb-4">发送消息</h5>
                    <form>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">姓名</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">邮箱</label>
                                <input type="email" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">主题</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">内容</label>
                            <textarea class="form-control" rows="5"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">发送</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?>
