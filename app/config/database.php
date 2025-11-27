<?php
/**
 * Database Configuration và Connection Manager
 * Quản lý kết nối đến SQL Server sites và MongoDB
 * SỬ DỤNG TRIGGER-BASED FRAGMENTATION
 */

class DatabaseConfig {
    // Cấu hình Site A - Miền Bắc (SQL Server)
    const SITE_A = [
        'host' => 'sqlserver_site_a',
        'port' => '1433',
        'database' => 'SiteA_DB',
        'username' => 'sa',
        'password' => 'StrongPass123!'
    ];

    // Cấu hình Site B - Miền Nam (SQL Server)
    const SITE_B = [
        'host' => 'sqlserver_site_b',
        'port' => '1433',
        'database' => 'SiteB_DB',
        'username' => 'sa',
        'password' => 'StrongPass123!'
    ];

    // Cấu hình Site Global - TranDau, ThamGia, Triggers (SQL Server)
    const SITE_GLOBAL = [
        'host' => 'sqlserver_site_global',
        'port' => '1433',
        'database' => 'SiteGlobal_DB',
        'username' => 'sa',
        'password' => 'StrongPass123!'
    ];

    // Cấu hình MongoDB - Logging
    const MONGODB = [
        'host' => 'mongodb',
        'port' => '27017',
        'database' => 'distributed_db_logs'
    ];

    private static $connections = [];
    private static $mongoClient = null;

    /**
     * Lấy kết nối SQL Server theo site
     */
    public static function getConnection($site) {
        if (!isset(self::$connections[$site])) {
            $config = constant("self::$site");
            
            try {
                // SQL Server với UTF-8 encoding
                $dsn = "sqlsrv:Server={$config['host']},{$config['port']};Database={$config['database']};TrustServerCertificate=yes";
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    // PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8
                    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8
                ];
                $pdo = new PDO($dsn, $config['username'], $config['password'], $options);
                
                self::$connections[$site] = $pdo;
            } catch (PDOException $e) {
                throw new Exception("Lỗi kết nối $site: " . $e->getMessage());
            }
        }
        
        return self::$connections[$site];
    }

    /**
     * Lấy kết nối MongoDB
     */
    public static function getMongoClient() {
        if (self::$mongoClient === null) {
            try {
                $config = self::MONGODB;
                $uri = "mongodb://{$config['host']}:{$config['port']}";
                self::$mongoClient = new MongoDB\Driver\Manager($uri);
            } catch (Exception $e) {
                throw new Exception("Lỗi kết nối MongoDB: " . $e->getMessage());
            }
        }
        
        return self::$mongoClient;
    }

    /**
     * Xác định site dựa trên Vùng
     * CHÚ Ý: VỚI TRIGGER-BASED, TẤT CẢ INSERT/UPDATE/DELETE ĐI QUA SITE_GLOBAL
     * Site A và Site B CHỈ DÙNG ĐỂ QUERY (SELECT)
     */
    public static function getSiteByVung($vung) {
        if (empty($vung)) {
            throw new Exception("Vùng không được để trống");
        }
        
        $vung = trim($vung);
        
        if ($vung === 'Miền Bắc') {
            return 'SITE_A';
        } elseif ($vung === 'Miền Nam') {
            return 'SITE_B';
        } else {
            throw new Exception("Vùng không hợp lệ. Chỉ chấp nhận 'Miền Bắc' hoặc 'Miền Nam'");
        }
    }
    
    /**
     * Lấy Vùng từ MaDB (query trực tiếp từ Site A và Site B)
     */
    public static function getVungByMaDB($maDB) {
        if (empty($maDB)) {
            throw new Exception("MaDB không được để trống");
        }
        
        // Thử query từ Site A trước
        try {
            $connA = self::getConnection('SITE_A');
            $stmtA = $connA->prepare("SELECT Vung FROM DoiBong WHERE MaDB = ?");
            $stmtA->execute([$maDB]);
            $resultA = $stmtA->fetch();
            if ($resultA) {
                return $resultA['Vung'];
            }
        } catch (Exception $e) {
            // Ignore and try Site B
        }
        
        // Thử query từ Site B
        try {
            $connB = self::getConnection('SITE_B');
            $stmtB = $connB->prepare("SELECT Vung FROM DoiBong WHERE MaDB = ?");
            $stmtB->execute([$maDB]);
            $resultB = $stmtB->fetch();
            if ($resultB) {
                return $resultB['Vung'];
            }
        } catch (Exception $e) {
            throw new Exception("Lỗi query database: " . $e->getMessage());
        }
        
        throw new Exception("Không tìm thấy đội bóng $maDB");
    }
    
    /**
     * DEPRECATED: Dùng getVungByMaDB() thay thế
     */
    public static function getSiteByMaDB($maDB) {
        $vung = self::getVungByMaDB($maDB);
        return self::getSiteByVung($vung);
    }

    /**
     * Đóng tất cả kết nối
     */
    public static function closeAll() {
        self::$connections = [];
        self::$mongoClient = null;
    }
}

