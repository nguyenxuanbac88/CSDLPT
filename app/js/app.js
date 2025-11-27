/**
 * Main JavaScript Application - Fixed with UTF-8 Support
 */

const API_BASE = 'api.php';

// Utility Functions
function showNotification(message, type = 'success') {
    const toast = document.getElementById('notificationToast');
    const toastBody = toast.querySelector('.toast-body');
    const toastHeader = toast.querySelector('.toast-header');
    
    toastBody.textContent = message;
    toastHeader.className = `toast-header bg-${type} text-white`;
    
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
}

function showLoading() {
    return `
        <div class="spinner-container">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Đang tải...</span>
            </div>
        </div>
    `;
}

function showEmpty(message) {
    return `
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p>${message}</p>
        </div>
    `;
}

function getSiteBadge(maDB) {
    if (!maDB) return '';
    const firstChar = maDB.charAt(0).toUpperCase();
    if (firstChar >= 'A' && firstChar <= 'M') {
        return '<span class="site-badge site-a">Site A</span>';
    } else {
        return '<span class="site-badge site-b">Site B</span>';
    }
}

// Pagination Helper
function createPagination(data, itemsPerPage, renderFunction, containerId) {
    let currentPage = 1;
    const totalPages = Math.ceil(data.length / itemsPerPage);
    
    function renderPage(page) {
        const start = (page - 1) * itemsPerPage;
        const end = start + itemsPerPage;
        const pageData = data.slice(start, end);
        
        let html = renderFunction(pageData);
        
        // Add pagination controls
        if (totalPages > 1) {
            html += `
                <nav aria-label="Page navigation" class="mt-3">
                    <ul class="pagination justify-content-center">
                        <li class="page-item ${page === 1 ? 'disabled' : ''}">
                            <a class="page-link" href="#" data-page="${page - 1}">Trước</a>
                        </li>
            `;
            
            for (let i = 1; i <= totalPages; i++) {
                html += `
                    <li class="page-item ${i === page ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>
                `;
            }
            
            html += `
                        <li class="page-item ${page === totalPages ? 'disabled' : ''}">
                            <a class="page-link" href="#" data-page="${page + 1}">Sau</a>
                        </li>
                    </ul>
                    <div class="text-center text-muted">
                        Trang ${page} / ${totalPages} (Tổng: ${data.length} bản ghi)
                    </div>
                </nav>
            `;
        }
        
        document.getElementById(containerId).innerHTML = html;
        
        // Attach event listeners
        document.querySelectorAll(`#${containerId} .page-link`).forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const newPage = parseInt(e.target.getAttribute('data-page'));
                if (newPage >= 1 && newPage <= totalPages) {
                    currentPage = newPage;
                    renderPage(currentPage);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            });
        });
    }
    
    renderPage(currentPage);
}

// API Calls
async function apiCall(action, method = 'GET', data = null) {
    try {
        const url = method === 'GET' && data 
            ? `${API_BASE}?action=${action}&${new URLSearchParams(data).toString()}`
            : `${API_BASE}?action=${action}`;
        
        const options = {
            method,
            headers: {
                'Content-Type': 'application/json; charset=utf-8'
            }
        };
        
        if (method !== 'GET' && data) {
            options.body = JSON.stringify(data);
        }
        
        const response = await fetch(url, options);
        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message);
        }
        
        return result;
    } catch (error) {
        showNotification(error.message, 'danger');
        throw error;
    }
}

