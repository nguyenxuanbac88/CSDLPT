# KIẾN TRÚC SQL SERVER VỚI TRIGGER-BASED FRAGMENTATION

## Thay đổi so với MySQL

### 1. Database Engine
- **CŨ**: MySQL 8.0 (3 containers)
- **MỚI**: SQL Server 2022 (3 containers)

### 2. Ports
- Site A (Miền Bắc): `localhost:1433`
- Site B (Miền Nam): `localhost:1434`  
- Site Global: `localhost:1435`

### 3. Kiến trúc phân mảnh

#### MySQL (CŨ) - Application-Level Fragmentation:
```
PHP App → Quyết định Site → Ghi trực tiếp vào Site A hoặc Site B
```

#### SQL Server (MỚI) - Trigger-Based Fragmentation:
```
PHP App → Ghi vào Site Global (DoiBong_View/CauThu_View)
         ↓
    Trigger phân tích Vùng
         ↓
    Tự động ghi vào Site A (Miền Bắc) hoặc Site B (Miền Nam)
```

### 4. Linked Servers

Site Global có Linked Server đến:
- `SITE_A` → `sqlserver_site_a:1433/SiteA_DB`
- `SITE_B` → `sqlserver_site_b:1433/SiteB_DB`

### 5. Tables Structure

#### Site A & Site B:
- `DoiBong` (MaDB, TenDB, CLB, Vung)
- `CauThu` (MaCT, HoTen, MaDB)

#### Site Global:
- `DoiBong_View` (bảng view cục bộ, nhận INSERT/UPDATE/DELETE)
- `CauThu_View` (bảng view cục bộ, nhận INSERT/UPDATE/DELETE)
- `TranDau` (bảng thực, lưu trực tiếp)
- `ThamGia` (bảng thực, lưu trực tiếp)

### 6. Triggers

#### `trg_DoiBong_Insert` ON `DoiBong_View`:
```sql
INSTEAD OF INSERT
→ INSERT vào DoiBong_View (Site Global)
→ Kiểm tra Vung = 'Miền Bắc' → EXEC INSERT vào SITE_A
→ Kiểm tra Vung = 'Miền Nam' → EXEC INSERT vào SITE_B
```

#### `trg_DoiBong_Update` ON `DoiBong_View`:
```sql
INSTEAD OF UPDATE  
→ UPDATE DoiBong_View (Site Global)
→ Tìm Vung → EXEC UPDATE vào SITE_A hoặc SITE_B
```

#### `trg_DoiBong_Delete` ON `DoiBong_View`:
```sql
INSTEAD OF DELETE
→ Tìm Vung → EXEC DELETE từ SITE_A hoặc SITE_B
→ DELETE từ DoiBong_View
```

Tương tự cho CauThu_View.

### 7. PHP Code Changes

#### database.php:
- PDO DSN: `mysql:` → `sqlsrv:`
- Connection string: `Server=host,port;Database=db;TrustServerCertificate=yes`
- Query từ `DoiBong_View` thay vì query Site A/Site B riêng lẻ

#### GlobalView.php - INSERT/UPDATE/DELETE:
**QUAN TRỌNG**: Tất cả operations ghi phải đi qua Site Global:

```php
// CŨ (MySQL):
$site = DatabaseConfig::getSiteByVung($vung);
$conn = DatabaseConfig::getConnection($site);
$conn->prepare("INSERT INTO DoiBong ...");

// MỚI (SQL Server với Triggers):
$conn = DatabaseConfig::getConnection('SITE_GLOBAL');
$conn->prepare("INSERT INTO DoiBong_View ...");
// Trigger tự động phân phối đến Site A hoặc Site B
```

#### GlobalView.php - SELECT:
Có 2 cách:

**Cách 1**: Query từ Site Global View (đơn giản):
```php
$conn = DatabaseConfig::getConnection('SITE_GLOBAL');
$stmt = $conn->query("SELECT * FROM DoiBong_View");
```

**Cách 2**: UNION từ Site A + Site B (performance tốt hơn cho query lớn):
```php
$connA = DatabaseConfig::getConnection('SITE_A');
$connB = DatabaseConfig::getConnection('SITE_B');
// UNION ALL results
```

### 8. T-SQL Syntax Changes

| MySQL | SQL Server T-SQL |
|-------|------------------|
| `LIMIT 10` | `TOP 10` |
| `CONCAT(a, b)` | `a + b` |
| `:param` | `?` (positional) |
| `IFNULL(x, y)` | `ISNULL(x, y)` |
| `AUTO_INCREMENT` | `IDENTITY(1,1)` |

### 9. Dockerfile Changes

Thêm SQL Server drivers:
```dockerfile
RUN apt-get install msodbcsql18 mssql-tools18 unixodbc-dev
RUN pecl install sqlsrv pdo_sqlsrv
```

### 10. Advantages của Trigger-Based Fragmentation

✅ **PHP code đơn giản hơn**: Không cần logic phân tích Vùng trong PHP  
✅ **Centralized logic**: Tất cả fragmentation logic ở database layer  
✅ **Atomic operations**: Trigger đảm bảo data consistency  
✅ **Transparent**: PHP App không cần biết data ở site nào  
✅ **Easy maintenance**: Thay đổi fragmentation rule chỉ cần sửa trigger

### 11. Testing Checklist

- [ ] Containers start successfully
- [ ] Linked Servers connect (Site Global → Site A/B)
- [ ] INSERT đội bóng Miền Bắc → data xuất hiện ở Site A
- [ ] INSERT đội bóng Miền Nam → data xuất hiện ở Site B
- [ ] UPDATE đội bóng → data update ở đúng site
- [ ] DELETE đội bóng → data xóa ở cả Site Global và Site A/B
- [ ] SELECT DoiBong_View → show data từ cả 2 sites
- [ ] CauThu operations work correctly
- [ ] TranDau/ThamGia operations (direct to Site Global, no triggers)

### 12. Known Issues & Limitations

⚠️ **SQL Server init timing**: Site Global cần đợi Site A/B khởi động xong (WAITFOR DELAY '00:00:05')  
⚠️ **INSTEAD OF triggers**: Không thể có trigger trên view, phải dùng table  
⚠️ **Dynamic SQL**: Linked Server queries phải dùng EXEC hoặc OPENQUERY  
⚠️ **Unicode**: Phải dùng N'...' prefix cho NVARCHAR

### 13. Rollback Plan

Nếu cần quay lại MySQL:
```bash
docker-compose down -v
git checkout app/Dockerfile app/config/database.php app/models/GlobalView.php
git checkout docker-compose.yml database/
docker-compose up -d
```

Hoặc restore từ backup files:
- `init_mysql_backup.sql`
- `database_mysql_backup.php`
- `GlobalView_mysql_backup.php`
