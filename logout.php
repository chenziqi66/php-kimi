<?php
/**
 * 用户登出处理
 */
require_once 'includes/functions.php';
require_once 'includes/auth.php';

// 执行登出
logoutUser();

// 设置登出成功消息
setFlashMessage('success', '您已成功退出登录');

// 重定向到首页
redirect('index.php');