// ==================== ĐỘI BÓNG ====================
function loadDoiBongPage() {
    const content = `
        <div class="card shadow-sm fade-in">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-shield-fill-check"></i> Quản Lý Đội Bóng</h4>
            </div>
            <div class="card-body">
                <button class="btn btn-success mb-3" onclick="showDoiBongModal()">
                    <i class="bi bi-plus-circle"></i> Thêm Đội Bóng
                </button>
                <div id="doibong-table-container">${showLoading()}</div>
            </div>
        </div>

        <div class="modal fade" id="doibongModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Thông Tin Đội Bóng</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="doibongForm">
                            <input type="hidden" id="doibong_mode" value="insert">
                            <div class="mb-3">
                                <label class="form-label">Mã Đội Bóng <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="doibong_maDB" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tên Đội Bóng <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="doibong_tenDB" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Câu Lạc Bộ <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="doibong_clb" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Vùng <span class="text-danger">*</span></label>
                                <select class="form-select" id="doibong_vung" required>
                                    <option value="">-- Chọn Vùng --</option>
                                    <option value="Miền Bắc">Miền Bắc</option>
                                    <option value="Miền Nam">Miền Nam</option>
                                </select>
                                <small class="text-muted">Lưu ý: Không thể thay đổi vùng sau khi tạo</small>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="button" class="btn btn-primary" onclick="saveDoiBong()">Lưu</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-area').innerHTML = content;
    loadDoiBongData();
}

async function loadDoiBongData() {
    try {
        const result = await apiCall('getDoiBong');
        const data = result.data;
        
        if (data.length === 0) {
            document.getElementById('doibong-table-container').innerHTML = showEmpty('Chưa có đội bóng nào');
            return;
        }
        
        // Render function cho pagination
        const renderDoiBong = (pageData) => {
            let html = `
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Mã Đội Bóng</th>
                                <th>Tên Đội Bóng</th>
                                <th>Câu Lạc Bộ</th>
                                <th>Vùng</th>
                                <th class="text-center">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            pageData.forEach(item => {
                const vungBadge = item.Vung === 'Miền Bắc' ? 
                    '<span class="badge bg-info">Miền Bắc</span>' : 
                    '<span class="badge bg-warning text-dark">Miền Nam</span>';
                html += `
                    <tr>
                        <td><strong>${item.MaDB}</strong></td>
                        <td>${item.TenDB}</td>
                        <td>${item.CLB}</td>
                        <td>${vungBadge}</td>
                        <td class="text-center">
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-warning" onclick="editDoiBong('${item.MaDB}')">
                                    <i class="bi bi-pencil"></i> Sửa
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteDoiBong('${item.MaDB}')">
                                    <i class="bi bi-trash"></i> Xóa
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table></div>';
            return html;
        };
        
        createPagination(data, 5, renderDoiBong, 'doibong-table-container');
    } catch (error) {
        document.getElementById('doibong-table-container').innerHTML = 
            `<div class="alert alert-danger">Lỗi: ${error.message}</div>`;
    }
}

function showDoiBongModal(mode = 'insert', data = null) {
    document.getElementById('doibong_mode').value = mode;
    
    if (mode === 'insert') {
        document.getElementById('doibongForm').reset();
        document.getElementById('doibong_maDB').disabled = false;
        document.getElementById('doibong_vung').disabled = false;
    } else {
        document.getElementById('doibong_maDB').value = data.MaDB;
        document.getElementById('doibong_tenDB').value = data.TenDB;
        document.getElementById('doibong_clb').value = data.CLB;
        document.getElementById('doibong_vung').value = data.Vung || '';
        document.getElementById('doibong_maDB').disabled = true;
        document.getElementById('doibong_vung').disabled = true; // Không cho phép đổi vùng
    }
    
    const modal = new bootstrap.Modal(document.getElementById('doibongModal'));
    modal.show();
}

async function editDoiBong(maDB) {
    const result = await apiCall('getDoiBong', 'GET', { maDB });
    const data = result.data[0];
    showDoiBongModal('update', data);
}

async function deleteDoiBong(maDB) {
    if (!confirm(`Bạn có chắc muốn xóa đội bóng ${maDB}? Tất cả cầu thủ của đội này cũng sẽ bị xóa.`)) {
        return;
    }
    
    try {
        await apiCall('deleteDoiBong', 'DELETE', { maDB });
        showNotification('Xóa đội bóng thành công');
        loadDoiBongData();
    } catch (error) {}
}

async function saveDoiBong() {
    const mode = document.getElementById('doibong_mode').value;
    const data = {
        maDB: document.getElementById('doibong_maDB').value,
        tenDB: document.getElementById('doibong_tenDB').value,
        clb: document.getElementById('doibong_clb').value,
        vung: document.getElementById('doibong_vung').value
    };
    
    if (!data.maDB || !data.tenDB || !data.clb || !data.vung) {
        showNotification('Vui lòng điền đầy đủ thông tin', 'warning');
        return;
    }
    
    if (!/^[A-Za-z]/.test(data.maDB)) {
        showNotification('Mã đội bóng phải bắt đầu bằng chữ cái', 'warning');
        return;
    }
    
    try {
        const action = mode === 'insert' ? 'insertDoiBong' : 'updateDoiBong';
        const method = mode === 'insert' ? 'POST' : 'PUT';
        
        await apiCall(action, method, data);
        showNotification(mode === 'insert' ? 'Thêm đội bóng thành công' : 'Cập nhật đội bóng thành công');
        
        bootstrap.Modal.getInstance(document.getElementById('doibongModal')).hide();
        loadDoiBongData();
    } catch (error) {}
}

// ==================== CẦU THỦ ====================
function loadCauThuPage() {
    const content = `
        <div class="card shadow-sm fade-in">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="bi bi-people-fill"></i> Quản Lý Cầu Thủ</h4>
            </div>
            <div class="card-body">
                <button class="btn btn-success mb-3" onclick="showCauThuModal()">
                    <i class="bi bi-plus-circle"></i> Thêm Cầu Thủ
                </button>
                <div id="cauthu-table-container">${showLoading()}</div>
            </div>
        </div>

        <div class="modal fade" id="cauthuModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Thông Tin Cầu Thủ</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="cauthuForm">
                            <input type="hidden" id="cauthu_mode" value="insert">
                            <div class="mb-3">
                                <label class="form-label">Mã Cầu Thủ</label>
                                <input type="text" class="form-control" id="cauthu_maCT" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Họ Tên</label>
                                <input type="text" class="form-control" id="cauthu_hoTen" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Đội Bóng</label>
                                <select class="form-select" id="cauthu_maDB" required>
                                    <option value="">-- Chọn đội bóng --</option>
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="button" class="btn btn-primary" onclick="saveCauThu()">Lưu</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-area').innerHTML = content;
    loadCauThuData();
    loadDoiBongSelect();
}

async function loadCauThuData() {
    try {
        const result = await apiCall('getCauThu');
        const data = result.data;
        
        if (data.length === 0) {
            document.getElementById('cauthu-table-container').innerHTML = showEmpty('Chưa có cầu thủ nào');
            return;
        }
        
        const renderCauThu = (pageData) => {
            let html = `
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Mã CT</th>
                                <th>Họ Tên</th>
                                <th>Mã Đội Bóng</th>
                                <th class="text-center">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            pageData.forEach(item => {
                html += `
                    <tr>
                        <td><strong>${item.MaCT}</strong></td>
                        <td>${item.HoTen}</td>
                        <td>${item.MaDB}</td>
                        <td class="text-center">
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-warning" onclick="editCauThu('${item.MaCT}')">
                                    <i class="bi bi-pencil"></i> Sửa
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteCauThu('${item.MaCT}')">
                                    <i class="bi bi-trash"></i> Xóa
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table></div>';
            return html;
        };
        
        createPagination(data, 10, renderCauThu, 'cauthu-table-container');
    } catch (error) {
        document.getElementById('cauthu-table-container').innerHTML = 
            `<div class="alert alert-danger">Lỗi: ${error.message}</div>`;
    }
}

async function loadDoiBongSelect() {
    const result = await apiCall('getDoiBong');
    const select = document.getElementById('cauthu_maDB');
    
    result.data.forEach(db => {
        const option = document.createElement('option');
        option.value = db.MaDB;
        option.textContent = `${db.MaDB} - ${db.TenDB}`;
        select.appendChild(option);
    });
}

function showCauThuModal(mode = 'insert', data = null) {
    document.getElementById('cauthu_mode').value = mode;
    
    if (mode === 'insert') {
        document.getElementById('cauthuForm').reset();
        document.getElementById('cauthu_maCT').disabled = false;
    } else {
        document.getElementById('cauthu_maCT').value = data.MaCT;
        document.getElementById('cauthu_hoTen').value = data.HoTen;
        document.getElementById('cauthu_maDB').value = data.MaDB;
        document.getElementById('cauthu_maCT').disabled = true;
    }
    
    const modal = new bootstrap.Modal(document.getElementById('cauthuModal'));
    modal.show();
}

async function editCauThu(maCT) {
    const result = await apiCall('getCauThu', 'GET', { maCT });
    const data = result.data[0];
    showCauThuModal('update', data);
}

async function deleteCauThu(maCT) {
    if (!confirm(`Bạn có chắc muốn xóa cầu thủ ${maCT}?`)) return;
    
    try {
        await apiCall('deleteCauThu', 'DELETE', { maCT });
        showNotification('Xóa cầu thủ thành công');
        loadCauThuData();
    } catch (error) {}
}

async function saveCauThu() {
    const mode = document.getElementById('cauthu_mode').value;
    const data = {
        maCT: document.getElementById('cauthu_maCT').value,
        hoTen: document.getElementById('cauthu_hoTen').value,
        maDB: document.getElementById('cauthu_maDB').value
    };
    
    if (!data.maCT || !data.hoTen || !data.maDB) {
        showNotification('Vui lòng điền đầy đủ thông tin', 'warning');
        return;
    }
    
    try {
        const action = mode === 'insert' ? 'insertCauThu' : 'updateCauThu';
        const method = mode === 'insert' ? 'POST' : 'PUT';
        
        await apiCall(action, method, data);
        showNotification(mode === 'insert' ? 'Thêm cầu thủ thành công' : 'Cập nhật cầu thủ thành công');
        
        bootstrap.Modal.getInstance(document.getElementById('cauthuModal')).hide();
        loadCauThuData();
    } catch (error) {}
}

// ==================== TRẬN ĐẤU ====================
function loadTranDauPage() {
    const content = `
        <div class="card shadow-sm fade-in">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0"><i class="bi bi-calendar-event"></i> Quản Lý Trận Đấu</h4>
            </div>
            <div class="card-body">
                <button class="btn btn-info mb-3" onclick="showTranDauModal()">
                    <i class="bi bi-plus-circle"></i> Thêm Trận Đấu
                </button>
                <div id="trandau-table-container">${showLoading()}</div>
            </div>
        </div>

        <div class="modal fade" id="trandauModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Thông Tin Trận Đấu</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="trandauForm">
                            <input type="hidden" id="trandau_mode" value="insert">
                            <div class="mb-3">
                                <label class="form-label">Mã Trận Đấu</label>
                                <input type="text" class="form-control" id="trandau_maTD" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Đội Bóng 1</label>
                                <select class="form-select" id="trandau_maDB1" required>
                                    <option value="">-- Chọn đội bóng --</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Đội Bóng 2</label>
                                <select class="form-select" id="trandau_maDB2" required>
                                    <option value="">-- Chọn đội bóng --</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Trọng Tài</label>
                                <input type="text" class="form-control" id="trandau_trongTai" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Sân Đấu</label>
                                <input type="text" class="form-control" id="trandau_sanDau" required>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="button" class="btn btn-primary" onclick="saveTranDau()">Lưu</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-area').innerHTML = content;
    loadTranDauData();
}

async function loadTranDauData() {
    try {
        const result = await apiCall('getTranDau');
        const data = result.data;
        
        if (data.length === 0) {
            document.getElementById('trandau-table-container').innerHTML = showEmpty('Chưa có trận đấu nào');
            return;
        }
        
        const renderTranDau = (pageData) => {
            let html = `
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Mã Trận</th>
                                <th>Đội 1</th>
                                <th>Đội 2</th>
                                <th>Trọng Tài</th>
                                <th>Sân Đấu</th>
                                <th class="text-center">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            pageData.forEach(item => {
                html += `
                    <tr>
                        <td><strong>${item.MaTD}</strong></td>
                        <td>${item.MaDB1}</td>
                        <td>${item.MaDB2}</td>
                        <td>${item.TrongTai}</td>
                        <td>${item.SanDau}</td>
                        <td class="text-center">
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-warning" onclick="editTranDau('${item.MaTD}')">
                                    <i class="bi bi-pencil"></i> Sửa
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteTranDau('${item.MaTD}')">
                                    <i class="bi bi-trash"></i> Xóa
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table></div>';
            return html;
        };
        
        createPagination(data, 8, renderTranDau, 'trandau-table-container');
    } catch (error) {
        document.getElementById('trandau-table-container').innerHTML = 
            `<div class="alert alert-danger">Lỗi: ${error.message}</div>`;
    }
}

async function showTranDauModal(mode = 'insert', data = null) {
    document.getElementById('trandau_mode').value = mode;
    
    const doibongResult = await apiCall('getDoiBong');
    const select1 = document.getElementById('trandau_maDB1');
    const select2 = document.getElementById('trandau_maDB2');
    
    select1.innerHTML = '<option value="">-- Chọn đội bóng --</option>';
    select2.innerHTML = '<option value="">-- Chọn đội bóng --</option>';
    
    doibongResult.data.forEach(db => {
        const option1 = document.createElement('option');
        option1.value = db.MaDB;
        option1.textContent = `${db.MaDB} - ${db.TenDB}`;
        select1.appendChild(option1);
        
        const option2 = document.createElement('option');
        option2.value = db.MaDB;
        option2.textContent = `${db.MaDB} - ${db.TenDB}`;
        select2.appendChild(option2);
    });
    
    if (mode === 'insert') {
        document.getElementById('trandauForm').reset();
        document.getElementById('trandau_maTD').disabled = false;
    } else {
        document.getElementById('trandau_maTD').value = data.MaTD;
        document.getElementById('trandau_maDB1').value = data.MaDB1;
        document.getElementById('trandau_maDB2').value = data.MaDB2;
        document.getElementById('trandau_trongTai').value = data.TrongTai;
        document.getElementById('trandau_sanDau').value = data.SanDau;
        document.getElementById('trandau_maTD').disabled = true;
    }
    
    const modal = new bootstrap.Modal(document.getElementById('trandauModal'));
    modal.show();
}

async function editTranDau(maTD) {
    const result = await apiCall('getTranDau', 'GET', { maTD });
    const data = result.data[0];
    showTranDauModal('update', data);
}

async function deleteTranDau(maTD) {
    if (!confirm(`Bạn có chắc muốn xóa trận đấu ${maTD}?`)) return;
    
    try {
        await apiCall('deleteTranDau', 'DELETE', { maTD });
        showNotification('Xóa trận đấu thành công');
        loadTranDauData();
    } catch (error) {}
}

async function saveTranDau() {
    const mode = document.getElementById('trandau_mode').value;
    const data = {
        maTD: document.getElementById('trandau_maTD').value,
        maDB1: document.getElementById('trandau_maDB1').value,
        maDB2: document.getElementById('trandau_maDB2').value,
        trongTai: document.getElementById('trandau_trongTai').value,
        sanDau: document.getElementById('trandau_sanDau').value
    };
    
    if (!data.maTD || !data.maDB1 || !data.maDB2 || !data.trongTai || !data.sanDau) {
        showNotification('Vui lòng điền đầy đủ thông tin', 'warning');
        return;
    }
    
    if (data.maDB1 === data.maDB2) {
        showNotification('Hai đội bóng phải khác nhau', 'warning');
        return;
    }
    
    try {
        const action = mode === 'insert' ? 'insertTranDau' : 'updateTranDau';
        const method = mode === 'insert' ? 'POST' : 'PUT';
        
        await apiCall(action, method, data);
        showNotification(mode === 'insert' ? 'Thêm trận đấu thành công' : 'Cập nhật trận đấu thành công');
        
        bootstrap.Modal.getInstance(document.getElementById('trandauModal')).hide();
        loadTranDauData();
    } catch (error) {}
}

// ==================== THAM GIA ====================
function loadThamGiaPage() {
    const content = `
        <div class="card shadow-sm fade-in">
            <div class="card-header bg-secondary text-white">
                <h4 class="mb-0"><i class="bi bi-person-check-fill"></i> Quản Lý Tham Gia</h4>
            </div>
            <div class="card-body">
                <button class="btn btn-secondary mb-3" onclick="showThamGiaModal()">
                    <i class="bi bi-plus-circle"></i> Thêm Tham Gia
                </button>
                <div id="thamgia-table-container">${showLoading()}</div>
            </div>
        </div>

        <div class="modal fade" id="thamgiaModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Thông Tin Tham Gia</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="thamgiaForm">
                            <input type="hidden" id="thamgia_mode" value="insert">
                            <div class="mb-3">
                                <label class="form-label">Trận Đấu</label>
                                <select class="form-select" id="thamgia_maTD" required>
                                    <option value="">-- Chọn trận đấu --</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Cầu Thủ</label>
                                <select class="form-select" id="thamgia_maCT" required>
                                    <option value="">-- Chọn cầu thủ --</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Số Bàn Thắng</label>
                                <input type="number" class="form-control" id="thamgia_soTrai" min="0" value="0" required>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                        <button type="button" class="btn btn-primary" onclick="saveThamGia()">Lưu</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('content-area').innerHTML = content;
    loadThamGiaData();
}

async function loadThamGiaData() {
    try {
        const result = await apiCall('getThamGia');
        const data = result.data;
        
        if (data.length === 0) {
            document.getElementById('thamgia-table-container').innerHTML = showEmpty('Chưa có thông tin tham gia nào');
            return;
        }
        
        const renderThamGia = (pageData) => {
            let html = `
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Mã Trận</th>
                                <th>Mã Cầu Thủ</th>
                                <th>Số Bàn Thắng</th>
                                <th class="text-center">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            pageData.forEach(item => {
                html += `
                    <tr>
                        <td><strong>${item.MaTD}</strong></td>
                        <td>${item.MaCT}</td>
                        <td><span class="badge bg-success">${item.SoTrai}</span></td>
                        <td class="text-center">
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-warning" onclick="editThamGia('${item.MaTD}', '${item.MaCT}')">
                                    <i class="bi bi-pencil"></i> Sửa
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteThamGia('${item.MaTD}', '${item.MaCT}')">
                                    <i class="bi bi-trash"></i> Xóa
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table></div>';
            return html;
        };
        
        createPagination(data, 10, renderThamGia, 'thamgia-table-container');
    } catch (error) {
        document.getElementById('thamgia-table-container').innerHTML = 
            `<div class="alert alert-danger">Lỗi: ${error.message}</div>`;
    }
}

async function showThamGiaModal(mode = 'insert', data = null) {
    document.getElementById('thamgia_mode').value = mode;
    
    const [trandauResult, cauthuResult] = await Promise.all([
        apiCall('getTranDau'),
        apiCall('getCauThu')
    ]);
    
    const selectTD = document.getElementById('thamgia_maTD');
    const selectCT = document.getElementById('thamgia_maCT');
    
    selectTD.innerHTML = '<option value="">-- Chọn trận đấu --</option>';
    selectCT.innerHTML = '<option value="">-- Chọn cầu thủ --</option>';
    
    trandauResult.data.forEach(td => {
        const option = document.createElement('option');
        option.value = td.MaTD;
        option.textContent = `${td.MaTD} - ${td.MaDB1} vs ${td.MaDB2}`;
        selectTD.appendChild(option);
    });
    
    cauthuResult.data.forEach(ct => {
        const option = document.createElement('option');
        option.value = ct.MaCT;
        option.textContent = `${ct.MaCT} - ${ct.HoTen}`;
        selectCT.appendChild(option);
    });
    
    if (mode === 'insert') {
        document.getElementById('thamgiaForm').reset();
        document.getElementById('thamgia_maTD').disabled = false;
        document.getElementById('thamgia_maCT').disabled = false;
    } else {
        document.getElementById('thamgia_maTD').value = data.MaTD;
        document.getElementById('thamgia_maCT').value = data.MaCT;
        document.getElementById('thamgia_soTrai').value = data.SoTrai;
        document.getElementById('thamgia_maTD').disabled = true;
        document.getElementById('thamgia_maCT').disabled = true;
    }
    
    const modal = new bootstrap.Modal(document.getElementById('thamgiaModal'));
    modal.show();
}

async function editThamGia(maTD, maCT) {
    const result = await apiCall('getThamGia', 'GET', { maTD, maCT });
    const data = result.data[0];
    showThamGiaModal('update', data);
}

async function deleteThamGia(maTD, maCT) {
    if (!confirm(`Bạn có chắc muốn xóa thông tin tham gia?`)) return;
    
    try {
        await apiCall('deleteThamGia', 'DELETE', { maTD, maCT });
        showNotification('Xóa thông tin tham gia thành công');
        loadThamGiaData();
    } catch (error) {}
}

async function saveThamGia() {
    const mode = document.getElementById('thamgia_mode').value;
    const data = {
        maTD: document.getElementById('thamgia_maTD').value,
        maCT: document.getElementById('thamgia_maCT').value,
        soTrai: parseInt(document.getElementById('thamgia_soTrai').value)
    };
    
    if (!data.maTD || !data.maCT || isNaN(data.soTrai)) {
        showNotification('Vui lòng điền đầy đủ thông tin', 'warning');
        return;
    }
    
    try {
        const action = mode === 'insert' ? 'insertThamGia' : 'updateThamGia';
        const method = mode === 'insert' ? 'POST' : 'PUT';
        
        await apiCall(action, method, data);
        showNotification(mode === 'insert' ? 'Thêm thông tin tham gia thành công' : 'Cập nhật thông tin tham gia thành công');
        
        bootstrap.Modal.getInstance(document.getElementById('thamgiaModal')).hide();
        loadThamGiaData();
    } catch (error) {}
}

// ==================== VUA PHÁ LƯỚI ====================
function loadVuaPhaLuoiPage() {
    const content = `
        <div class="card shadow-sm fade-in">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0"><i class="bi bi-trophy-fill"></i> Cầu Thủ Vua Phá Lưới</h4>
            </div>
            <div class="card-body">
                <p class="lead">Tìm cầu thủ có tổng số bàn thắng cao nhất trong toàn bộ các trận đấu</p>
                <button class="btn btn-warning" onclick="queryVuaPhaLuoi()">
                    <i class="bi bi-search"></i> Truy Vấn
                </button>
                <div id="vuaphaluoi-result" class="mt-4"></div>
            </div>
        </div>
    `;
    
    document.getElementById('content-area').innerHTML = content;
}

async function queryVuaPhaLuoi() {
    document.getElementById('vuaphaluoi-result').innerHTML = showLoading();
    
    try {
        const result = await apiCall('vuaPhaLuoi');
        const data = result.data;
        
        if (!data) {
            document.getElementById('vuaphaluoi-result').innerHTML = showEmpty('Không có dữ liệu');
            return;
        }
        
        const html = `
            <div class="query-result">
                <h5><i class="bi bi-trophy-fill text-warning"></i> Kết Quả Truy Vấn</h5>
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Mã Cầu Thủ:</strong> ${data.MaCT}</p>
                        <p><strong>Họ Tên:</strong> ${data.HoTen || 'N/A'}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Tổng Bàn Thắng:</strong> <span class="badge bg-warning text-dark fs-5">${data.TongBanThang}</span></p>
                        <p><strong>Đội Bóng:</strong> ${data.MaDB || 'N/A'}</p>
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('vuaphaluoi-result').innerHTML = html;
    } catch (error) {
        document.getElementById('vuaphaluoi-result').innerHTML = 
            `<div class="alert alert-danger">Lỗi: ${error.message}</div>`;
    }
}

// ==================== TRẬN ĐẤU THEO ĐIỀU KIỆN ====================
function loadTranDauTheoDieuKienPage() {
    const content = `
        <div class="card shadow-sm fade-in">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-filter"></i> Trận Đấu Theo Cầu Thủ & Trọng Tài</h4>
            </div>
            <div class="card-body">
                <p class="lead">Tìm các trận đấu có cầu thủ và trọng tài cụ thể</p>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Họ Tên Cầu Thủ</label>
                            <input type="text" class="form-control" id="query_hoTen" placeholder="VD: Nguyễn Công Phượng">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Trọng Tài</label>
                            <input type="text" class="form-control" id="query_trongTai" placeholder="VD: Nguyễn Trọng Thư">
                        </div>
                    </div>
                </div>
                <button class="btn btn-primary" onclick="queryTranDauTheoDieuKien()">
                    <i class="bi bi-search"></i> Truy Vấn
                </button>
                <div id="query-result" class="mt-4"></div>
            </div>
        </div>
    `;
    
    document.getElementById('content-area').innerHTML = content;
}

async function queryTranDauTheoDieuKien() {
    const hoTen = document.getElementById('query_hoTen').value.trim();
    const trongTai = document.getElementById('query_trongTai').value.trim();
    
    if (!hoTen || !trongTai) {
        showNotification('Vui lòng nhập đầy đủ thông tin', 'warning');
        return;
    }
    
    document.getElementById('query-result').innerHTML = showLoading();
    
    try {
        const result = await apiCall('tranDauTheoCauThuTrongTai', 'GET', { hoTen, trongTai });
        const data = result.data;
        
        if (data.length === 0) {
            document.getElementById('query-result').innerHTML = showEmpty('Không tìm thấy trận đấu nào');
            return;
        }
        
        let html = `
            <div class="query-result">
                <h5><i class="bi bi-check-circle text-success"></i> Tìm thấy ${data.length} trận đấu</h5>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Mã Trận</th>
                                <th>Đội 1</th>
                                <th>Tỉ Số</th>
                                <th>Đội 2</th>
                                <th>Trọng Tài</th>
                                <th>Sân Đấu</th>
                            </tr>
                        </thead>
                        <tbody>
        `;
        
        data.forEach(item => {
            const tiSo = item.TiSo || '0 - 0';
            html += `
                <tr>
                    <td><strong>${item.MaTD}</strong></td>
                    <td>${item.MaDB1}</td>
                    <td><span class="badge bg-primary fs-6">${tiSo}</span></td>
                    <td>${item.MaDB2}</td>
                    <td>${item.TrongTai}</td>
                    <td>${item.SanDau}</td>
                </tr>
            `;
        });
        
        html += '</tbody></table></div></div>';
        
        document.getElementById('query-result').innerHTML = html;
    } catch (error) {
        document.getElementById('query-result').innerHTML = 
            `<div class="alert alert-danger">Lỗi: ${error.message}</div>`;
    }
}

// ==================== KIỂM TRA CÙNG CLB ====================
function loadKiemTraCLBPage() {
    const content = `
        <div class="card shadow-sm fade-in">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="bi bi-diagram-3"></i> Kiểm Tra Hai Cầu Thủ Cùng Câu Lạc Bộ</h4>
            </div>
            <div class="card-body">
                <p class="lead">Kiểm tra xem hai cầu thủ có chơi cho cùng câu lạc bộ hay không</p>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Cầu Thủ 1</label>
                            <input type="text" class="form-control" id="clb_hoTen1" placeholder="VD: Nguyễn Quang Hải">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Cầu Thủ 2</label>
                            <input type="text" class="form-control" id="clb_hoTen2" placeholder="VD: Đoàn Văn Hậu">
                        </div>
                    </div>
                </div>
                <button class="btn btn-success" onclick="kiemTraCungCLB()">
                    <i class="bi bi-search"></i> Kiểm Tra
                </button>
                <div id="clb-result" class="mt-4"></div>
            </div>
        </div>
    `;
    
    document.getElementById('content-area').innerHTML = content;
}

async function kiemTraCungCLB() {
    const hoTen1 = document.getElementById('clb_hoTen1').value.trim();
    const hoTen2 = document.getElementById('clb_hoTen2').value.trim();
    
    if (!hoTen1 || !hoTen2) {
        showNotification('Vui lòng nhập tên cả hai cầu thủ', 'warning');
        return;
    }
    
    document.getElementById('clb-result').innerHTML = showLoading();
    
    try {
        const result = await apiCall('kiemTraCungCLB', 'GET', { hoTen1, hoTen2 });
        const data = result.data;
        
        if (!data.result && (!data.cauThu1 || !data.cauThu2)) {
            // Hiển thị thông báo không tìm thấy
            const html = `
                <div class="alert alert-danger">
                    <h5><i class="bi bi-x-circle-fill"></i> ${data.message}</h5>
                    ${data.cauThu1 ? `<p><strong>Tìm thấy:</strong> ${data.cauThu1.HoTen} (${data.cauThu1.MaCT})</p>` : ''}
                    ${data.cauThu2 ? `<p><strong>Tìm thấy:</strong> ${data.cauThu2.HoTen} (${data.cauThu2.MaCT})</p>` : ''}
                </div>
            `;
            document.getElementById('clb-result').innerHTML = html;
            return;
        }
        
        const icon = data.result ? 'check-circle-fill text-success' : 'x-circle-fill text-danger';
        const color = data.result ? 'success' : 'danger';
        
        const html = `
            <div class="query-result border-${color}">
                <h5><i class="bi bi-${icon}"></i> ${data.message}</h5>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6>Cầu thủ 1</h6>
                                <p><strong>Tên:</strong> ${data.cauThu1.HoTen}</p>
                                <p><strong>Mã:</strong> ${data.cauThu1.MaCT}</p>
                                <p><strong>CLB:</strong> ${data.clb1}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6>Cầu thủ 2</h6>
                                <p><strong>Tên:</strong> ${data.cauThu2.HoTen}</p>
                                <p><strong>Mã:</strong> ${data.cauThu2.MaCT}</p>
                                <p><strong>CLB:</strong> ${data.clb2}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('clb-result').innerHTML = html;
    } catch (error) {
        document.getElementById('clb-result').innerHTML = 
            `<div class="alert alert-danger">Lỗi: ${error.message}</div>`;
    }
}

// ==================== NAVIGATION ====================
document.addEventListener('DOMContentLoaded', function() {
    const menuItems = document.querySelectorAll('[data-page]');
    
    menuItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            menuItems.forEach(mi => mi.classList.remove('active'));
            this.classList.add('active');
            
            const page = this.getAttribute('data-page');
            
            switch(page) {
                case 'doibong':
                    loadDoiBongPage();
                    break;
                case 'cauthu':
                    loadCauThuPage();
                    break;
                case 'trandau':
                    loadTranDauPage();
                    break;
                case 'thamgia':
                    loadThamGiaPage();
                    break;
                case 'vuaphaluoi':
                    loadVuaPhaLuoiPage();
                    break;
                case 'trandau-cauthu-trongtai':
                    loadTranDauTheoDieuKienPage();
                    break;
                case 'kiemtra-clb':
                    loadKiemTraCLBPage();
                    break;
                default:
                    document.getElementById('content-area').innerHTML = 
                        `<div class="alert alert-info">Trang ${page} đang phát triển...</div>`;
            }
        });
    });
    
    // Load MongoDB stats on page load
    refreshMongoStats();
    // Refresh every 10 seconds
    setInterval(refreshMongoStats, 10000);
    
    // Start site health monitoring
    startSiteMonitoring();
});

