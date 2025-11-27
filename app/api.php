<?php
/**
 * API Router - Xử lý các request CRUD và truy vấn
 */

// Force UTF-8 encoding
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/models/GlobalView.php';

$globalView = new GlobalView();

// Lấy method và action
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        // ==================== DOIBONG ====================
        case 'getDoiBong':
            $maDB = $_GET['maDB'] ?? null;
            $result = $globalView->getDoiBong($maDB);
            echo json_encode(['success' => true, 'data' => $result], JSON_UNESCAPED_UNICODE);
            break;

        case 'insertDoiBong':
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $globalView->insertDoiBong($data['maDB'], $data['tenDB'], $data['clb'], $data['vung']);
            echo json_encode(['success' => true, 'message' => 'Thêm đội bóng thành công'], JSON_UNESCAPED_UNICODE);
            break;

        case 'updateDoiBong':
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $globalView->updateDoiBong($data['maDB'], $data['tenDB'], $data['clb'], $data['vung']);
            echo json_encode(['success' => true, 'message' => 'Cập nhật đội bóng thành công'], JSON_UNESCAPED_UNICODE);
            break;

        case 'deleteDoiBong':
            $data = json_decode(file_get_contents('php://input'), true);
            $maDB = $data['maDB'] ?? '';
            if (empty($maDB)) {
                throw new Exception('MaDB không được để trống');
            }
            $result = $globalView->deleteDoiBong($maDB);
            echo json_encode(['success' => true, 'message' => 'Xóa đội bóng thành công'], JSON_UNESCAPED_UNICODE);
            break;

        // ==================== CAUTHU ====================
        case 'getCauThu':
            $maCT = $_GET['maCT'] ?? null;
            $maDB = $_GET['maDB'] ?? null;
            $result = $globalView->getCauThu($maCT, $maDB);
            echo json_encode(['success' => true, 'data' => $result], JSON_UNESCAPED_UNICODE);
            break;

        case 'insertCauThu':
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $globalView->insertCauThu($data['maCT'], $data['hoTen'], $data['maDB']);
            echo json_encode(['success' => true, 'message' => 'Thêm cầu thủ thành công'], JSON_UNESCAPED_UNICODE);
            break;

        case 'updateCauThu':
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $globalView->updateCauThu($data['maCT'], $data['hoTen'], $data['maDB']);
            echo json_encode(['success' => true, 'message' => 'Cập nhật cầu thủ thành công'], JSON_UNESCAPED_UNICODE);
            break;

        case 'deleteCauThu':
            $data = json_decode(file_get_contents('php://input'), true);
            $maCT = $data['maCT'] ?? '';
            if (empty($maCT)) {
                throw new Exception('MaCT không được để trống');
            }
            $result = $globalView->deleteCauThu($maCT);
            echo json_encode(['success' => true, 'message' => 'Xóa cầu thủ thành công'], JSON_UNESCAPED_UNICODE);
            break;

        // ==================== TRANDAU ====================
        case 'getTranDau':
            $maTD = $_GET['maTD'] ?? null;
            $result = $globalView->getTranDau($maTD);
            echo json_encode(['success' => true, 'data' => $result], JSON_UNESCAPED_UNICODE);
            break;

        case 'insertTranDau':
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $globalView->insertTranDau($data['maTD'], $data['maDB1'], $data['maDB2'], $data['trongTai'], $data['sanDau']);
            echo json_encode(['success' => true, 'message' => 'Thêm trận đấu thành công'], JSON_UNESCAPED_UNICODE);
            break;

        case 'updateTranDau':
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $globalView->updateTranDau($data['maTD'], $data['maDB1'], $data['maDB2'], $data['trongTai'], $data['sanDau']);
            echo json_encode(['success' => true, 'message' => 'Cập nhật trận đấu thành công'], JSON_UNESCAPED_UNICODE);
            break;

        case 'deleteTranDau':
            $data = json_decode(file_get_contents('php://input'), true);
            $maTD = $data['maTD'] ?? '';
            if (empty($maTD)) {
                throw new Exception('MaTD không được để trống');
            }
            $result = $globalView->deleteTranDau($maTD);
            echo json_encode(['success' => true, 'message' => 'Xóa trận đấu thành công'], JSON_UNESCAPED_UNICODE);
            break;

        // ==================== THAMGIA ====================
        case 'getThamGia':
            $maTD = $_GET['maTD'] ?? null;
            $maCT = $_GET['maCT'] ?? null;
            $result = $globalView->getThamGia($maTD, $maCT);
            echo json_encode(['success' => true, 'data' => $result], JSON_UNESCAPED_UNICODE);
            break;

        case 'insertThamGia':
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $globalView->insertThamGia($data['maTD'], $data['maCT'], $data['soTrai']);
            echo json_encode(['success' => true, 'message' => 'Thêm thông tin tham gia thành công'], JSON_UNESCAPED_UNICODE);
            break;

        case 'updateThamGia':
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $globalView->updateThamGia($data['maTD'], $data['maCT'], $data['soTrai']);
            echo json_encode(['success' => true, 'message' => 'Cập nhật thông tin tham gia thành công'], JSON_UNESCAPED_UNICODE);
            break;

        case 'deleteThamGia':
            $data = json_decode(file_get_contents('php://input'), true);
            $maTD = $data['maTD'] ?? '';
            $maCT = $data['maCT'] ?? '';
            if (empty($maTD) || empty($maCT)) {
                throw new Exception('MaTD và MaCT không được để trống');
            }
            $result = $globalView->deleteThamGia($maTD, $maCT);
            echo json_encode(['success' => true, 'message' => 'Xóa thông tin tham gia thành công'], JSON_UNESCAPED_UNICODE);
            break;

        // ==================== TRUY VẤN ĐẶC BIỆT ====================
        case 'vuaPhaLuoi':
            $result = $globalView->getCauThuVuaPhaLuoi();
            echo json_encode(['success' => true, 'data' => $result], JSON_UNESCAPED_UNICODE);
            break;

        case 'tranDauTheoCauThuTrongTai':
            $hoTen = $_GET['hoTen'] ?? '';
            $trongTai = $_GET['trongTai'] ?? '';
            $result = $globalView->getTranDauTheoCauThuVaTrongTai($hoTen, $trongTai);
            echo json_encode(['success' => true, 'data' => $result], JSON_UNESCAPED_UNICODE);
            break;

        case 'kiemTraCungCLB':
            $hoTen1 = $_GET['hoTen1'] ?? '';
            $hoTen2 = $_GET['hoTen2'] ?? '';
            $result = $globalView->kiemTraCungCauLacBo($hoTen1, $hoTen2);
            echo json_encode(['success' => true, 'data' => $result], JSON_UNESCAPED_UNICODE);
            break;

        // ==================== MONGODB STATS ====================
        case 'getMongoStats':
            $logger = new MongoLogger();
            
            // Get total count
            $query = new MongoDB\Driver\Query([]);
            $cursor = DatabaseConfig::getMongoClient()->executeQuery('distributed_db_logs.operation_logs', $query);
            $total = iterator_count($cursor);
            
            // Get stats by operation
            $pipeline = [
                ['$group' => [
                    '_id' => '$operation',
                    'count' => ['$sum' => 1]
                ]]
            ];
            
            $command = new MongoDB\Driver\Command([
                'aggregate' => 'operation_logs',
                'pipeline' => $pipeline,
                'cursor' => new stdClass,
            ]);
            
            $statsCursor = DatabaseConfig::getMongoClient()->executeCommand('distributed_db_logs', $command);
            $stats = [];
            
            foreach ($statsCursor as $stat) {
                $stats[$stat->_id] = $stat->count;
            }
            
            $result = [
                'total' => $total,
                'insert' => $stats['INSERT'] ?? 0,
                'update' => $stats['UPDATE'] ?? 0,
                'delete' => $stats['DELETE'] ?? 0,
                'status' => 'online'
            ];
            
            echo json_encode(['success' => true, 'data' => $result], JSON_UNESCAPED_UNICODE);
            break;

        // ==================== SITE HEALTH CHECK ====================
        case 'checkSiteHealth':
            $health = [
                'site_a' => ['status' => 'offline', 'response_time' => 0, 'last_check' => time()],
                'site_b' => ['status' => 'offline', 'response_time' => 0, 'last_check' => time()],
                'site_global' => ['status' => 'offline', 'response_time' => 0, 'last_check' => time()],
                'mongodb' => ['status' => 'offline', 'response_time' => 0, 'last_check' => time()]
            ];
            
            // Check Site A
            try {
                $start = microtime(true);
                $conn = DatabaseConfig::getConnection('SITE_A');
                $conn->query('SELECT 1');
                $health['site_a']['status'] = 'online';
                $health['site_a']['response_time'] = round((microtime(true) - $start) * 1000, 2);
            } catch (Exception $e) {
                $health['site_a']['error'] = $e->getMessage();
            }
            
            // Check Site B
            try {
                $start = microtime(true);
                $conn = DatabaseConfig::getConnection('SITE_B');
                $conn->query('SELECT 1');
                $health['site_b']['status'] = 'online';
                $health['site_b']['response_time'] = round((microtime(true) - $start) * 1000, 2);
            } catch (Exception $e) {
                $health['site_b']['error'] = $e->getMessage();
            }
            
            // Check Site Global
            try {
                $start = microtime(true);
                $conn = DatabaseConfig::getConnection('SITE_GLOBAL');
                $conn->query('SELECT 1');
                $health['site_global']['status'] = 'online';
                $health['site_global']['response_time'] = round((microtime(true) - $start) * 1000, 2);
            } catch (Exception $e) {
                $health['site_global']['error'] = $e->getMessage();
            }
            
            // Check MongoDB
            try {
                $start = microtime(true);
                $manager = DatabaseConfig::getMongoClient();
                $query = new MongoDB\Driver\Query([], ['limit' => 1]);
                $manager->executeQuery('distributed_db_logs.operation_logs', $query);
                $health['mongodb']['status'] = 'online';
                $health['mongodb']['response_time'] = round((microtime(true) - $start) * 1000, 2);
            } catch (Exception $e) {
                $health['mongodb']['error'] = $e->getMessage();
            }
            
            echo json_encode(['success' => true, 'data' => $health], JSON_UNESCAPED_UNICODE);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Action không hợp lệ'], JSON_UNESCAPED_UNICODE);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
