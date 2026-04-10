<?php
/**
 * 取消预订处理
 */
require_once 'includes/functions.php';
require_once 'includes/auth.php';
require_once 'config/database.php';

// 需要登录
requireLogin('login.php');

// 获取预订ID
$bookingId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($bookingId <= 0) {
    setFlashMessage('error', '无效的预订ID');
    redirect('my-bookings.php');
}

try {
    $db = getDB();
    
    // 验证预订属于当前用户且状态为待确认
    $stmt = $db->prepare("
        SELECT id, status FROM bookings 
        WHERE id = ? AND user_id = ?
    ");
    $stmt->execute([$bookingId, getCurrentUserId()]);
    $booking = $stmt->fetch();
    
    if (!$booking) {
        setFlashMessage('error', '预订不存在');
        redirect('my-bookings.php');
    }
    
    if ($booking['status'] !== 'pending') {
        setFlashMessage('error', '只能取消待确认的预订');
        redirect('booking-detail.php?id=' . $bookingId);
    }
    
    // 更新预订状态为已取消
    $stmt = $db->prepare("
        UPDATE bookings 
        SET status = 'cancelled', cancelled_at = NOW() 
        WHERE id = ?
    ");
    $stmt->execute([$bookingId]);
    
    setFlashMessage('success', '预订已成功取消');
    
} catch (PDOException $e) {
    setFlashMessage('error', '取消预订失败，请稍后重试');
}

redirect('my-bookings.php');
