# Hệ Thống Quản Lý Bóng Đá Phân Tán - V.League 1 Việt Nam

## 🎯 Giới Thiệu

Đồ án mô phỏng **hệ thống quản lý đội bóng, cầu thủ và kết quả thi đấu** trong môi trường **cơ sở dữ liệu phân tán**.

Ứng dụng được xây dựng với:
- **PHP** (View toàn cục)
- **MySQL** (3 sites phân tán)
- **MongoDB** (Logging operations)
- **Docker Compose** (Giả lập môi trường phân tán)
- **Bootstrap 5** (Giao diện đẹp, responsive)

## 📊 Kiến Trúc Hệ Thống

```
┌─────────────────┐       ┌─────────────────┐       ┌─────────────────┐
│   Site A        │       │   Site B        │       │   Site Global   │
│   (A-M)         │       │   (N-Z)         │       │                 │
├─────────────────┤       ├─────────────────┤       ├─────────────────┤
│ DoiBong         │       │ DoiBong         │       │ TranDau         │
│ - HNFC          │       │ - SLNA          │       │ - TD001         │
│ - HAGL          │       │ - VTFC          │       │ - TD002         │
│ - BBD           │       │ - SHBDN         │       │ - ...           │
│ - HPFC          │       │ - THFC          │       │                 │
│ - CAHN          │       │ - NDFC          │       │ ThamGia         │
│                 │       │                 │       │ - All records   │
│ CauThu          │       │ CauThu          │       │                 │
│ - CT001-CT017   │       │ - CT018-CT034   │       │                 │
└─────────────────┘       └─────────────────┘       └─────────────────┘
         │                         │                         │
         └─────────────────────────┴─────────────────────────┘
                                   │
                    ┌──────────────▼──────────────┐
                    │      PHP Application        │
                    │    (Global View Layer)      │
                    └──────────────┬──────────────┘
                                   │
                    ┌──────────────▼──────────────┐
                    │         MongoDB             │
                    │    (Operation Logging)      │
                    └─────────────────────────────┘
```

## 🗄️ Lược Đồ Cơ Sở Dữ Liệu

### Site A & Site B
```sql
DoiBong(MaDB, TenDB, CLB)
CauThu(MaCT, HoTen, MaDB)
```

### Site Global
```sql
TranDau(MaTD, MaDB1, MaDB2, TrongTai, SanDau)
ThamGia(MaTD, MaCT, SoTrai)
```

## 📦 Phân Mảnh Dữ Liệu

| Site | Tiêu Chí | Dữ Liệu |
|------|----------|---------|
| **Site A** | MaDB bắt đầu từ **A-M** | Hà Nội FC, HAGL, Becamex BD, Hải Phòng, CAHN |
| **Site B** | MaDB bắt đầu từ **N-Z** | SLNA, Viettel, SHB Đà Nẵng, Thanh Hóa, Nam Định |
| **Site Global** | Tất cả | TranDau, ThamGia (toàn bộ trận đấu) |

**Ràng buộc:** DoiBong ở site nào thì tất cả CauThu của đội đó phải nằm ở site đó.

## 🚀 Cài Đặt & Chạy

### Yêu Cầu
- Docker Desktop
- Docker Compose
- 8GB RAM trở lên
- Port 3307, 3308, 3309, 8080, 27017 chưa được sử dụng

### Các Bước

1. **Clone/Download project**
```bash
cd CSDLPT_DoAn_Proj7
```

2. **Khởi động tất cả services**
```bash
docker-compose up -d
```

3. **Kiểm tra trạng thái**
```bash
docker-compose ps
```

Tất cả services phải ở trạng thái `Up`:
- `mysql_site_a` (Port 3307)
- `mysql_site_b` (Port 3308)
- `mysql_site_global` (Port 3309)
- `mongodb_logging` (Port 27017)
- `php_app` (Port 8080)

4. **Truy cập ứng dụng**

Mở trình duyệt: **http://localhost:8080**

5. **Dừng hệ thống**
```bash
docker-compose down
```

6. **Xóa toàn bộ dữ liệu (nếu cần)**
```bash
docker-compose down -v
```

## 💻 Sử Dụng

### 1️⃣ Quản Lý CRUD

#### Đội Bóng
- Xem danh sách đội bóng (UNION từ Site A và Site B)
- Thêm đội bóng mới (tự động định tuyến đến site phù hợp)
- Sửa thông tin đội bóng
- Xóa đội bóng (cascade xóa cầu thủ)

#### Cầu Thủ
- Xem danh sách cầu thủ (UNION từ Site A và Site B)
- Thêm cầu thủ (phải thuộc đội bóng đã có)
- Sửa thông tin cầu thủ (tự động chuyển site nếu đổi đội)
- Xóa cầu thủ

#### Trận Đấu
- Xem danh sách trận đấu (từ Site Global)
- Thêm trận đấu mới
- Sửa thông tin trận đấu
- Xóa trận đấu (cascade xóa ThamGia)

#### Tham Gia
- Xem ai tham gia trận nào, ghi bao nhiêu bàn
- Thêm thông tin tham gia
- Cập nhật số bàn thắng
- Xóa thông tin tham gia

