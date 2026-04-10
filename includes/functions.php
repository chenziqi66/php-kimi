<?php
/**
 * 通用工具函数文件
 * 包含安全、验证、格式化等常用函数
 */

// 防止重复引入
if (defined('FUNCTIONS_LOADED')) {
    return;
}
define('FUNCTIONS_LOADED', true);

// 设置内部编码为 UTF-8
mb_internal_encoding('UTF-8');

// 设置默认时区
date_default_timezone_set('Asia/Shanghai');

// 启动会话（如果尚未启动）
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * ============================================
 * 安全相关函数
 * ============================================
 */

/**
 * 生成CSRF令牌
 * @return string
 */
function generateCSRFToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * 验证CSRF令牌
 * @param string $token
 * @return bool
 */
function validateCSRFToken(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * 清除CSRF令牌
 */
function clearCSRFToken(): void {
    unset($_SESSION['csrf_token']);
}

/**
 * 转义HTML特殊字符（防止XSS攻击）
 * @param string $text
 * @return string
 */
function e(string $text): string {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * 清理用户输入
 * @param string $data
 * @return string
 */
function sanitizeInput(string $data): string {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * 验证邮箱格式
 * @param string $email
 * @return bool
 */
function isValidEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * 生成安全的随机字符串
 * @param int $length
 * @return string
 */
function generateRandomString(int $length = 32): string {
    return bin2hex(random_bytes($length / 2));
}

/**
 * 生成预订编号
 * @return string
 */
function generateBookingNumber(): string {
    $prefix = 'BK';
    $date = date('Ymd');
    $random = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6));
    return $prefix . $date . $random;
}

/**
 * ============================================
 * 会话和认证相关函数
 * ============================================
 */

/**
 * 检查用户是否已登录
 * @return bool
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
}

/**
 * 检查用户是否为管理员
 * @return bool
 */
function isAdmin(): bool {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * 获取当前登录用户ID
 * @return int|null
 */
function getCurrentUserId(): ?int {
    return $_SESSION['user_id'] ?? null;
}

/**
 * 获取当前登录用户信息
 * @return array|null
 */
function getCurrentUser(): ?array {
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? '',
        'email' => $_SESSION['email'] ?? '',
        'role' => $_SESSION['user_role'] ?? 'user',
        'first_name' => $_SESSION['first_name'] ?? '',
        'last_name' => $_SESSION['last_name'] ?? ''
    ];
}

/**
 * 要求用户登录，未登录则重定向
 * @param string $redirectUrl
 */
function requireLogin(string $redirectUrl = '/login.php'): void {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header("Location: $redirectUrl");
        exit;
    }
}

/**
 * 要求管理员权限，无权限则重定向
 * @param string $redirectUrl
 */
function requireAdmin(string $redirectUrl = '/'): void {
    if (!isAdmin()) {
        $_SESSION['error_message'] = '您没有权限访问此页面';
        header("Location: $redirectUrl");
        exit;
    }
}

/**
 * 设置闪存消息
 * @param string $type 消息类型: success, error, warning, info
 * @param string $message
 */