// ==================== MONGODB STATS ====================
async function refreshMongoStats() {
    try {
        const result = await apiCall('getMongoStats');
        const data = result.data;
        
        // Update status badge
        const statusBadge = document.getElementById('mongo-status');
        if (statusBadge) {
            statusBadge.textContent = data.status === 'online' ? 'Online' : 'Offline';
            statusBadge.className = data.status === 'online' ? 'badge bg-success' : 'badge bg-danger';
        }
        
        // Update stats
        const totalLogs = document.getElementById('total-logs');
        const insertLogs = document.getElementById('insert-logs');
        const updateLogs = document.getElementById('update-logs');
        const deleteLogs = document.getElementById('delete-logs');
        
        if (totalLogs) totalLogs.textContent = data.total;
        if (insertLogs) insertLogs.textContent = data.insert;
        if (updateLogs) updateLogs.textContent = data.update;
        if (deleteLogs) deleteLogs.textContent = data.delete;
        
        console.log('MongoDB Stats Updated:', data);
    } catch (error) {
        console.error('MongoDB Stats Error:', error);
        const statusBadge = document.getElementById('mongo-status');
        if (statusBadge) {
            statusBadge.textContent = 'Error';
            statusBadge.className = 'badge bg-danger';
        }
    }
}

// ==================== SITE HEALTH MONITORING ====================
let previousSiteStatus = {
    site_a: null,
    site_b: null,
    site_global: null,
    mongodb: null
};