### 2️⃣ Truy Vấn Đặc Biệt

#### Truy Vấn 1: Cầu Thủ Vua Phá Lưới
**Mô tả:** Tìm cầu thủ có tổng số bàn thắng cao nhất.

**Output:**
- Mã cầu thủ
- Họ tên
- Tổng số bàn thắng

#### Truy Vấn 2: Trận Đấu Theo Cầu Thủ & Trọng Tài
**Input:**
- Họ tên cầu thủ
- Tên trọng tài

**Output:** Danh sách trận đấu có cầu thủ này tham gia và do trọng tài này điều khiển.

#### Truy Vấn 3: Kiểm Tra Cùng Câu Lạc Bộ
**Input:**
- Họ tên cầu thủ 1
- Họ tên cầu thủ 2

**Output:** Có cùng câu lạc bộ hay không.

## 🔍 Mức Trong Suốt

| Mức | Cách Thực Hiện |
|-----|----------------|
| **Trong suốt phân mảnh** | View toàn cục UNION ALL dữ liệu từ các site |
| **Trong suốt vị trí** | PHP tự động định tuyến dựa trên MaDB |
| **Trong suốt sao chép** | Không áp dụng (mỗi mảnh chỉ có 1 bản sao) |

## 📝 Dữ Liệu Mẫu

### Đội Bóng
- **Hà Nội FC** (HNFC) - Site A
- **Hoàng Anh Gia Lai** (HAGL) - Site A
- **Becamex Bình Dương** (BBD) - Site A
- **Hải Phòng FC** (HPFC) - Site A
- **Công An Hà Nội** (CAHN) - Site A
- **SHB Đà Nẵng** (SHBDN) - Site B
- **Sông Lam Nghệ An** (SLNA) - Site B
- **Thanh Hóa FC** (THFC) - Site B
- **Viettel FC** (VTFC) - Site B
- **Nam Định FC** (NDFC) - Site B

### Cầu Thủ Nổi Bật
- Nguyễn Quang Hải (Hà Nội FC)
- Nguyễn Công Phượng (HAGL)
- Tiến Linh (Becamex BD)
- Phan Văn Đức (SLNA)
- Hoàng Đức (Viettel FC)
- ... và nhiều cầu thủ khác

### Trận Đấu
- TD001: Hà Nội FC vs SLNA (Sân Hàng Đẫy)
- TD002: HAGL vs Viettel FC (Sân Pleiku)
- TD003: Becamex BD vs Thanh Hóa FC (Sân Gò Đậu)
- ... và nhiều trận khác

## 🔧 Cấu Trúc Thư Mục

```
CSDLPT_DoAn_Proj7/
├── docker-compose.yml          # Docker orchestration
├── README.md                   # File này
├── database/
│   ├── site_a/
│   │   └── init.sql           # Schema & data Site A
│   ├── site_b/
│   │   └── init.sql           # Schema & data Site B
│   └── site_global/
│       └── init.sql           # Schema & data Site Global
└── app/
    ├── Dockerfile              # PHP container config
    ├── php.ini                 # PHP settings
    ├── index.php               # Main page
    ├── api.php                 # REST API endpoints
    ├── config/
    │   ├── database.php        # Database connection manager
    │   └── logger.php          # MongoDB logger
    ├── models/
    │   └── GlobalView.php      # Business logic & global views
    ├── css/
    │   └── style.css           # Custom styles
    └── js/
        └── app.js              # Frontend logic
```

## 🐛 Troubleshooting

### Lỗi: Port đã được sử dụng
```bash
# Kiểm tra port đang dùng
netstat -ano | findstr :3307
netstat -ano | findstr :8080

# Sửa port trong docker-compose.yml
ports:
  - "3310:3306"  # Thay vì 3307
```

### Lỗi: Container không khởi động
```bash
# Xem logs
docker-compose logs mysql_site_a
docker-compose logs php_app

# Restart container
docker-compose restart php_app
```

### Lỗi: Không kết nối được database
```bash
# Vào container PHP để test
docker exec -it php_app bash
ping mysql_site_a
```

### Reset toàn bộ hệ thống
```bash
docker-compose down -v
docker-compose up -d --build
```

## 🎓 Thông Tin Đồ Án

**Môn học:** Cơ Sở Dữ Liệu Phân Tán  
**Đề tài:** Hệ thống quản lý đội bóng, cầu thủ và kết quả thi đấu  
**Công nghệ:**
- Backend: PHP 8.2
- Database: MySQL 8.0 (phân tán)
- Logging: MongoDB 7.0
- Container: Docker & Docker Compose
- Frontend: Bootstrap 5, Vanilla JavaScript

## 📚 Tài Liệu Tham Khảo

- [Docker Documentation](https://docs.docker.com/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [MongoDB PHP Driver](https://www.mongodb.com/docs/drivers/php/)
- [Bootstrap 5](https://getbootstrap.com/docs/5.3/)

## 📧 Liên Hệ

Nếu có thắc mắc về đồ án, vui lòng liên hệ qua email hoặc tạo issue trên repository.

---

**© 2025 - Distributed Database Project - V.League 1 Management System**
