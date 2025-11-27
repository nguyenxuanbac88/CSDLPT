# Hướng Dẫn Sử Dụng Chi Tiết

## 📖 Mục Lục
1. [Cài Đặt](#cài-đặt)
2. [Khởi Động Hệ Thống](#khởi-động-hệ-thống)
3. [Sử Dụng Giao Diện](#sử-dụng-giao-diện)
4. [CRUD Operations](#crud-operations)
5. [Truy Vấn Đặc Biệt](#truy-vấn-đặc-biệt)
6. [MongoDB Logging](#mongodb-logging)
7. [FAQ](#faq)

---

## Cài Đặt

### Bước 1: Cài Docker Desktop

1. Tải Docker Desktop cho Windows: https://www.docker.com/products/docker-desktop
2. Cài đặt và khởi động Docker Desktop
3. Kiểm tra cài đặt:
```bash
docker --version
docker-compose --version
```

### Bước 2: Tải Project

```bash
# Clone hoặc extract project vào thư mục
cd Desktop
cd CSDLPT_DoAn_Proj7
```

### Bước 3: Kiểm Tra Cấu Trúc

Đảm bảo có đầy đủ các file:
```
CSDLPT_DoAn_Proj7/
├── docker-compose.yml
├── database/
│   ├── site_a/init.sql
│   ├── site_b/init.sql
│   └── site_global/init.sql
└── app/
    ├── Dockerfile
    ├── php.ini
    ├── index.php
    ├── api.php
    ├── config/
    ├── models/
    ├── css/
    └── js/
```

---

## Khởi Động Hệ Thống

### Lần Đầu Khởi Động

```bash
# 1. Mở PowerShell hoặc Command Prompt
cd "C:\Users\admin\OneDrive - Ho Chi Minh City University of Foreign Languages and Information Technology - HUFLIT\Desktop\CSDLPT_DoAn_Proj7"

# 2. Build và khởi động tất cả containers
docker-compose up -d --build

# 3. Chờ khoảng 30-60 giây để MySQL initialize
# 4. Kiểm tra trạng thái
docker-compose ps
```

Kết quả mong đợi:
```
NAME                COMMAND                  SERVICE             STATUS
mongodb_logging     "docker-entrypoint..."   mongodb             Up
mysql_site_a        "docker-entrypoint..."   mysql_site_a        Up
mysql_site_b        "docker-entrypoint..."   mysql_site_b        Up
mysql_site_global   "docker-entrypoint..."   mysql_site_global   Up
php_app             "docker-php-entryp..."   php_app             Up
```

### Các Lần Sau

```bash
# Khởi động
docker-compose start

# Dừng
docker-compose stop

# Khởi động lại
docker-compose restart
```

### Truy Cập Ứng Dụng

Mở trình duyệt: **http://localhost:8080**

---

## Sử Dụng Giao Diện

### Trang Chủ

Khi vào lần đầu, bạn sẽ thấy:
- **Sidebar bên trái:** Menu chức năng
- **Khu vực chính:** Màn hình chào mừng với thông tin kiến trúc
- **Trạng thái sites:** Hiển thị Site A, B, Global đang online

### Menu Chức Năng

#### Quản Lý CRUD
- 🛡️ **Quản Lý Đội Bóng:** Thêm, sửa, xóa, xem đội bóng
- 👥 **Quản Lý Cầu Thủ:** Thêm, sửa, xóa, xem cầu thủ
- 📅 **Quản Lý Trận Đấu:** Thêm, sửa, xóa, xem trận đấu
- ✅ **Quản Lý Tham Gia:** Thêm, sửa, xóa thông tin cầu thủ tham gia trận đấu

#### Truy Vấn Đặc Biệt
- 🏆 **Vua Phá Lưới:** Tìm cầu thủ ghi nhiều bàn nhất
- 🔍 **Trận Đấu Theo Điều Kiện:** Tìm trận đấu theo cầu thủ và trọng tài
- 🔗 **Kiểm Tra Cùng CLB:** Kiểm tra 2 cầu thủ có cùng câu lạc bộ không

---

## CRUD Operations

### 1. Quản Lý Đội Bóng

#### Thêm Đội Bóng Mới

1. Click menu **"Quản Lý Đội Bóng"**
2. Click nút **"Thêm Đội Bóng"**
3. Điền thông tin:
   - **Mã Đội Bóng:** Phải bắt đầu bằng chữ cái
     - A-M → lưu vào Site A
     - N-Z → lưu vào Site B
     - VD: `HNFC`, `SLNA`, `VTFC`
   - **Tên Đội Bóng:** VD: `Hà Nội FC`
   - **Câu Lạc Bộ:** VD: `V.League 1`
4. Click **"Lưu"**

**Lưu ý:** Hệ thống tự động định tuyến đến site phù hợp dựa trên ký tự đầu của MaDB.

#### Sửa Đội Bóng

1. Tìm đội bóng trong danh sách
2. Click nút **"Sửa"** (màu vàng)
3. Chỉnh sửa thông tin (không thể đổi MaDB)
4. Click **"Lưu"**

#### Xóa Đội Bóng

1. Click nút **"Xóa"** (màu đỏ)
2. Xác nhận xóa
3. **Cảnh báo:** Tất cả cầu thủ của đội này cũng sẽ bị xóa (CASCADE)

### 2. Quản Lý Cầu Thủ

#### Thêm Cầu Thủ Mới

1. Click menu **"Quản Lý Cầu Thủ"**
2. Click **"Thêm Cầu Thủ"**
3. Điền:
   - **Mã Cầu Thủ:** VD: `CT035`
   - **Họ Tên:** VD: `Nguyễn Văn A`
   - **Đội Bóng:** Chọn từ dropdown (chỉ hiện đội có sẵn)
4. Click **"Lưu"**

**Quan trọng:** 
- Cầu thủ sẽ tự động được lưu vào cùng site với đội bóng
- Đội bóng phải tồn tại trước khi thêm cầu thủ

#### Sửa Cầu Thủ

- Có thể đổi tên, đổi đội bóng
- Nếu đổi sang đội bóng ở site khác, hệ thống tự động:
  1. Xóa ở site cũ
  2. Thêm vào site mới

#### Xóa Cầu Thủ

- Click **"Xóa"**, xác nhận

### 3. Quản Lý Trận Đấu

#### Thêm Trận Đấu

1. Click menu **"Quản Lý Trận Đấu"**
2. Click **"Thêm Trận Đấu"**
3. Điền:
   - **Mã Trận Đấu:** VD: `TD007`
   - **Đội Bóng 1:** Chọn đội nhà
   - **Đội Bóng 2:** Chọn đội khách
   - **Trọng Tài:** VD: `Nguyễn Trọng Thư`
   - **Sân Đấu:** VD: `Sân Hàng Đẫy`
4. Click **"Lưu"**

**Lưu ý:** Tất cả trận đấu được lưu ở Site Global.

### 4. Quản Lý Tham Gia

#### Thêm Thông Tin Tham Gia

1. Click menu **"Quản Lý Tham Gia"**
2. Click **"Thêm Tham Gia"**
3. Điền:
   - **Mã Trận Đấu:** Chọn trận đấu
   - **Mã Cầu Thủ:** Chọn cầu thủ
   - **Số Bàn Thắng:** Nhập số (0 trở lên)
4. Click **"Lưu"**

#### Cập Nhật Số Bàn Thắng

- Click **"Sửa"** trên record cần update
- Đổi số bàn thắng
- Click **"Lưu"**

---

## Truy Vấn Đặc Biệt

### Truy Vấn 1: Vua Phá Lưới

**Mục đích:** Tìm cầu thủ ghi nhiều bàn nhất

**Cách dùng:**
1. Click menu **"Vua Phá Lưới"**
2. Click nút **"Truy Vấn"**
3. Xem kết quả:
   - Mã cầu thủ
   - Họ tên
   - Tổng số bàn thắng
   - Đội bóng

**SQL đằng sau:**
```sql
SELECT MaCT, SUM(SoTrai) as TongBanThang
FROM ThamGia
GROUP BY MaCT
ORDER BY TongBanThang DESC
LIMIT 1
```

### Truy Vấn 2: Trận Đấu Theo Cầu Thủ & Trọng Tài

**Mục đích:** Tìm trận đấu có cầu thủ X tham gia và do trọng tài Y điều khiển

**Cách dùng:**
1. Click menu **"Trận Đấu Theo Điều Kiện"**
2. Nhập:
   - **Họ Tên Cầu Thủ:** VD: `Nguyễn Công Phượng`
   - **Trọng Tài:** VD: `Nguyễn Trọng Thư`
3. Click **"Truy Vấn"**
4. Xem danh sách trận đấu thỏa mãn

**SQL đằng sau:**
```sql
SELECT DISTINCT td.*
FROM TranDau td
INNER JOIN ThamGia tg ON td.MaTD = tg.MaTD
INNER JOIN CauThu c ON tg.MaCT = c.MaCT
WHERE c.HoTen = 'Nguyễn Công Phượng' 
  AND td.TrongTai = 'Nguyễn Trọng Thư'
```

### Truy Vấn 3: Kiểm Tra Cùng Câu Lạc Bộ

**Mục đích:** Kiểm tra 2 cầu thủ có chơi cho cùng CLB không

**Cách dùng:**
1. Click menu **"Kiểm Tra Cùng CLB"**
2. Nhập:
   - **Cầu Thủ 1:** VD: `Nguyễn Quang Hải`
   - **Cầu Thủ 2:** VD: `Đoàn Văn Hậu`
3. Click **"Kiểm Tra"**
4. Xem kết quả:
   - Cùng câu lạc bộ: Hiển thị tên CLB
   - Khác câu lạc bộ: Hiển thị cả 2 CLB

---

## MongoDB Logging

### Xem Logs

**Cách 1: Qua MongoDB Compass**

1. Tải MongoDB Compass: https://www.mongodb.com/products/compass
2. Connect string: `mongodb://admin:admin123@localhost:27017`
3. Database: `distributed_db_logs`
4. Collection: `operation_logs`

**Cách 2: Qua Docker**

```bash
# Vào container MongoDB
docker exec -it mongodb_logging mongosh -u admin -p admin123

# Switch database
use distributed_db_logs

# Xem 10 logs gần nhất
db.operation_logs.find().sort({timestamp: -1}).limit(10)

# Đếm số operations theo type
db.operation_logs.aggregate([
  { $group: { _id: "$operation", count: { $sum: 1 } } }
])
```

### Cấu Trúc Log Document

```json
{
  "_id": ObjectId("..."),
  "operation": "INSERT",
  "table": "DoiBong",
  "data": { "maDB": "HNFC", "tenDB": "Hà Nội FC", "clb": "V.League 1" },
  "site": "SITE_A",
  "result": "success",
  "error": null,
  "timestamp": ISODate("2025-01-15T10:30:00Z"),
  "ip_address": "172.18.0.1",
  "user_agent": "Mozilla/5.0..."
}
```

---

## FAQ

### Q1: Làm sao biết dữ liệu lưu ở site nào?

**A:** Dựa vào ký tự đầu của MaDB:
- `A-M` → Site A (VD: HNFC, HAGL, BBD)
- `N-Z` → Site B (VD: SLNA, VTFC, THFC)
- TranDau, ThamGia → Site Global

Xem cột "Site" trong bảng để biết chính xác.

### Q2: Có thể thêm đội bóng có MaDB bắt đầu bằng số không?

**A:** Không. Theo yêu cầu, MaDB phải bắt đầu bằng chữ cái để hệ thống có thể phân mảnh đúng.

### Q3: Xóa đội bóng có ảnh hưởng gì?

**A:** Có. CASCADE sẽ xóa:
- Tất cả cầu thủ của đội đó
- Không xóa TranDau (vì chỉ lưu MaDB, không có khóa ngoại)

### Q4: Có thể chuyển cầu thủ sang đội khác không?

**A:** Có. Khi sửa cầu thủ và đổi MaDB:
- Nếu đội mới cùng site: UPDATE bình thường
- Nếu đội mới khác site: DELETE ở site cũ, INSERT ở site mới

### Q5: MongoDB có lưu gì?

**A:** MongoDB lưu log tất cả operations:
- INSERT, UPDATE, DELETE, SELECT
- Thời gian, site, kết quả, lỗi (nếu có)
- IP và User Agent

### Q6: Làm sao reset dữ liệu về ban đầu?

**A:**
```bash
docker-compose down -v
docker-compose up -d
```
Lệnh này xóa volumes và tạo lại từ `init.sql`.

### Q7: Port 8080 đã được dùng, làm sao?

**A:** Sửa trong `docker-compose.yml`:
```yaml
php_app:
  ports:
    - "8081:80"  # Đổi 8080 thành 8081
```
Rồi truy cập: `http://localhost:8081`

### Q8: Kiểm tra kết nối database?

**A:**
```bash
# Vào container PHP
docker exec -it php_app bash

# Test ping
ping mysql_site_a
ping mysql_site_b
ping mysql_site_global

# Test MySQL connection
mysql -h mysql_site_a -u root -proot123 -e "SHOW DATABASES;"
```

### Q9: Xem logs của container nào đó?

**A:**
```bash
# Logs PHP
docker-compose logs -f php_app

# Logs MySQL Site A
docker-compose logs -f mysql_site_a

# Logs tất cả
docker-compose logs -f
```

### Q10: Backup dữ liệu?

**A:**
```bash
# Backup Site A
docker exec mysql_site_a mysqldump -u root -proot123 site_a > backup_site_a.sql

# Backup Site B
docker exec mysql_site_b mysqldump -u root -proot123 site_b > backup_site_b.sql

# Backup Site Global
docker exec mysql_site_global mysqldump -u root -proot123 site_global > backup_global.sql

# Restore
docker exec -i mysql_site_a mysql -u root -proot123 site_a < backup_site_a.sql
```

---

## Thông Tin Thêm

### Kiểm Tra Performance

```bash
# CPU và RAM usage
docker stats

# Disk usage
docker system df
```

### Clean Up

```bash
# Xóa containers đã stop
docker container prune

# Xóa images không dùng
docker image prune

# Xóa volumes không dùng (CẨN THẬN!)
docker volume prune
```

---

**Chúc bạn thành công với đồ án! 🎉**
