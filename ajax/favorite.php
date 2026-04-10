<?php
/**
 * 收藏 AJAX 处理
 */
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../config/database.php';

// 设置 JSON 响应头
header('Content-Type: application/json');

// 需要登录
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => '请先登录']);
    exit;
}

// 获取参数
$packageId = isset($_POST['package_id']) ? (int)$_POST['package_id'] : 0;
$action = $_POST['action'] ?? '';

if ($packageId <= 0) {
    echo json_encode(['success' => false, 'message' => '无效的套餐ID']);
    exit;
}

try {
    $db = getDB();
    $userId = getCurrentUserId();
    
    if ($action === 'add') {
        // 添加收藏
        $stmt = $db->prepare("INSERT IGNORE INTO favorites (user_id, package_id) VALUES (?, ?)");
        $stmt->execute([$userId, $packageId]);
        echo json_encode(['success' => true, 'message' => '收藏成功']);
    } elseif ($action === 'remove') {
        // 移除收藏
        $stmt = $db->prepare("DELETE FROM favorites WHERE user_id = ? AND package_id = ?");
        $stmt->execute([$userId, $packageId]);
        echo json_encode(['success' => true, 'message' => '已取消收藏']);
    } else {
        echo json_encode(['success' => false, 'message' => '无效的操作']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => '操作失败']);
}