function setFlashMessage(string $type, string $message): void {
    $_SESSION['flash_messages'][] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * 获取并清除闪存消息
 * @return array
 */
function getFlashMessages(): array {
    $messages = $_SESSION['flash_messages'] ?? [];
    unset($_SESSION['flash_messages']);
    return $messages;
}

/**
 * 显示闪存消息（HTML格式）
 * @return string
 */
function displayFlashMessages(): string {
    $messages = getFlashMessages();
    if (empty($messages)) {
        return '';
    }
    
    $html = '<div class="flash-messages">';
    foreach ($messages as $msg) {
        $class = 'alert-' . $msg['type'];
        $html .= '<div class="alert ' . $class . ' alert-dismissible fade show" role="alert">';
        $html .= e($msg['message']);
        $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        $html .= '</div>';
    }
    $html .= '</div>';
    return $html;
}

/**
 * ============================================
 * 格式化相关函数
 * ============================================
 */

/**
 * 格式化货币
 * @param float $amount
 * @param string $currency
 * @return string
 */
function formatCurrency(float $amount, string $currency = 'CNY'): string {
    $symbols = [
        'CNY' => '¥',
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        'JPY' => '¥'
    ];
    $symbol = $symbols[$currency] ?? '¥';
    return $symbol . number_format($amount, 2);
}

/**
 * 格式化日期
 * @param string $date
 * @param string $format
 * @return string
 */
function formatDate(string $date, string $format = 'Y年m月d日'): string {
    $timestamp = strtotime($date);
    return $timestamp ? date($format, $timestamp) : $date;
}

/**
 * 格式化日期时间
 * @param string $datetime
 * @param string $format
 * @return string
 */
function formatDateTime(string $datetime, string $format = 'Y年m月d日 H:i'): string {
    $timestamp = strtotime($datetime);
    return $timestamp ? date($format, $timestamp) : $datetime;
}

/**
 * 计算两个日期之间的天数
 * @param string $startDate
 * @param string $endDate
 * @return int
 */
function daysBetween(string $startDate, string $endDate): int {
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    $interval = $start->diff($end);
    return $interval->days;
}

/**
 * 截断文本
 * @param string $text
 * @param int $length
 * @param string $suffix
 * @return string
 */
function truncateText(string $text, int $length = 100, string $suffix = '...'): string {
    if (mb_strlen($text, 'UTF-8') <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length, 'UTF-8') . $suffix;
}

/**
 * 生成星级评分HTML
 * @param float $rating
 * @param int $maxStars
 * @return string
 */
function generateStarRating(float $rating, int $maxStars = 5): string {
    $html = '<div class="star-rating">';
    for ($i = 1; $i <= $maxStars; $i++) {
        if ($i <= $rating) {
            $html .= '<i class="fas fa-star text-warning"></i>';
        } elseif ($i - 0.5 <= $rating) {
            $html .= '<i class="fas fa-star-half-alt text-warning"></i>';
        } else {
            $html .= '<i class="far fa-star text-warning"></i>';
        }
    }
    $html .= '</div>';
    return $html;
}

/**
 * ============================================
 * URL和重定向相关函数
 * ============================================
 */

/**
 * 获取网站基础URL
 * @return string
 */
function baseUrl(): string {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $script = dirname($_SERVER['SCRIPT_NAME']);
    return rtrim($protocol . '://' . $host . $script, '/');
}

/**
 * 获取资源URL
 * @param string $path
 * @return string
 */
function assetUrl(string $path): string {
    return baseUrl() . '/' . ltrim($path, '/');
}

/**
 * 安全重定向
 * @param string $url
 */
function redirect(string $url): void {
    // 防止开放式重定向攻击
    if (!preg_match('#^https?://#i', $url)) {
        $url = '/' . ltrim($url, '/');
    }
    header("Location: $url");
    exit;
}

/**
 * ============================================
 * 文件上传相关函数
 * ============================================
 */

/**
 * 验证上传文件
 * @param array $file $_FILES数组中的文件项
 * @param array $allowedTypes 允许的文件类型
 * @param int $maxSize 最大文件大小（字节）
 * @return array [success, message, path]
 */
function validateUpload(array $file, array $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'], int $maxSize = 5242880): array {
    // 检查上传错误
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => '文件大小超过服务器限制',
            UPLOAD_ERR_FORM_SIZE => '文件大小超过表单限制',
            UPLOAD_ERR_PARTIAL => '文件部分上传失败',
            UPLOAD_ERR_NO_FILE => '没有文件被上传',
            UPLOAD_ERR_NO_TMP_DIR => '缺少临时文件夹',
            UPLOAD_ERR_CANT_WRITE => '文件写入失败',
            UPLOAD_ERR_EXTENSION => '文件上传被扩展阻止'
        ];
        return ['success' => false, 'message' => $errorMessages[$file['error']] ?? '未知上传错误'];
    }

    // 检查文件大小
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => '文件大小超过限制（最大' . ($maxSize / 1048576) . 'MB）'];
    }

    // 检查文件类型
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowedMimes = [
        'jpg' => ['image/jpeg', 'image/jpg'],
        'jpeg' => ['image/jpeg', 'image/jpg'],
        'png' => ['image/png'],
        'gif' => ['image/gif'],
        'pdf' => ['application/pdf']
    ];

    $isValidType = false;
    foreach ($allowedTypes as $type) {
        if (isset($allowedMimes[$type]) && in_array($mimeType, $allowedMimes[$type])) {
            $isValidType = true;
            break;
        }
    }

    if (!$isValidType) {
        return ['success' => false, 'message' => '不支持的文件类型'];
    }

    return ['success' => true, 'message' => '验证通过'];
}

