<?php
/**
 * MongoDB Logger - Ghi log tất cả các thao tác CRUD
 */

class MongoLogger {
    private $manager;
    private $collection = 'distributed_db_logs.operation_logs';

    public function __construct() {
        try {
            $this->manager = DatabaseConfig::getMongoClient();
        } catch (Exception $e) {
            error_log("MongoDB Logger Error: " . $e->getMessage());
        }
    }

    /**
     * Ghi log thao tác
     */
    public function log($operation, $table, $data, $site, $result = 'success', $error = null) {
        try {
            $logEntry = [
                'operation' => $operation,  // INSERT, UPDATE, DELETE, SELECT
                'table' => $table,
                'data' => $data,
                'site' => $site,
                'result' => $result,
                'error' => $error,
                'timestamp' => new MongoDB\BSON\UTCDateTime(),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
            ];

            $bulk = new MongoDB\Driver\BulkWrite;
            $bulk->insert($logEntry);
            
            $this->manager->executeBulkWrite($this->collection, $bulk);
            
            return true;
        } catch (Exception $e) {
            error_log("MongoDB Log Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Lấy logs gần nhất
     */
    public function getRecentLogs($limit = 100) {
        try {
            $filter = [];
            $options = [
                'sort' => ['timestamp' => -1],
                'limit' => $limit
            ];

            $query = new MongoDB\Driver\Query($filter, $options);
            $cursor = $this->manager->executeQuery($this->collection, $query);
            
            return $cursor->toArray();
        } catch (Exception $e) {
            error_log("MongoDB Get Logs Error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Lấy thống kê logs
     */
    public function getStats() {
        try {
            $pipeline = [
                [
                    '$group' => [
                        '_id' => ['operation' => '$operation', 'site' => '$site'],
                        'count' => ['$sum' => 1]
                    ]
                ]
            ];

            $command = new MongoDB\Driver\Command([
                'aggregate' => 'operation_logs',
                'pipeline' => $pipeline,
                'cursor' => new stdClass,
            ]);

            $cursor = $this->manager->executeCommand('distributed_db_logs', $command);
            return $cursor->toArray();
        } catch (Exception $e) {
            error_log("MongoDB Stats Error: " . $e->getMessage());
            return [];
        }
    }
}
