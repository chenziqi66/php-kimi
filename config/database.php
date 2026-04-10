<?php
/**
 * 数据库配置文件
 * 包含数据库连接参数和PDO实例创建
 */

// 防止直接访问
if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}

// 数据库配置 - 支持环境变量（Docker 环境）
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'vacation_db');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// 数据库连接类
class Database {
    private static ?PDO $instance = null;

    /**
     * 获取PDO数据库连接实例（单例模式）
     * @return PDO
     * @throws PDOException
     */
    public static function getInstance(): PDO {
        if (self::$instance === null) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET . " COLLATE utf8mb4_unicode_ci"
                ];
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                error_log("数据库连接失败: " . $e->getMessage());
                throw new PDOException("数据库连接失败，请稍后重试");
            }
        }
        return self::$instance;
    }

    /**
     * 防止克隆
     */
    private function __clone() {}

    /**
     * 防止反序列化
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

/**
 * 获取数据库连接
 * @return PDO
 */
function getDB(): PDO {
    return Database::getInstance();
}
