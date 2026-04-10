# 梦想度假 - 度假套餐预订网站

一个功能完整的度假套餐预订网站，使用 PHP + MySQL 开发，包含用户注册登录、套餐搜索、在线预订、评价系统和后台管理等功能。

## 功能特性

### 用户功能
- 用户注册和登录（支持记住我）
- 个人信息管理
- 度假套餐浏览和搜索（按目的地、日期、预算）
- 套餐详情查看
- 在线预订
- 订单管理
- 套餐收藏
- 评价系统

### 管理员功能
- 仪表盘统计
- 套餐管理（增删改查）
- 目的地管理
- 预订管理
- 用户管理
- 评价审核
- 系统设置

## 安全特性
- CSRF 防护
- XSS 防护（HTML 转义）
- SQL 注入防护（PDO 预处理语句）
- 密码哈希存储（bcrypt）
- 安全的 Cookie 设置
- 输入验证和过滤

## 系统要求

- PHP 8.0 或更高版本
- MySQL 5.7 或更高版本 / MariaDB 10.2+
- Apache/Nginx 服务器
- 启用 PDO 扩展
- 启用 mbstring 扩展

## 安装步骤

### 1. 下载并解压
将项目文件解压到网站根目录（如 `htdocs/vacation/` 或 `www/vacation/`）

### 2. 创建数据库
```sql
-- 使用 MySQL 命令行或 phpMyAdmin 执行
mysql -u root -p
CREATE DATABASE vacation_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. 导入数据库结构
```bash
# 使用命令行
mysql -u root -p vacation_db < database/vacation_db.sql

# 或使用 phpMyAdmin 导入 database/vacation_db.sql 文件
```

### 4. 配置数据库连接
编辑 `config/database.php` 文件，修改数据库连接参数：
```php
define('DB_HOST', 'localhost');      // 数据库主机
define('DB_NAME', 'vacation_db');    // 数据库名称
define('DB_USER', 'root');           // 数据库用户名
define('DB_PASS', '');               // 数据库密码
```

### 5. 创建图片目录
确保以下目录存在并有写入权限：
```
assets/images/packages/       # 套餐图片
assets/images/destinations/   # 目的地图片
assets/images/avatars/        # 用户头像
logs/                         # 日志文件
```

### 6. 默认管理员账户
- 用户名: `admin`
- 密码: `admin123`

**注意：** 请在首次登录后立即修改默认密码！

## 目录结构

```
vacation/
├── admin/                  # 后台管理
│   ├── includes/          # 后台模板文件
│   ├── index.php          # 管理首页
│   ├── bookings.php       # 预订管理
│   ├── packages.php       # 套餐管理
│   ├── destinations.php   # 目的地管理
│   ├── users.php          # 用户管理
│   └── reviews.php        # 评价管理
├── assets/                # 静态资源
│   ├── css/              # 样式文件
│   ├── js/               # JavaScript 文件
│   └── images/           # 图片文件
├── config/               # 配置文件
│   └── database.php      # 数据库配置
├── database/             # 数据库文件
│   └── vacation_db.sql   # 数据库结构
├── includes/             # 公共包含文件
│   ├── functions.php     # 工具函数
│   ├── auth.php          # 认证函数
│   ├── header.php        # 页面头部
│   └── footer.php        # 页面底部
├── index.php             # 首页
├── login.php             # 登录页面
├── register.php          # 注册页面
├── logout.php            # 登出处理
├── packages.php          # 套餐列表
├── package-detail.php    # 套餐详情
├── booking.php           # 预订页面
├── my-bookings.php       # 我的预订
├── profile.php           # 个人中心
└── README.md             # 项目说明
```

## 使用说明

### 前台使用
1. 访问网站首页浏览推荐套餐
2. 使用搜索功能按目的地、日期、预算筛选套餐
3. 注册/登录账户
4. 选择套餐并填写预订信息
5. 在"我的预订"中查看订单状态

### 后台管理
1. 访问 `admin/` 目录
2. 使用管理员账户登录
3. 在仪表盘查看统计数据
4. 管理套餐、目的地、预订、用户和评价

## 技术栈

- **后端**: PHP 8.0+
- **数据库**: MySQL 5.7+ / MariaDB 10.2+
- **前端**: HTML5, CSS3, JavaScript
- **CSS 框架**: Bootstrap 5
- **图标**: Font Awesome 6
- **字体**: Google Fonts (Noto Sans SC)

## 安全建议

1. 生产环境请修改默认管理员密码
2. 使用 HTTPS 协议
3. 定期备份数据库
4. 设置适当的文件权限（推荐 644 对于文件，755 对于目录）
5. 启用 PHP 的 `display_errors = Off` 生产环境
6. 配置 Web 服务器阻止对敏感目录的直接访问

## 许可证

本项目仅供学习和参考使用。

## 联系方式

如有问题或建议，请联系：contact@vacation.com
