<?php
/**
 * Global View Manager - Quản lý các view toàn cục
 * Thực hiện trong suốt phân mảnh và trong suốt vị trí
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/logger.php';

class GlobalView {
    private $logger;

    public function __construct() {
        $this->logger = new MongoLogger();
    }

    /**
     * VIEW TOÀN CỤC: DoiBong
     * UNION ALL dữ liệu từ Site A và Site B
     */
    public function getDoiBong($maDB = null) {
        try {
            $results = [];
            
            // Nếu có MaDB cụ thể, chỉ query site tương ứng
            if ($maDB !== null) {
                $site = DatabaseConfig::getSiteByMaDB($maDB);
                $conn = DatabaseConfig::getConnection($site);
                $stmt = $conn->prepare("SELECT * FROM DoiBong WHERE MaDB = :maDB");
                $stmt->execute(['maDB' => $maDB]);
                $results = $stmt->fetchAll();
                
                $this->logger->log('SELECT', 'DoiBong', ['MaDB' => $maDB], $site);
            } else {
                // Query từ cả 2 site và UNION
                $connA = DatabaseConfig::getConnection('SITE_A');
                $stmtA = $connA->query("SELECT * FROM DoiBong");
                $resultsA = $stmtA->fetchAll();
                
                $connB = DatabaseConfig::getConnection('SITE_B');
                $stmtB = $connB->query("SELECT * FROM DoiBong");
                $resultsB = $stmtB->fetchAll();
                
                $results = array_merge($resultsA, $resultsB);
                
                $this->logger->log('SELECT', 'DoiBong', ['type' => 'ALL'], 'GLOBAL');
            }
            
            return $results;
        } catch (Exception $e) {
            $this->logger->log('SELECT', 'DoiBong', [], 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * VIEW TOÀN CỤC: CauThu
     * UNION ALL dữ liệu từ Site A và Site B
     */
    public function getCauThu($maCT = null, $maDB = null) {
        try {
            $results = [];
            
            if ($maCT !== null) {
                // Query cả 2 site để tìm cầu thủ
                $connA = DatabaseConfig::getConnection('SITE_A');
                $stmtA = $connA->prepare("SELECT * FROM CauThu WHERE MaCT = :maCT");
                $stmtA->execute(['maCT' => $maCT]);
                $resultA = $stmtA->fetch();
                
                if ($resultA) {
                    $results = [$resultA];
                } else {
                    $connB = DatabaseConfig::getConnection('SITE_B');
                    $stmtB = $connB->prepare("SELECT * FROM CauThu WHERE MaCT = :maCT");
                    $stmtB->execute(['maCT' => $maCT]);
                    $resultB = $stmtB->fetch();
                    if ($resultB) {
                        $results = [$resultB];
                    }
                }
                
                $this->logger->log('SELECT', 'CauThu', ['MaCT' => $maCT], 'GLOBAL');
            } elseif ($maDB !== null) {
                // Query từ site cụ thể dựa trên MaDB
                $site = DatabaseConfig::getSiteByMaDB($maDB);
                $conn = DatabaseConfig::getConnection($site);
                $stmt = $conn->prepare("SELECT * FROM CauThu WHERE MaDB = :maDB");
                $stmt->execute(['maDB' => $maDB]);
                $results = $stmt->fetchAll();
                
                $this->logger->log('SELECT', 'CauThu', ['MaDB' => $maDB], $site);
            } else {
                // Query tất cả
                $connA = DatabaseConfig::getConnection('SITE_A');
                $stmtA = $connA->query("SELECT * FROM CauThu");
                $resultsA = $stmtA->fetchAll();
                
                $connB = DatabaseConfig::getConnection('SITE_B');
                $stmtB = $connB->query("SELECT * FROM CauThu");
                $resultsB = $stmtB->fetchAll();
                
                $results = array_merge($resultsA, $resultsB);
                
                $this->logger->log('SELECT', 'CauThu', ['type' => 'ALL'], 'GLOBAL');
            }
            
            return $results;
        } catch (Exception $e) {
            $this->logger->log('SELECT', 'CauThu', [], 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * VIEW TOÀN CỤC: TranDau
     * Dữ liệu từ Site Global
     */
    public function getTranDau($maTD = null) {
        try {
            $conn = DatabaseConfig::getConnection('SITE_GLOBAL');
            
            if ($maTD !== null) {
                $stmt = $conn->prepare("SELECT * FROM TranDau WHERE MaTD = :maTD");
                $stmt->execute(['maTD' => $maTD]);
                $results = $stmt->fetchAll();
            } else {
                $stmt = $conn->query("SELECT * FROM TranDau");
                $results = $stmt->fetchAll();
            }
            
            $this->logger->log('SELECT', 'TranDau', ['MaTD' => $maTD], 'SITE_GLOBAL');
            return $results;
        } catch (Exception $e) {
            $this->logger->log('SELECT', 'TranDau', [], 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * VIEW TOÀN CỤC: ThamGia
     * Dữ liệu từ Site Global
     */
    public function getThamGia($maTD = null, $maCT = null) {
        try {
            $conn = DatabaseConfig::getConnection('SITE_GLOBAL');
            
            if ($maTD !== null && $maCT !== null) {
                $stmt = $conn->prepare("SELECT * FROM ThamGia WHERE MaTD = :maTD AND MaCT = :maCT");
                $stmt->execute(['maTD' => $maTD, 'maCT' => $maCT]);
                $results = $stmt->fetchAll();
            } elseif ($maTD !== null) {
                $stmt = $conn->prepare("SELECT * FROM ThamGia WHERE MaTD = :maTD");
                $stmt->execute(['maTD' => $maTD]);
                $results = $stmt->fetchAll();
            } elseif ($maCT !== null) {
                $stmt = $conn->prepare("SELECT * FROM ThamGia WHERE MaCT = :maCT");
                $stmt->execute(['maCT' => $maCT]);
                $results = $stmt->fetchAll();
            } else {
                $stmt = $conn->query("SELECT * FROM ThamGia");
                $results = $stmt->fetchAll();
            }
            
            $this->logger->log('SELECT', 'ThamGia', ['MaTD' => $maTD, 'MaCT' => $maCT], 'SITE_GLOBAL');
            return $results;
        } catch (Exception $e) {
            $this->logger->log('SELECT', 'ThamGia', [], 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * INSERT DoiBong - 100% API routing
     */
    public function insertDoiBong($maDB, $tenDB, $clb, $vung) {
        try {
            if (!in_array($vung, ['Miền Bắc', 'Miền Nam'])) {
                throw new Exception("Vùng phải là 'Miền Bắc' hoặc 'Miền Nam'");
            }
            
            // Xác định site đích dựa trên vùng
            $targetSite = ($vung === 'Miền Bắc') ? 'SITE_A' : 'SITE_B';
            
            // Kiểm tra đội bóng đã tồn tại chưa (query trực tiếp từ site đích)
            $conn = DatabaseConfig::getConnection($targetSite);
            $stmtCheck = $conn->prepare("SELECT MaDB FROM DoiBong WHERE MaDB = ?");
            $stmtCheck->execute([$maDB]);
            if ($stmtCheck->fetch()) {
                throw new Exception("Mã đội bóng '$maDB' đã tồn tại. Vui lòng chọn mã khác.");
            }
            
            // Kiểm tra site còn lại (để đảm bảo không trùng cross-site)
            $otherSite = ($vung === 'Miền Bắc') ? 'SITE_B' : 'SITE_A';
            $connOther = DatabaseConfig::getConnection($otherSite);
            $stmtCheckOther = $connOther->prepare("SELECT MaDB FROM DoiBong WHERE MaDB = ?");
            $stmtCheckOther->execute([$maDB]);
            if ($stmtCheckOther->fetch()) {
                throw new Exception("Mã đội bóng '$maDB' đã tồn tại ở site khác. Vui lòng chọn mã khác.");
            }
            
            // INSERT trực tiếp vào Site A hoặc Site B
            $stmt = $conn->prepare("INSERT INTO DoiBong (MaDB, TenDB, CLB, Vung) VALUES (?, ?, ?, ?)");
            $result = $stmt->execute([$maDB, $tenDB, $clb, $vung]);
            
            $this->logger->log('INSERT', 'DoiBong', compact('maDB', 'tenDB', 'clb', 'vung'), $targetSite);
            return $result;
        } catch (Exception $e) {
            $this->logger->log('INSERT', 'DoiBong', compact('maDB', 'tenDB', 'clb', 'vung'), 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * UPDATE DoiBong - Ghi trực tiếp vào Site A/B và đồng bộ với Site Global
     */
    public function updateDoiBong($maDB, $tenDB, $clb, $vung) {
        try {
            if (!in_array($vung, ['Miền Bắc', 'Miền Nam'])) {
                throw new Exception("Vùng phải là 'Miền Bắc' hoặc 'Miền Nam'");
            }
            
            $currentVung = DatabaseConfig::getVungByMaDB($maDB);
            if ($currentVung !== $vung) {
                throw new Exception("Không thể thay đổi vùng của đội bóng. Vùng hiện tại: $currentVung");
            }
            
            // Xác định site đích
            $targetSite = ($vung === 'Miền Bắc') ? 'SITE_A' : 'SITE_B';
            
            // UPDATE trực tiếp vào Site A hoặc Site B
            $conn = DatabaseConfig::getConnection($targetSite);
            $stmt = $conn->prepare("UPDATE DoiBong SET TenDB = ?, CLB = ?, Vung = ? WHERE MaDB = ?");
            $result = $stmt->execute([$tenDB, $clb, $vung, $maDB]);
            
            $this->logger->log('UPDATE', 'DoiBong', compact('maDB', 'tenDB', 'clb', 'vung'), $targetSite);
            return $result;
        } catch (Exception $e) {
            $this->logger->log('UPDATE', 'DoiBong', compact('maDB', 'tenDB', 'clb', 'vung'), 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * DELETE DoiBong - Kiểm tra ràng buộc trước khi xóa
     */
    public function deleteDoiBong($maDB) {
        try {
            // Kiểm tra có cầu thủ trong đội không
            $cauThuList = $this->getCauThu(null, $maDB);
            if (!empty($cauThuList)) {
                throw new Exception("Không thể xóa đội bóng $maDB vì còn " . count($cauThuList) . " cầu thủ. Vui lòng xóa tất cả cầu thủ trước!");
            }
            
            // Kiểm tra đội có tham gia trận đấu nào không
            $connGlobal = DatabaseConfig::getConnection('SITE_GLOBAL');
            $stmtCheck = $connGlobal->prepare("SELECT COUNT(*) as total FROM TranDau WHERE MaDB1 = ? OR MaDB2 = ?");
            $stmtCheck->execute([$maDB, $maDB]);
            $checkResult = $stmtCheck->fetch();
            
            if ($checkResult['total'] > 0) {
                throw new Exception("Không thể xóa đội bóng $maDB vì đã tham gia " . $checkResult['total'] . " trận đấu!");
            }
            
            $site = DatabaseConfig::getSiteByMaDB($maDB);
            $conn = DatabaseConfig::getConnection($site);
            
            $stmt = $conn->prepare("DELETE FROM DoiBong WHERE MaDB = ?");
            $result = $stmt->execute([$maDB]);
            
            $this->logger->log('DELETE', 'DoiBong', ['MaDB' => $maDB], $site);
            return $result;
        } catch (Exception $e) {
            $this->logger->log('DELETE', 'DoiBong', ['MaDB' => $maDB], 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * INSERT CauThu - 100% API routing
     */
    public function insertCauThu($maCT, $hoTen, $maDB) {
        try {
            // Tìm đội bóng từ cả 2 site để xác định vùng
            $vung = null;
            $targetSite = null;
            
            // Thử Site A
            $connA = DatabaseConfig::getConnection('SITE_A');
            $stmtA = $connA->prepare("SELECT Vung FROM DoiBong WHERE MaDB = ?");
            $stmtA->execute([$maDB]);
            $resultA = $stmtA->fetch();
            
            if ($resultA) {
                $vung = $resultA['Vung'];
                $targetSite = 'SITE_A';
            } else {
                // Thử Site B
                $connB = DatabaseConfig::getConnection('SITE_B');
                $stmtB = $connB->prepare("SELECT Vung FROM DoiBong WHERE MaDB = ?");
                $stmtB->execute([$maDB]);
                $resultB = $stmtB->fetch();
                
                if ($resultB) {
                    $vung = $resultB['Vung'];
                    $targetSite = 'SITE_B';
                } else {
                    throw new Exception("Đội bóng $maDB không tồn tại");
                }
            }
            
            // Kiểm tra cầu thủ đã tồn tại chưa (query trực tiếp từ site đích)
            $conn = DatabaseConfig::getConnection($targetSite);
            $stmtCheck = $conn->prepare("SELECT MaCT FROM CauThu WHERE MaCT = ?");
            $stmtCheck->execute([$maCT]);
            if ($stmtCheck->fetch()) {
                throw new Exception("Mã cầu thủ '$maCT' đã tồn tại. Vui lòng chọn mã khác.");
            }
            
            // Kiểm tra site còn lại
            $otherSite = ($targetSite === 'SITE_A') ? 'SITE_B' : 'SITE_A';
            $connOther = DatabaseConfig::getConnection($otherSite);
            $stmtCheckOther = $connOther->prepare("SELECT MaCT FROM CauThu WHERE MaCT = ?");
            $stmtCheckOther->execute([$maCT]);
            if ($stmtCheckOther->fetch()) {
                throw new Exception("Mã cầu thủ '$maCT' đã tồn tại ở site khác. Vui lòng chọn mã khác.");
            }
            
            // INSERT trực tiếp vào Site A hoặc Site B
            $stmt = $conn->prepare("INSERT INTO CauThu (MaCT, HoTen, MaDB) VALUES (?, ?, ?)");
            $result = $stmt->execute([$maCT, $hoTen, $maDB]);
            
            $this->logger->log('INSERT', 'CauThu', compact('maCT', 'hoTen', 'maDB'), $targetSite);
            return $result;
        } catch (Exception $e) {
            $this->logger->log('INSERT', 'CauThu', compact('maCT', 'hoTen', 'maDB'), 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * UPDATE CauThu - Kiểm tra đội bóng tồn tại
     */
    public function updateCauThu($maCT, $hoTen, $maDB) {
        try {
            // Tìm cầu thủ hiện tại để biết site
            $currentCT = $this->getCauThu($maCT);
            if (empty($currentCT)) {
                throw new Exception("Cầu thủ $maCT không tồn tại");
            }
            
            // Tìm đội bóng mới từ cả 2 site để xác định vùng
            $newSite = null;
            $connA = DatabaseConfig::getConnection('SITE_A');
            $stmtA = $connA->prepare("SELECT MaDB FROM DoiBong WHERE MaDB = ?");
            $stmtA->execute([$maDB]);
            if ($stmtA->fetch()) {
                $newSite = 'SITE_A';
            } else {
                $connB = DatabaseConfig::getConnection('SITE_B');
                $stmtB = $connB->prepare("SELECT MaDB FROM DoiBong WHERE MaDB = ?");
                $stmtB->execute([$maDB]);
                if ($stmtB->fetch()) {
                    $newSite = 'SITE_B';
                } else {
                    throw new Exception("Đội bóng $maDB không tồn tại");
                }
            }
            
            $oldMaDB = $currentCT[0]['MaDB'];
            $oldSite = DatabaseConfig::getSiteByMaDB($oldMaDB);
            
            // Nếu đổi đội bóng sang site khác
            if ($oldSite !== $newSite) {
                // Xóa ở site cũ
                $connOld = DatabaseConfig::getConnection($oldSite);
                $stmtDel = $connOld->prepare("DELETE FROM CauThu WHERE MaCT = ?");
                $stmtDel->execute([$maCT]);
                
                // Thêm ở site mới
                $connNew = DatabaseConfig::getConnection($newSite);
                $stmtIns = $connNew->prepare("INSERT INTO CauThu (MaCT, HoTen, MaDB) VALUES (?, ?, ?)");
                $result = $stmtIns->execute([$maCT, $hoTen, $maDB]);
            } else {
                // Cùng site, chỉ update
                $conn = DatabaseConfig::getConnection($newSite);
                $stmt = $conn->prepare("UPDATE CauThu SET HoTen = ?, MaDB = ? WHERE MaCT = ?");
                $result = $stmt->execute([$hoTen, $maDB, $maCT]);
            }
            
            $this->logger->log('UPDATE', 'CauThu', compact('maCT', 'hoTen', 'maDB'), $newSite);
            return $result;
        } catch (Exception $e) {
            $this->logger->log('UPDATE', 'CauThu', compact('maCT', 'hoTen', 'maDB'), 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * DELETE CauThu - Kiểm tra ràng buộc ThamGia
     */
    public function deleteCauThu($maCT) {
        try {
            // Tìm cầu thủ để biết site
            $cauThu = $this->getCauThu($maCT);
            if (empty($cauThu)) {
                throw new Exception("Cầu thủ $maCT không tồn tại");
            }
            
            // Kiểm tra cầu thủ có tham gia trận đấu nào không
            $connGlobal = DatabaseConfig::getConnection('SITE_GLOBAL');
            $stmtCheck = $connGlobal->prepare("SELECT COUNT(*) as total FROM ThamGia WHERE MaCT = ?");
            $stmtCheck->execute([$maCT]);
            $checkResult = $stmtCheck->fetch();
            
            if ($checkResult['total'] > 0) {
                throw new Exception("Không thể xóa cầu thủ $maCT vì đã tham gia " . $checkResult['total'] . " trận đấu!");
            }
            
            $maDB = $cauThu[0]['MaDB'];
            $site = DatabaseConfig::getSiteByMaDB($maDB);
            $conn = DatabaseConfig::getConnection($site);
            
            $stmt = $conn->prepare("DELETE FROM CauThu WHERE MaCT = ?");
            $result = $stmt->execute([$maCT]);
            
            $this->logger->log('DELETE', 'CauThu', ['MaCT' => $maCT], $site);
            return $result;
        } catch (Exception $e) {
            $this->logger->log('DELETE', 'CauThu', ['MaCT' => $maCT], 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * INSERT TranDau - Kiểm tra đội bóng tồn tại
     */
    public function insertTranDau($maTD, $maDB1, $maDB2, $trongTai, $sanDau) {
        try {
            // Kiểm tra trận đấu đã tồn tại chưa
            $existing = $this->getTranDau($maTD);
            if (!empty($existing)) {
                throw new Exception("Mã trận đấu '$maTD' đã tồn tại. Vui lòng chọn mã khác.");
            }
            
            // Kiểm tra cả 2 đội bóng tồn tại (query trực tiếp từ cả 2 site)
            $found1 = false;
            $found2 = false;
            
            // Kiểm tra đội 1
            $connA = DatabaseConfig::getConnection('SITE_A');
            $stmtA = $connA->prepare("SELECT MaDB FROM DoiBong WHERE MaDB = ?");
            $stmtA->execute([$maDB1]);
            if ($stmtA->fetch()) {
                $found1 = true;
            } else {
                $connB = DatabaseConfig::getConnection('SITE_B');
                $stmtB = $connB->prepare("SELECT MaDB FROM DoiBong WHERE MaDB = ?");
                $stmtB->execute([$maDB1]);
                if ($stmtB->fetch()) {
                    $found1 = true;
                }
            }
            
            if (!$found1) {
                throw new Exception("Đội bóng $maDB1 không tồn tại");
            }
            
            // Kiểm tra đội 2
            $stmtA2 = $connA->prepare("SELECT MaDB FROM DoiBong WHERE MaDB = ?");
            $stmtA2->execute([$maDB2]);
            if ($stmtA2->fetch()) {
                $found2 = true;
            } else {
                $stmtB2 = $connB->prepare("SELECT MaDB FROM DoiBong WHERE MaDB = ?");
                $stmtB2->execute([$maDB2]);
                if ($stmtB2->fetch()) {
                    $found2 = true;
                }
            }
            
            if (!$found2) {
                throw new Exception("Đội bóng $maDB2 không tồn tại");
            }
            
            if ($maDB1 === $maDB2) {
                throw new Exception("Hai đội bóng phải khác nhau!");
            }
            
            $conn = DatabaseConfig::getConnection('SITE_GLOBAL');
            
            $stmt = $conn->prepare("INSERT INTO TranDau (MaTD, MaDB1, MaDB2, TrongTai, SanDau) VALUES (?, ?, ?, ?, ?)");
            $result = $stmt->execute([$maTD, $maDB1, $maDB2, $trongTai, $sanDau]);
            
            $this->logger->log('INSERT', 'TranDau', compact('maTD', 'maDB1', 'maDB2', 'trongTai', 'sanDau'), 'SITE_GLOBAL');
            return $result;
        } catch (Exception $e) {
            $this->logger->log('INSERT', 'TranDau', compact('maTD', 'maDB1', 'maDB2', 'trongTai', 'sanDau'), 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * UPDATE TranDau - Kiểm tra đội bóng tồn tại
     */
    public function updateTranDau($maTD, $maDB1, $maDB2, $trongTai, $sanDau) {
        try {
            // Kiểm tra cả 2 đội bóng tồn tại (query trực tiếp từ cả 2 site)
            $found1 = false;
            $found2 = false;
            
            // Kiểm tra đội 1
            $connA = DatabaseConfig::getConnection('SITE_A');
            $stmtA = $connA->prepare("SELECT MaDB FROM DoiBong WHERE MaDB = ?");
            $stmtA->execute([$maDB1]);
            if ($stmtA->fetch()) {
                $found1 = true;
            } else {
                $connB = DatabaseConfig::getConnection('SITE_B');
                $stmtB = $connB->prepare("SELECT MaDB FROM DoiBong WHERE MaDB = ?");
                $stmtB->execute([$maDB1]);
                if ($stmtB->fetch()) {
                    $found1 = true;
                }
            }
            
            if (!$found1) {
                throw new Exception("Đội bóng $maDB1 không tồn tại");
            }
            
            // Kiểm tra đội 2
            $stmtA2 = $connA->prepare("SELECT MaDB FROM DoiBong WHERE MaDB = ?");
            $stmtA2->execute([$maDB2]);
            if ($stmtA2->fetch()) {
                $found2 = true;
            } else {
                $stmtB2 = $connB->prepare("SELECT MaDB FROM DoiBong WHERE MaDB = ?");
                $stmtB2->execute([$maDB2]);
                if ($stmtB2->fetch()) {
                    $found2 = true;
                }
            }
            
            if (!$found2) {
                throw new Exception("Đội bóng $maDB2 không tồn tại");
            }
            
            if ($maDB1 === $maDB2) {
                throw new Exception("Hai đội bóng phải khác nhau!");
            }
            
            $conn = DatabaseConfig::getConnection('SITE_GLOBAL');
            
            $stmt = $conn->prepare("UPDATE TranDau SET MaDB1 = ?, MaDB2 = ?, TrongTai = ?, SanDau = ? WHERE MaTD = ?");
            $result = $stmt->execute([$maDB1, $maDB2, $trongTai, $sanDau, $maTD]);
            
            $this->logger->log('UPDATE', 'TranDau', compact('maTD', 'maDB1', 'maDB2', 'trongTai', 'sanDau'), 'SITE_GLOBAL');
            return $result;
        } catch (Exception $e) {
            $this->logger->log('UPDATE', 'TranDau', compact('maTD', 'maDB1', 'maDB2', 'trongTai', 'sanDau'), 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * DELETE TranDau
     */
    public function deleteTranDau($maTD) {
        try {
            $conn = DatabaseConfig::getConnection('SITE_GLOBAL');
            
            // Cascade sẽ xóa ThamGia tự động
            $stmt = $conn->prepare("DELETE FROM TranDau WHERE MaTD = ?");
            $result = $stmt->execute([$maTD]);
            
            $this->logger->log('DELETE', 'TranDau', ['MaTD' => $maTD], 'SITE_GLOBAL');
            return $result;
        } catch (Exception $e) {
            $this->logger->log('DELETE', 'TranDau', ['MaTD' => $maTD], 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * INSERT ThamGia - Kiểm tra trận đấu và cầu thủ tồn tại
     */
    public function insertThamGia($maTD, $maCT, $soTrai) {
        try {
            // Kiểm tra tham gia đã tồn tại chưa
            $existing = $this->getThamGia($maTD, $maCT);
            if (!empty($existing)) {
                throw new Exception("Cầu thủ '$maCT' đã tham gia trận đấu '$maTD'. Vui lòng cập nhật thay vì thêm mới.");
            }
            
            // Kiểm tra trận đấu tồn tại
            $tranDau = $this->getTranDau($maTD);
            if (empty($tranDau)) {
                throw new Exception("Trận đấu $maTD không tồn tại");
            }
            
            // Kiểm tra cầu thủ tồn tại
            $cauThu = $this->getCauThu($maCT);
            if (empty($cauThu)) {
                throw new Exception("Cầu thủ $maCT không tồn tại");
            }
            
            // Kiểm tra cầu thủ có thuộc một trong 2 đội thi đấu không
            $maDBCauThu = $cauThu[0]['MaDB'];
            $maDB1 = $tranDau[0]['MaDB1'];
            $maDB2 = $tranDau[0]['MaDB2'];
            
            if ($maDBCauThu !== $maDB1 && $maDBCauThu !== $maDB2) {
                throw new Exception("Cầu thủ $maCT không thuộc đội bóng nào tham gia trận đấu này!");
            }
            
            $conn = DatabaseConfig::getConnection('SITE_GLOBAL');
            
            $stmt = $conn->prepare("INSERT INTO ThamGia (MaTD, MaCT, SoTrai) VALUES (?, ?, ?)");
            $result = $stmt->execute([$maTD, $maCT, $soTrai]);
            
            $this->logger->log('INSERT', 'ThamGia', compact('maTD', 'maCT', 'soTrai'), 'SITE_GLOBAL');
            return $result;
        } catch (Exception $e) {
            $this->logger->log('INSERT', 'ThamGia', compact('maTD', 'maCT', 'soTrai'), 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * UPDATE ThamGia
     */
    public function updateThamGia($maTD, $maCT, $soTrai) {
        try {
            $conn = DatabaseConfig::getConnection('SITE_GLOBAL');
            
            $stmt = $conn->prepare("UPDATE ThamGia SET SoTrai = ? WHERE MaTD = ? AND MaCT = ?");
            $result = $stmt->execute([$soTrai, $maTD, $maCT]);
            
            $this->logger->log('UPDATE', 'ThamGia', compact('maTD', 'maCT', 'soTrai'), 'SITE_GLOBAL');
            return $result;
        } catch (Exception $e) {
            $this->logger->log('UPDATE', 'ThamGia', compact('maTD', 'maCT', 'soTrai'), 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * DELETE ThamGia
     */
    public function deleteThamGia($maTD, $maCT) {
        try {
            $conn = DatabaseConfig::getConnection('SITE_GLOBAL');
            
            $stmt = $conn->prepare("DELETE FROM ThamGia WHERE MaTD = ? AND MaCT = ?");
            $result = $stmt->execute([$maTD, $maCT]);
            
            $this->logger->log('DELETE', 'ThamGia', compact('maTD', 'maCT'), 'SITE_GLOBAL');
            return $result;
        } catch (Exception $e) {
            $this->logger->log('DELETE', 'ThamGia', compact('maTD', 'maCT'), 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * TRUY VẤN ĐẶC BIỆT 1: Cầu thủ vua phá lưới
     */
    public function getCauThuVuaPhaLuoi() {
        try {
            $conn = DatabaseConfig::getConnection('SITE_GLOBAL');
            
            // SQL Server syntax: TOP thay vì LIMIT
            $sql = "
                SELECT TOP 1 MaCT, SUM(SoTrai) as TongBanThang
                FROM ThamGia
                GROUP BY MaCT
                ORDER BY TongBanThang DESC
            ";
            
            $stmt = $conn->query($sql);
            $result = $stmt->fetch();
            
            if ($result) {
                // Lấy thông tin cầu thủ
                $cauThu = $this->getCauThu($result['MaCT']);
                if (!empty($cauThu)) {
                    $result['HoTen'] = $cauThu[0]['HoTen'];
                    $result['MaDB'] = $cauThu[0]['MaDB'];
                }
            }
            
            $this->logger->log('QUERY', 'VuaPhaLuoi', [], 'SITE_GLOBAL');
            return $result;
        } catch (Exception $e) {
            $this->logger->log('QUERY', 'VuaPhaLuoi', [], 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * TRUY VẤN ĐẶC BIỆT 2: Trận đấu có cầu thủ và trọng tài cụ thể
     */
    public function getTranDauTheoCauThuVaTrongTai($hoTen, $trongTai) {
        try {
            // Validate đầu vào
            if (strlen(trim($hoTen)) < 3) {
                throw new Exception('Tên cầu thủ phải có ít nhất 3 ký tự');
            }
            
            if (strlen(trim($trongTai)) < 3) {
                throw new Exception('Tên trọng tài phải có ít nhất 3 ký tự');
            }
            
            $conn = DatabaseConfig::getConnection('SITE_GLOBAL');
            
            // Tìm mã cầu thủ theo họ tên
            $cauThu = $this->getCauThuByName($hoTen);
            if (empty($cauThu)) {
                throw new Exception("Không tìm thấy cầu thủ có tên chứa '$hoTen'");
            }
            $maCT = $cauThu[0]['MaCT'];
            $tenCauThu = $cauThu[0]['HoTen'];
            
            // Tìm trận đấu theo cầu thủ VÀ trọng tài
            $sql = "
                SELECT DISTINCT td.*
                FROM TranDau td
                INNER JOIN ThamGia tg ON td.MaTD = tg.MaTD
                WHERE tg.MaCT = :maCT AND td.TrongTai LIKE :trongTai
            ";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'maCT' => $maCT,
                'trongTai' => "%$trongTai%"
            ]);
            
            $results = $stmt->fetchAll();
            
            if (empty($results)) {
                throw new Exception("Không tìm thấy trận đấu nào có '$tenCauThu' thi đấu và trọng tài '$trongTai'");
            }
            
            // Tính tỉ số cho mỗi trận đấu
            foreach ($results as &$tran) {
                $maTD = $tran['MaTD'];
                $maDB1 = $tran['MaDB1'];
                $maDB2 = $tran['MaDB2'];
                
                // Lấy tất cả cầu thủ tham gia trận đấu này
                $sqlThamGia = "SELECT tg.MaCT, tg.SoTrai FROM ThamGia tg WHERE tg.MaTD = :maTD";
                $stmtTG = $conn->prepare($sqlThamGia);
                $stmtTG->execute(['maTD' => $maTD]);
                $thamGiaList = $stmtTG->fetchAll();
                
                $goals1 = 0;
                $goals2 = 0;
                
                // Đếm số bàn thắng cho mỗi đội
                foreach ($thamGiaList as $tg) {
                    $ct = $this->getCauThu($tg['MaCT']);
                    if (!empty($ct)) {
                        $maDBCT = $ct[0]['MaDB'];
                        if ($maDBCT === $maDB1) {
                            $goals1 += $tg['SoTrai'];
                        } elseif ($maDBCT === $maDB2) {
                            $goals2 += $tg['SoTrai'];
                        }
                    }
                }
                
                $tran['TiSo'] = "$goals1 - $goals2";
                $tran['SoBanThangDoi1'] = $goals1;
                $tran['SoBanThangDoi2'] = $goals2;
            }
            
            $this->logger->log('QUERY', 'TranDauTheoCauThuTrongTai', compact('hoTen', 'trongTai'), 'SITE_GLOBAL');
            return $results;
        } catch (Exception $e) {
            $this->logger->log('QUERY', 'TranDauTheoCauThuTrongTai', compact('hoTen', 'trongTai'), 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * TRUY VẤN ĐẶC BIỆT 3: Kiểm tra 2 cầu thủ cùng câu lạc bộ
     */
    public function kiemTraCungCauLacBo($hoTen1, $hoTen2) {
        try {
            $cauThu1 = $this->getCauThuByName($hoTen1);
            $cauThu2 = $this->getCauThuByName($hoTen2);
            
            if (empty($cauThu1)) {
                return [
                    'result' => false, 
                    'message' => "Không tìm thấy cầu thủ: $hoTen1",
                    'cauThu1' => null,
                    'cauThu2' => !empty($cauThu2) ? $cauThu2[0] : null
                ];
            }
            
            if (empty($cauThu2)) {
                return [
                    'result' => false, 
                    'message' => "Không tìm thấy cầu thủ: $hoTen2",
                    'cauThu1' => $cauThu1[0],
                    'cauThu2' => null
                ];
            }
            
            $maDB1 = $cauThu1[0]['MaDB'];
            $maDB2 = $cauThu2[0]['MaDB'];
            
            $doiBong1 = $this->getDoiBong($maDB1);
            $doiBong2 = $this->getDoiBong($maDB2);
            
            $clb1 = $doiBong1[0]['CLB'] ?? '';
            $clb2 = $doiBong2[0]['CLB'] ?? '';
            
            $cungCLB = ($clb1 === $clb2);
            
            $this->logger->log('QUERY', 'KiemTraCungCLB', compact('hoTen1', 'hoTen2'), 'GLOBAL');
            
            return [
                'result' => $cungCLB,
                'message' => $cungCLB ? "Cùng câu lạc bộ: $clb1" : "Khác câu lạc bộ ($clb1 vs $clb2)",
                'clb1' => $clb1,
                'clb2' => $clb2,
                'cauThu1' => $cauThu1[0],
                'cauThu2' => $cauThu2[0]
            ];
        } catch (Exception $e) {
            $this->logger->log('QUERY', 'KiemTraCungCLB', compact('hoTen1', 'hoTen2'), 'ERROR', 'failed', $e->getMessage());
            throw $e;
        }
    }

    /**
     * Helper: Tìm cầu thủ theo tên
     */
    private function getCauThuByName($hoTen) {
        // Tìm kiếm với LIKE để linh hoạt hơn
        $connA = DatabaseConfig::getConnection('SITE_A');
        $stmtA = $connA->prepare("SELECT * FROM CauThu WHERE HoTen LIKE :hoTen");
        $stmtA->execute(['hoTen' => "%$hoTen%"]);
        $resultA = $stmtA->fetch();
        
        if ($resultA) {
            return [$resultA];
        }
        
        $connB = DatabaseConfig::getConnection('SITE_B');
        $stmtB = $connB->prepare("SELECT * FROM CauThu WHERE HoTen LIKE :hoTen");
        $stmtB->execute(['hoTen' => "%$hoTen%"]);
        $resultB = $stmtB->fetch();
        
        if ($resultB) {
            return [$resultB];
        }
        
        return [];
    }
}
