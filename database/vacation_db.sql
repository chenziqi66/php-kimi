-- 度假套餐网站数据库设计
-- 数据库名称: vacation_db
-- 创建日期: 2026-04-10
-- 字符集: utf8mb4_unicode_ci

-- 创建数据库
CREATE DATABASE IF NOT EXISTS vacation_db 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE vacation_db;

-- ============================================
-- 用户表 (users)
-- 存储注册用户的基本信息
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '用户ID，主键自增',
    username VARCHAR(50) NOT NULL UNIQUE COMMENT '用户名，唯一',
    email VARCHAR(100) NOT NULL UNIQUE COMMENT '电子邮箱，唯一',
    password_hash VARCHAR(255) NOT NULL COMMENT '密码哈希值（使用password_hash函数生成）',
    first_name VARCHAR(50) COMMENT '名字',
    last_name VARCHAR(50) COMMENT '姓氏',
    phone VARCHAR(20) COMMENT '联系电话',
    avatar VARCHAR(255) DEFAULT 'default-avatar.png' COMMENT '用户头像路径',
    role ENUM('user', 'admin') DEFAULT 'user' COMMENT '用户角色：普通用户或管理员',
    status ENUM('active', 'inactive', 'banned') DEFAULT 'active' COMMENT '账户状态',
    email_verified TINYINT(1) DEFAULT 0 COMMENT '邮箱是否已验证',
    remember_token VARCHAR(255) DEFAULT NULL COMMENT '记住我功能的token',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '更新时间',
    last_login TIMESTAMP NULL DEFAULT NULL COMMENT '最后登录时间',
    INDEX idx_email (email),
    INDEX idx_username (username),
    INDEX idx_role (role),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='用户表';

-- ============================================
-- 目的地表 (destinations)
-- 存储度假目的地信息
-- ============================================
CREATE TABLE IF NOT EXISTS destinations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '目的地ID',
    name VARCHAR(100) NOT NULL COMMENT '目的地名称',
    country VARCHAR(100) NOT NULL COMMENT '国家',
    city VARCHAR(100) NOT NULL COMMENT '城市',
    description TEXT COMMENT '目的地描述',
    image VARCHAR(255) COMMENT '目的地图片',
    climate VARCHAR(50) COMMENT '气候类型',
    best_time_to_visit VARCHAR(100) COMMENT '最佳旅游时间',
    popular_attractions TEXT COMMENT '热门景点（JSON格式）',
    status ENUM('active', 'inactive') DEFAULT 'active' COMMENT '状态',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_country (country),
    INDEX idx_city (city),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='目的地表';

-- ============================================
-- 度假套餐表 (vacation_packages)
-- 存储度假套餐信息
-- ============================================
CREATE TABLE IF NOT EXISTS vacation_packages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '套餐ID',
    title VARCHAR(200) NOT NULL COMMENT '套餐标题',
    destination_id INT UNSIGNED NOT NULL COMMENT '目的地ID',
    description TEXT COMMENT '套餐描述',
    short_description VARCHAR(500) COMMENT '简短描述',
    duration_days INT UNSIGNED NOT NULL COMMENT '行程天数',
    max_guests INT UNSIGNED DEFAULT 10 COMMENT '最大客人数',
    price_per_person DECIMAL(10, 2) NOT NULL COMMENT '每人价格',
    original_price DECIMAL(10, 2) COMMENT '原价（用于显示折扣）',
    accommodation_type VARCHAR(50) COMMENT '住宿类型',
    includes TEXT COMMENT '包含服务（JSON格式）',
    excludes TEXT COMMENT '不包含服务（JSON格式）',
    itinerary TEXT COMMENT '行程安排（JSON格式）',
    images TEXT COMMENT '套餐图片（JSON数组）',
    featured_image VARCHAR(255) COMMENT '特色图片',
    tags VARCHAR(255) COMMENT '标签（逗号分隔）',
    rating DECIMAL(2, 1) DEFAULT 0 COMMENT '平均评分',
    review_count INT UNSIGNED DEFAULT 0 COMMENT '评价数量',
    available_from DATE COMMENT '可预订开始日期',
    available_until DATE COMMENT '可预订结束日期',
    status ENUM('active', 'inactive', 'sold_out') DEFAULT 'active' COMMENT '状态',
    is_featured TINYINT(1) DEFAULT 0 COMMENT '是否推荐',
    created_by INT UNSIGNED COMMENT '创建者ID',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_destination (destination_id),
    INDEX idx_price (price_per_person),
    INDEX idx_status (status),
    INDEX idx_featured (is_featured),
    INDEX idx_available_dates (available_from, available_until)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='度假套餐表';