/**
 * 移动上传文件
 * @param array $file $_FILES数组中的文件项
 * @param string $destination 目标目录
 * @param string|null $filename 自定义文件名（不含扩展名）
 * @return array [success, message, filename]
 */
function moveUploadedFile(array $file, string $destination, ?string $filename = null): array {
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if ($filename === null) {
        $filename = uniqid() . '_' . bin2hex(random_bytes(8));
    }
    
    $filename = preg_replace('/[^a-zA-Z0-9_-]/', '', $filename);
    $fullFilename = $filename . '.' . $extension;
    $targetPath = rtrim($destination, '/') . '/' . $fullFilename;

    // 确保目录存在
    if (!is_dir($destination)) {
        mkdir($destination, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'message' => '上传成功', 'filename' => $fullFilename];
    }

    return ['success' => false, 'message' => '文件移动失败'];
}

/**
 * ============================================
 * 分页相关函数
 * ============================================
 */

/**
 * 生成分页数据
 * @param int $total 总记录数
 * @param int $currentPage 当前页
 * @param int $perPage 每页记录数
 * @return array
 */
function paginate(int $total, int $currentPage = 1, int $perPage = 12): array {
    $totalPages = max(1, ceil($total / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;

    return [
        'total' => $total,
        'per_page' => $perPage,
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'offset' => $offset,
        'has_previous' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages,
        'previous_page' => $currentPage - 1,
        'next_page' => $currentPage + 1
    ];
}

/**
 * 生成分页链接HTML
 * @param array $pagination 分页数据
 * @param string $baseUrl 基础URL
 * @return string
 */
function generatePaginationLinks(array $pagination, string $baseUrl): string {
    if ($pagination['total_pages'] <= 1) {
        return '';
    }

    $html = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center">';

    // 上一页
    if ($pagination['has_previous']) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . $pagination['previous_page'] . '">上一页</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">上一页</span></li>';
    }

    // 页码
    $startPage = max(1, $pagination['current_page'] - 2);
    $endPage = min($pagination['total_pages'], $pagination['current_page'] + 2);

    if ($startPage > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=1">1</a></li>';
        if ($startPage > 2) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }

    for ($i = $startPage; $i <= $endPage; $i++) {
        if ($i === $pagination['current_page']) {
            $html .= '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
        } else {
            $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . $i . '">' . $i . '</a></li>';
        }
    }

    if ($endPage < $pagination['total_pages']) {
        if ($endPage < $pagination['total_pages'] - 1) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . $pagination['total_pages'] . '">' . $pagination['total_pages'] . '</a></li>';
    }

    // 下一页
    if ($pagination['has_next']) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . $pagination['next_page'] . '">下一页</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">下一页</span></li>';
    }

    $html .= '</ul></nav>';
    return $html;
}

/**
 * ============================================
 * 调试和日志函数
 * ============================================
 */

/**
 * 记录错误日志
 * @param string $message
 * @param array $context
 */
function logError(string $message, array $context = []): void {
    $logFile = __DIR__ . '/../logs/error.log';
    $logDir = dirname($logFile);
    
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }

    $timestamp = date('Y-m-d H:i:s');
    $contextStr = empty($context) ? '' : ' | Context: ' . json_encode($context, JSON_UNESCAPED_UNICODE);
    $logMessage = "[$timestamp] $message$contextStr" . PHP_EOL;
    
    error_log($logMessage, 3, $logFile);
}

/**
 * 调试输出（仅开发环境使用）
 * @param mixed $data
 * @param bool $die
 */
function dd($data, bool $die = true): void {
    echo '<pre style="background:#f5f5f5;padding:15px;border:1px solid #ddd;overflow:auto;">';
    var_dump($data);
    echo '</pre>';
    if ($die) {
        exit;
    }
}