function startSiteMonitoring() {
    // Check immediately
    checkSiteHealth();
    
    // Then check every 5 seconds
    setInterval(checkSiteHealth, 5000);
}

async function checkSiteHealth() {
    try {
        const result = await apiCall('checkSiteHealth');
        const health = result.data;
        
        // Update Site A
        updateSiteStatus('site_a', health.site_a, 'Site A (Miền Bắc)');
        
        // Update Site B
        updateSiteStatus('site_b', health.site_b, 'Site B (Miền Nam)');
        
        // Update Site Global
        updateSiteStatus('site_global', health.site_global, 'Site Global');
        
        // Update MongoDB status
        const mongoStatus = document.getElementById('mongo-status');
        if (mongoStatus) {
            mongoStatus.textContent = health.mongodb.status === 'online' ? 'Online' : 'Offline';
            mongoStatus.className = health.mongodb.status === 'online' ? 'badge bg-success' : 'badge bg-danger';
        }
        
        // Check for status changes and show notifications
        checkStatusChanges(health);
        
    } catch (error) {
        console.error('Site Health Check Error:', error);
    }
}

function updateSiteStatus(siteKey, siteData, siteName) {
    // Find the site status element by searching for the text
    const siteElements = document.querySelectorAll('.card-body .d-flex');
    siteElements.forEach(elem => {
        const spanText = elem.querySelector('span')?.textContent;
        if (spanText && spanText.includes(siteName)) {
            const badge = elem.querySelector('.badge');
            if (badge) {
                const isOnline = siteData.status === 'online';
                badge.textContent = isOnline ? 'Online' : 'Offline';
                badge.className = isOnline ? 'badge bg-success' : 'badge bg-danger';
                
                // Update icon color
                const icon = elem.querySelector('i');
                if (icon) {
                    icon.className = isOnline ? 'bi bi-circle-fill text-success' : 'bi bi-circle-fill text-danger';
                }
                
                // Add response time if online
                if (isOnline && siteData.response_time) {
                    badge.textContent = `Online (${siteData.response_time}ms)`;
                }
            }
        }
    });
}

function checkStatusChanges(currentHealth) {
    const sites = ['site_a', 'site_b', 'site_global', 'mongodb'];
    const siteNames = {
        'site_a': 'Site A (Miền Bắc)',
        'site_b': 'Site B (Miền Nam)',
        'site_global': 'Site Global',
        'mongodb': 'MongoDB Logger'
    };
    
    sites.forEach(siteKey => {
        const currentStatus = currentHealth[siteKey].status;
        const previousStatus = previousSiteStatus[siteKey];
        
        if (previousStatus !== null && previousStatus !== currentStatus) {
            const siteName = siteNames[siteKey];
            
            if (currentStatus === 'online') {
                showNotification(`✅ ${siteName} đã hoạt động trở lại!`, 'success');
            } else {
                showNotification(`⚠️ ${siteName} đã ngừng hoạt động!`, 'danger');
            }
        }
        
        previousSiteStatus[siteKey] = currentStatus;
    });
}