-- ============================================
-- 预订表 (bookings)
-- 存储用户预订信息
-- ============================================
CREATE TABLE IF NOT EXISTS bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '预订ID',
    booking_number VARCHAR(20) NOT NULL UNIQUE COMMENT '预订编号（唯一）',
    user_id INT UNSIGNED NOT NULL COMMENT '用户ID',
    package_id INT UNSIGNED NOT NULL COMMENT '套餐ID',
    destination_id INT UNSIGNED NOT NULL COMMENT '目的地ID',
    check_in_date DATE NOT NULL COMMENT '入住日期',
    check_out_date DATE NOT NULL COMMENT '退房日期',
    guests INT UNSIGNED NOT NULL COMMENT '客人数',
    guest_details TEXT COMMENT '客人详细信息（JSON格式）',
    total_price DECIMAL(10, 2) NOT NULL COMMENT '总价',
    discount_amount DECIMAL(10, 2) DEFAULT 0 COMMENT '折扣金额',
    final_price DECIMAL(10, 2) NOT NULL COMMENT '最终价格',
    special_requests TEXT COMMENT '特殊要求',
    status ENUM('pending', 'confirmed', 'cancelled', 'completed', 'refunded') DEFAULT 'pending' COMMENT '预订状态',
    payment_status ENUM('pending', 'paid', 'partial', 'refunded', 'failed') DEFAULT 'pending' COMMENT '支付状态',
    payment_method VARCHAR(50) COMMENT '支付方式',
    payment_date TIMESTAMP NULL DEFAULT NULL COMMENT '支付时间',
    cancellation_reason TEXT COMMENT '取消原因',
    cancelled_at TIMESTAMP NULL DEFAULT NULL COMMENT '取消时间',
    notes TEXT COMMENT '管理员备注',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES vacation_packages(id) ON DELETE CASCADE,
    FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE,
    INDEX idx_booking_number (booking_number),
    INDEX idx_user (user_id),
    INDEX idx_package (package_id),
    INDEX idx_status (status),
    INDEX idx_dates (check_in_date, check_out_date),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='预订表';

