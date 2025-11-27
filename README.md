# 🏆 Hệ Thống Quản Lý Giải V.League 1

[![Docker](https://img.shields.io/badge/Docker-2496ED?style=flat&logo=docker&logoColor=white)](https://www.docker.com/)
[![SQL Server](https://img.shields.io/badge/SQL%20Server-CC2927?style=flat&logo=microsoft-sql-server&logoColor=white)](https://www.microsoft.com/sql-server)
[![MongoDB](https://img.shields.io/badge/MongoDB-47A248?style=flat&logo=mongodb&logoColor=white)](https://www.mongodb.com/)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)

## 📋 Thông tin đồ án

- **Môn học**: Cơ sở dữ liệu phân tán
- **Đề tài**: Quản lý thông tin giải bóng đá V.League 1
- **Kiến trúc**: Distributed Database với 3 SQL Server Sites
- **Công nghệ**: SQL Server 2022, PHP 8.2, MongoDB 7.0, Docker

## 🎯 Tính năng

### ✨ Quản lý dữ liệu
- ✅ **Quản lý đội bóng** - Phân mảnh theo vùng (Miền Bắc A-M, Miền Nam N-Z)
- ✅ **Quản lý cầu thủ** - Tự động route theo đội bóng
- ✅ **Quản lý trận đấu** - Lưu trữ tại Site Global
- ✅ **Quản lý tham gia** - Ghi nhận số bàn thắng

### 🔍 Truy vấn đặc biệt
- 🥇 **Vua phá lưới** - Top cầu thủ ghi bàn nhiều nhất
- 🏟️ **Trận đấu theo điều kiện** - Tìm kiếm theo cầu thủ và trọng tài
- 🤝 **Kiểm tra cùng CLB** - Xác nhận 2 cầu thủ cùng đội

### 📊 Monitoring & Logging
- 📈 MongoDB logging tất cả operations (INSERT, UPDATE, DELETE)
- ⚡ Health check các sites với response time
- 🎨 Dashboard hiển thị thống kê realtime

## 🏗️ Kiến trúc hệ thống

```
┌─────────────────────────┐
│   PHP Web Application   │
│      (Port 8080)        │
│  ┌──────────────────┐   │
│  │   API Router     │   │
│  │   GlobalView     │   │
│  └──────────────────┘   │
└──────────┬──────────────┘
           │
    ┌──────┴────────┐
    ▼               ▼
┌──────────┐  ┌──────────┐  ┌──────────────┐
│ Site A   │  │ Site B   │  │ Site Global  │
│ (1433)   │  │ (1434)   │  │   (1435)     │
├──────────┤  ├──────────┤  ├──────────────┤
│DoiBong   │  │DoiBong   │  │DoiBong_View  │
│ A-M      │  │ N-Z      │  │TranDau       │
│CauThu    │  │CauThu    │  │ThamGia       │
│Miền Bắc  │  │Miền Nam  │  │Linked Servers│
└──────────┘  └──────────┘  └──────────────┘
                     │
                     ▼
            ┌────────────────┐
            │    MongoDB     │
            │   (27017)      │
            │ operation_logs │
            └────────────────┘
```

### 📐 Phân mảnh dữ liệu

- **Site A (Miền Bắc)**: Đội bóng có tên từ A-M (CAHN, HNFC, HPFC, NDFC)
- **Site B (Miền Nam)**: Đội bóng có tên từ N-Z (HAGL, BDFC, SGFC, CTFC)
- **Site Global**: Trận đấu và thông tin tham gia (không phân mảnh)

## 🛠️ Công nghệ sử dụng

| Thành phần | Công nghệ | Version | Port |
|------------|-----------|---------|------|
| **Database** | SQL Server | 2022 | 1433, 1434, 1435 |
| **Logging** | MongoDB | 7.0 | 27017 |
| **Backend** | PHP | 8.2 | 8080 |
| **Web Server** | Apache | 2.4 | 80 |
| **Container** | Docker | Latest | - |

## 🚀 Cài đặt và chạy

### Yêu cầu hệ thống
- ✅ Docker Desktop for Windows
- ✅ PowerShell 5.1+
- ✅ 4GB RAM (khuyến nghị 8GB)
- ✅ 10GB disk space

### Khởi động hệ thống

```powershell
# 1. Clone repository
git clone https://github.com/YOUR_USERNAME/CSDLPT_DoAn_VLeague.git
cd CSDLPT_DoAn_VLeague

# 2. Khởi động Docker Desktop

# 3. Khởi động các containers
docker-compose up -d

# 4. Khởi tạo databases
.\init_sqlserver.ps1

# 5. Truy cập ứng dụng
# http://localhost:8080
```

### Dừng hệ thống

```powershell
# Dừng containers
docker-compose down

# Xóa dữ liệu (nếu cần reset)
docker-compose down -v
```

## 📁 Cấu trúc project

```
CSDLPT_DoAn_Proj7/
├── 📂 app/
│   ├── api.php                 # REST API endpoints
│   ├── index.php               # Web interface
│   ├── Dockerfile              # PHP container config
│   ├── 📂 config/
│   │   ├── database.php        # Database connections
│   │   └── logger.php          # MongoDB logger
│   ├── 📂 models/
│   │   └── GlobalView.php      # Business logic layer
│   ├── 📂 css/
│   │   └── style.css           # Styling
│   └── 📂 js/
│       └── app.js              # Frontend logic
├── 📂 database/
│   ├── 📂 site_a/
│   │   └── init.sql            # Site A schema & data
│   ├── 📂 site_b/
│   │   └── init.sql            # Site B schema & data
│   └── 📂 site_global/
│       └── init.sql            # Site Global schema & data
├── docker-compose.yml          # Docker orchestration
├── init_sqlserver.ps1          # Database init script
├── HUONG_DAN.md               # Chi tiết hướng dẫn
├── QUICK_START.md             # Hướng dẫn nhanh
└── README.md                  # File này
```

## 🔌 Kết nối Database

### SQL Server Management Studio (SSMS)

| Site | Server | Database | Username | Password |
|------|--------|----------|----------|----------|
| **Site A** | `localhost,1433` | SiteA_DB | sa | StrongPass123! |
| **Site B** | `localhost,1434` | SiteB_DB | sa | StrongPass123! |
| **Site Global** | `localhost,1435` | SiteGlobal_DB | sa | StrongPass123! |

⚠️ **Lưu ý**: Chọn "Trust server certificate" khi kết nối

### MongoDB Compass

```
Connection String: mongodb://localhost:27017
Database: distributed_db_logs
Collection: operation_logs
```

## 📸 Screenshots

### Dashboard
![Dashboard](screenshots/dashboard.png)

### Quản lý đội bóng
![Đội bóng](screenshots/doibong_list.png)

### Truy vấn vua phá lưới
![Vua phá lưới](screenshots/truyvan_vuaphaluoi.png)

## 🧪 Testing

```powershell
# Kiểm tra containers đang chạy
docker ps

# Kiểm tra logs
docker logs php_app
docker logs sqlserver_site_a
docker logs mongodb_logging

# Test kết nối database
docker exec sqlserver_site_a /opt/mssql-tools18/bin/sqlcmd -S localhost -U sa -P "StrongPass123!" -C -Q "SELECT @@VERSION"
```

## 📚 Tài liệu bổ sung

- [📖 HUONG_DAN.md](HUONG_DAN.md) - Hướng dẫn chi tiết
- [⚡ QUICK_START.md](QUICK_START.md) - Hướng dẫn nhanh
- [🏛️ ARCHITECTURE_SQLSERVER.md](ARCHITECTURE_SQLSERVER.md) - Kiến trúc SQL Server

## 🤝 Đóng góp

Đây là đồ án học tập. Mọi góp ý xin gửi qua Issues.

## 📄 License

Đồ án học tập - Không sử dụng cho mục đích thương mại

## 👥 Tác giả

- **Sinh viên**: [Tên của bạn]
- **MSSV**: [MSSV của bạn]
- **Lớp**: [Lớp của bạn]
- **Trường**: [Tên trường]

---

⭐ Nếu project hữu ích, hãy cho một star!
