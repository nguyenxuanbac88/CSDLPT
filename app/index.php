<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ Thống Quản Lý Bóng Đá Phân Tán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Main Content -->
    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="bi bi-list-ul"></i> Menu Chức Năng</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action" data-page="doibong">
                            <i class="bi bi-shield-fill-check"></i> Quản Lý Đội Bóng
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" data-page="cauthu">
                            <i class="bi bi-people-fill"></i> Quản Lý Cầu Thủ
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" data-page="trandau">
                            <i class="bi bi-calendar-event"></i> Quản Lý Trận Đấu
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" data-page="thamgia">
                            <i class="bi bi-person-check-fill"></i> Quản Lý Tham Gia
                        </a>
                        <hr>
                        <div class="px-3 py-2 bg-light">
                            <strong><i class="bi bi-search"></i> Truy Vấn Đặc Biệt</strong>
                        </div>
                        <a href="#" class="list-group-item list-group-item-action" data-page="vuaphaluoi">
                            <i class="bi bi-trophy-fill text-warning"></i> Vua Phá Lưới
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" data-page="trandau-cauthu-trongtai">
                            <i class="bi bi-filter"></i> Trận Đấu Theo Điều Kiện
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" data-page="kiemtra-clb">
                            <i class="bi bi-diagram-3"></i> Kiểm Tra Cùng CLB
                        </a>
                    </div>
                </div>

                <!-- Site Status -->
                <div class="card shadow-sm mt-3">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="bi bi-hdd-network"></i> Trạng Thái Sites</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="bi bi-circle-fill text-secondary"></i> Site A (Miền Bắc)</span>
                            <span class="badge bg-secondary">Checking...</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="bi bi-circle-fill text-secondary"></i> Site B (Miền Nam)</span>
                            <span class="badge bg-secondary">Checking...</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="bi bi-circle-fill text-secondary"></i> Site Global</span>
                            <span class="badge bg-secondary">Checking...</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><i class="bi bi-circle-fill text-secondary"></i> MongoDB Logger</span>
                            <span class="badge bg-secondary" id="mongo-status">Checking...</span>
                        </div>
                    </div>
                </div>
                
                <!-- MongoDB Stats -->
                <div class="card shadow-sm mt-3">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0"><i class="bi bi-database"></i> Thống Kê Logs</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tổng logs:</span>
                            <strong id="total-logs">0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>INSERT:</span>
                            <strong id="insert-logs">0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>UPDATE:</span>
                            <strong id="update-logs">0</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>DELETE:</span>
                            <strong id="delete-logs">0</strong>
                        </div>
                        <button class="btn btn-sm btn-warning w-100 mt-3" onclick="refreshMongoStats()">
                            <i class="bi bi-arrow-clockwise"></i> Làm mới
                        </button>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="col-md-9">
                <div id="content-area">
                    <!-- Welcome Screen -->
                    <div class="card shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-trophy display-1 text-primary"></i>
                            <h2 class="mt-4">Chào Mừng Đến Với Hệ Thống Quản Lý Bóng Đá Phân Tán</h2>
                            <p class="lead text-muted">Đồ án Cơ Sở Dữ Liệu Phân Tán - V.League 1 Việt Nam</p>
                            
                            <div class="row mt-5">
                                <div class="col-md-4">
                                    <div class="card border-primary">
                                        <div class="card-body">
                                            <h1 class="text-primary"><i class="bi bi-hdd-rack"></i></h1>
                                            <h5>Kiến Trúc Phân Tán</h5>
                                            <p class="small">3 Sites: A, B, Global với MySQL và MongoDB</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-success">
                                        <div class="card-body">
                                            <h1 class="text-success"><i class="bi bi-eye"></i></h1>
                                            <h5>View Toàn Cục</h5>
                                            <p class="small">Trong suốt phân mảnh và vị trí</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card border-warning">
                                        <div class="card-body">
                                            <h1 class="text-warning"><i class="bi bi-journal-text"></i></h1>
                                            <h5>MongoDB Logging</h5>
                                            <p class="small">Ghi log toàn bộ operations</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5">
                                <h4>Phân Mảnh Dữ Liệu</h4>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="alert alert-info">
                                            <strong>Site A (Miền Bắc):</strong> Đội bóng vùng Miền Bắc<br>
                                            <small>(Hà Nội FC, Hải Phòng FC, Công An Hà Nội, Nam Định FC)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="alert alert-warning">
                                            <strong>Site B (Miền Nam):</strong> Đội bóng vùng Miền Nam<br>
                                            <small>(HAGL, Becamex Bình Dương, Sài Gòn FC, Cần Thơ FC)</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="alert alert-success">
                                    <strong>Site Global:</strong> TranDau và ThamGia (toàn bộ trận đấu)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="notificationToast" class="toast" role="alert">
            <div class="toast-header">
                <i class="bi bi-bell-fill me-2"></i>
                <strong class="me-auto">Thông Báo</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body"></div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/app.js?v=<?php echo time(); ?>"></script>
</body>
</html>