-- ============================================
-- 评价表 (reviews)
-- 存储用户对套餐的评价
-- ============================================
CREATE TABLE IF NOT EXISTS reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '评价ID',
    user_id INT UNSIGNED NOT NULL COMMENT '用户ID',
    package_id INT UNSIGNED NOT NULL COMMENT '套餐ID',
    booking_id INT UNSIGNED COMMENT '关联的预订ID',
    rating TINYINT UNSIGNED NOT NULL COMMENT '评分（1-5）',
    title VARCHAR(200) COMMENT '评价标题',
    content TEXT COMMENT '评价内容',
    pros TEXT COMMENT '优点',
    cons TEXT COMMENT '缺点',
    is_recommended TINYINT(1) DEFAULT NULL COMMENT '是否推荐',
    helpful_count INT UNSIGNED DEFAULT 0 COMMENT '有用数',
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending' COMMENT '审核状态',
    admin_response TEXT COMMENT '管理员回复',
    responded_at TIMESTAMP NULL DEFAULT NULL COMMENT '回复时间',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES vacation_packages(id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_package (package_id),
    INDEX idx_rating (rating),
    INDEX idx_status (status),
    UNIQUE KEY unique_user_package_review (user_id, package_id) COMMENT '每个用户对每个套餐只能评价一次'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='评价表';

-- ============================================
-- 收藏表 (favorites)
-- 存储用户收藏的套餐
-- ============================================
CREATE TABLE IF NOT EXISTS favorites (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL COMMENT '用户ID',
    package_id INT UNSIGNED NOT NULL COMMENT '套餐ID',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES vacation_packages(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_favorite (user_id, package_id) COMMENT '防止重复收藏'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='收藏表';

-- ============================================
-- 管理员操作日志表 (admin_logs)
-- 记录管理员的重要操作
-- ============================================
CREATE TABLE IF NOT EXISTS admin_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id INT UNSIGNED NOT NULL COMMENT '管理员ID',
    action VARCHAR(100) NOT NULL COMMENT '操作类型',
    table_name VARCHAR(50) COMMENT '操作的表名',
    record_id INT UNSIGNED COMMENT '操作的记录ID',
    old_values TEXT COMMENT '修改前的值（JSON）',
    new_values TEXT COMMENT '修改后的值（JSON）',
    ip_address VARCHAR(45) COMMENT 'IP地址',
    user_agent TEXT COMMENT '用户代理',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_admin (admin_id),
    INDEX idx_action (action),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='管理员操作日志表';

-- ============================================
-- 系统设置表 (settings)
-- 存储网站配置信息
-- ============================================
CREATE TABLE IF NOT EXISTS settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE COMMENT '设置键',
    setting_value TEXT COMMENT '设置值',
    description VARCHAR(255) COMMENT '设置描述',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='系统设置表';

-- ============================================
-- 插入默认数据
-- ============================================

-- 插入默认管理员账户（密码: admin123）
INSERT INTO users (username, email, password_hash, first_name, last_name, role, status, email_verified) VALUES
('admin', 'admin@vacation.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '系统', '管理员', 'admin', 'active', 1);

-- 插入示例目的地
INSERT INTO destinations (name, country, city, description, climate, best_time_to_visit, popular_attractions) VALUES
('马尔代夫度假村', '马尔代夫', '马累', '热带天堂，拥有世界上最美丽的海滩和珊瑚礁', '热带海洋性气候', '11月至次年4月', '["白沙滩", "珊瑚礁潜水", "水上别墅", "日落巡航"]'),
('巴厘岛度假', '印度尼西亚', '巴厘岛', '印尼最著名的度假胜地，文化与自然的完美结合', '热带气候', '4月至10月', '["乌布梯田", "海神庙", "库塔海滩", "圣泉寺"]'),
('普吉岛之旅', '泰国', '普吉岛', '泰国最大的岛屿，以美丽的海滩和丰富的夜生活闻名', '热带季风气候', '11月至次年2月', '["芭东海滩", "皮皮岛", "大佛", "幻多奇乐园"]'),
('三亚度假', '中国', '三亚', '中国最著名的热带海滨旅游城市', '热带海洋性气候', '10月至次年4月', '["亚龙湾", "天涯海角", "南山寺", "蜈支洲岛"]'),
('夏威夷假期', '美国', '夏威夷', '太平洋上的天堂，火山与海滩的完美结合', '热带气候', '全年适宜', '["威基基海滩", "珍珠港", "火山国家公园", "波利尼西亚文化中心"]');

-- 插入示例度假套餐
INSERT INTO vacation_packages (
    title, destination_id, description, short_description, duration_days, 
    price_per_person, original_price, accommodation_type, includes, 
    tags, available_from, available_until, is_featured, created_by, status
) VALUES
('马尔代夫7日浪漫之旅', 1, '体验马尔代夫的奢华水上别墅，享受私人泳池和无敌海景。包含往返机票、全餐、水上活动和SPA体验。', '奢华水上别墅体验，包含全餐和水上活动', 7, 15800, 18800, '水上别墅', '["往返机票", "机场接送", "全餐", "水上活动", "SPA体验", "免费WiFi"]', '浪漫,蜜月,奢华', '2026-01-01', '2026-12-31', 1, 1, 'active'),

('巴厘岛5日文化探索', 2, '深入探索巴厘岛的文化与自然，参观古老的寺庙、梯田和火山。体验传统舞蹈和美食。', '文化与自然的完美结合，体验真正的巴厘岛', 5, 6800, 7800, '四星级酒店', '["往返机票", "酒店住宿", "早餐", "导游服务", "景点门票", "接送机"]', '文化,自然,家庭', '2026-01-01', '2026-12-31', 1, 1, 'active'),

('普吉岛6日海岛游', 3, '探索普吉岛的绝美海岛，包括皮皮岛、詹姆斯邦德岛等。享受浮潜、海钓和日落游船。', '探索绝美海岛，享受浮潜和海钓乐趣', 6, 5200, 6200, '海景度假村', '["往返机票", "酒店住宿", "早餐", "海岛游", "浮潜设备", "接送机"]', '海岛,浮潜,冒险', '2026-01-01', '2026-12-31', 0, 1, 'active'),

('三亚5日亲子度假', 4, '专为家庭设计的三亚度假套餐，包含亲子活动、水上乐园和海滩娱乐。', '专为家庭设计，丰富的亲子活动和娱乐', 5, 4500, 5500, '五星级度假酒店', '["往返机票", "酒店住宿", "早餐", "亲子活动", "水上乐园门票", "接送机"]', '亲子,家庭,海滩', '2026-01-01', '2026-12-31', 1, 1, 'active'),

('夏威夷10日深度游', 5, '全面探索夏威夷四大岛屿，体验火山、雨林、海滩和夏威夷文化。包含岛内航班和豪华住宿。', '探索夏威夷四大岛屿，体验真正的阿罗哈精神', 10, 25800, 29800, '豪华度假村', '["往返机票", "岛内航班", "豪华住宿", "全餐", "导游服务", "景点门票", "接送机"]', '深度游,奢华,文化', '2026-01-01', '2026-12-31', 1, 1, 'active'),

('马尔代夫5日经济套餐', 1, '体验马尔代夫美景的经济选择，入住沙滩别墅，享受美丽的海滩和清澈的海水。', '经济实惠的马尔代夫体验，沙滩别墅住宿', 5, 9800, 11800, '沙滩别墅', '["往返机票", "机场接送", "早餐", "浮潜设备", "免费WiFi"]', '经济,海滩,浮潜', '2026-01-01', '2026-12-31', 0, 1, 'active'),

('巴厘岛7日蜜月套餐', 2, '为新婚夫妇量身定制的蜜月套餐，包含浪漫晚餐、情侣SPA和私人导游。', '浪漫蜜月体验，专属情侣活动和浪漫晚餐', 7, 12800, 15800, '私人别墅', '["往返机票", "私人别墅", "全餐", "情侣SPA", "浪漫晚餐", "私人导游", "接送机"]', '蜜月,浪漫,奢华', '2026-01-01', '2026-12-31', 1, 1, 'active');

-- 插入系统设置
INSERT INTO settings (setting_key, setting_value, description) VALUES
('site_name', '梦想度假', '网站名称'),
('site_description', '您的专属度假套餐预订平台', '网站描述'),
('contact_email', 'contact@vacation.com', '联系邮箱'),
('contact_phone', '400-888-8888', '联系电话'),
('currency', 'CNY', '默认货币'),
('items_per_page', '12', '每页显示项目数'),
('enable_registration', '1', '是否允许注册'),
('enable_reviews', '1', '是否启用评价系统'),
('review_approval_required', '1', '评价是否需要审核'),
('booking_confirmation_required', '1', '预订是否需要确认'),
('smtp_host', '', 'SMTP服务器'),
('smtp_port', '587', 'SMTP端口'),
('smtp_username', '', 'SMTP用户名'),
('smtp_password', '', 'SMTP密码');

-- ============================================
-- 创建视图
-- ============================================

-- 套餐详情视图（包含目的地信息）
CREATE VIEW view_package_details AS
SELECT 
    vp.*,
    d.name AS destination_name,
    d.country,
    d.city,
    d.climate,
    d.best_time_to_visit
FROM vacation_packages vp
LEFT JOIN destinations d ON vp.destination_id = d.id;

-- 预订详情视图
CREATE VIEW view_booking_details AS
SELECT 
    b.*,
    u.username,
    u.email AS user_email,
    u.first_name,
    u.last_name,
    u.phone AS user_phone,
    vp.title AS package_title,
    d.name AS destination_name,
    d.country,
    d.city
FROM bookings b
LEFT JOIN users u ON b.user_id = u.id
LEFT JOIN vacation_packages vp ON b.package_id = vp.id
LEFT JOIN destinations d ON b.destination_id = d.id;

-- 评价详情视图
CREATE VIEW view_review_details AS
SELECT 
    r.*,
    u.username,
    u.first_name,
    u.last_name,
    u.avatar,
    vp.title AS package_title,
    d.name AS destination_name
FROM reviews r
LEFT JOIN users u ON r.user_id = u.id
LEFT JOIN vacation_packages vp ON r.package_id = vp.id
LEFT JOIN destinations d ON vp.destination_id = d.id;
