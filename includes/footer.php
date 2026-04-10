<?php
/**
 * 页面底部模板
 */
?>
    <!-- 页脚 -->
    <footer class="bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5><i class="fas fa-plane-departure me-2"></i>梦想度假</h5>
                    <p class="text-muted">您的专属度假套餐预订平台，为您提供全球精选度假目的地和优质套餐服务。</p>
                    <div class="social-links">
                        <a href="#" class="text-light me-3"><i class="fab fa-weixin fa-lg"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-weibo fa-lg"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-facebook fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h6>快速链接</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-muted text-decoration-none">首页</a></li>
                        <li><a href="packages.php" class="text-muted text-decoration-none">度假套餐</a></li>
                        <li><a href="destinations.php" class="text-muted text-decoration-none">目的地</a></li>
                        <li><a href="about.php" class="text-muted text-decoration-none">关于我们</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 mb-4">
                    <h6>客户服务</h6>
                    <ul class="list-unstyled">
                        <li><a href="faq.php" class="text-muted text-decoration-none">常见问题</a></li>
                        <li><a href="contact.php" class="text-muted text-decoration-none">联系我们</a></li>
                        <li><a href="terms.php" class="text-muted text-decoration-none">服务条款</a></li>
                        <li><a href="privacy.php" class="text-muted text-decoration-none">隐私政策</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4 mb-4">
                    <h6>联系我们</h6>
                    <ul class="list-unstyled text-muted">
                        <li><i class="fas fa-phone me-2"></i>400-888-8888</li>
                        <li><i class="fas fa-envelope me-2"></i>contact@vacation.com</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i>北京市朝阳区xxx大厦</li>
                        <li><i class="fas fa-clock me-2"></i>周一至周日 9:00-21:00</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-muted">&copy; <?php echo date('Y'); ?> 梦想度假. 保留所有权利.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <img src="assets/images/payment-methods.png" alt="支付方式" height="30" class="opacity-75">
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- 自定义JS -->
    <script src="assets/js/main.js"></script>
    
    <?php if (isset($extraJs)): ?>
        <?php echo $extraJs; ?>
    <?php endif; ?>
</body>
</html>
