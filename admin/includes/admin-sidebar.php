<nav class="col-md-3 col-lg-2 d-md-block admin-sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>" href="index.php">
                    <i class="fas fa-tachometer-alt"></i>仪表盘
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'bookings') !== false ? 'active' : ''; ?>" href="bookings.php">
                    <i class="fas fa-calendar-check"></i>预订管理
                    <?php if (isset($stats['pending_bookings']) && $stats['pending_bookings'] > 0): ?>
                        <span class="badge bg-danger ms-2"><?php echo $stats['pending_bookings']; ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'packages') !== false ? 'active' : ''; ?>" href="packages.php">
                    <i class="fas fa-umbrella-beach"></i>套餐管理
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'destinations') !== false ? 'active' : ''; ?>" href="destinations.php">
                    <i class="fas fa-map-marker-alt"></i>目的地管理
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'users') !== false ? 'active' : ''; ?>" href="users.php">
                    <i class="fas fa-users"></i>用户管理
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'reviews') !== false ? 'active' : ''; ?>" href="reviews.php">
                    <i class="fas fa-comments"></i>评价管理
                    <?php if (isset($stats['pending_reviews']) && $stats['pending_reviews'] > 0): ?>
                        <span class="badge bg-warning text-dark ms-2"><?php echo $stats['pending_reviews']; ?></span>
                    <?php endif; ?>
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>系统</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'settings') !== false ? 'active' : ''; ?>" href="settings.php">
                    <i class="fas fa-cog"></i>系统设置
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../index.php" target="_blank">
                    <i class="fas fa-external-link-alt"></i>访问网站
                </a>
            </li>
        </ul>
    </div>
</nav>
