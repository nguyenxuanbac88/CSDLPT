# Script khởi tạo SQL Server databases
# Chạy sau khi containers đã start

Write-Host "=== SQL Server Initialization Script ===" -ForegroundColor Cyan

# Đợi SQL Server containers start
Write-Host "`nĐợi SQL Server containers khởi động..." -ForegroundColor Yellow
Start-Sleep -Seconds 20

# Copy SQL files vào containers để tránh mất encoding qua pipe
Write-Host "`nCopy SQL files vào containers..." -ForegroundColor Cyan
docker cp ".\database\site_a\init.sql" sqlserver_site_a:/tmp/init.sql
docker cp ".\database\site_b\init.sql" sqlserver_site_b:/tmp/init.sql
docker cp ".\database\site_global\init.sql" sqlserver_site_global:/tmp/init.sql

# Initialize Site A
Write-Host "`n[1/3] Khởi tạo Site A (Miền Bắc)..." -ForegroundColor Green
docker exec sqlserver_site_a /opt/mssql-tools18/bin/sqlcmd -S localhost -U sa -P 'StrongPass123!' -C -i /tmp/init.sql

if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Site A initialized successfully" -ForegroundColor Green
} else {
    Write-Host "✗ Site A initialization failed" -ForegroundColor Red
}

# Initialize Site B
Write-Host "`n[2/3] Khởi tạo Site B (Miền Nam)..." -ForegroundColor Green
docker exec sqlserver_site_b /opt/mssql-tools18/bin/sqlcmd -S localhost -U sa -P 'StrongPass123!' -C -i /tmp/init.sql

if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Site B initialized successfully" -ForegroundColor Green
} else {
    Write-Host "✗ Site B initialization failed" -ForegroundColor Red
}

# Initialize Site Global
Write-Host "`n[3/3] Khởi tạo Site Global (với Linked Servers và Triggers)..." -ForegroundColor Green
Write-Host "Chú ý: Site Global cần thời gian để kết nối Site A/B và đồng bộ dữ liệu..." -ForegroundColor Yellow
docker exec sqlserver_site_global /opt/mssql-tools18/bin/sqlcmd -S localhost -U sa -P 'StrongPass123!' -C -i /tmp/init.sql

if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Site Global initialized successfully" -ForegroundColor Green
} else {
    Write-Host "✗ Site Global initialization failed" -ForegroundColor Red
}

Write-Host "`n=== Kiểm tra dữ liệu ===" -ForegroundColor Cyan

# Check Site A data
Write-Host "`nSite A - DoiBong:" -ForegroundColor Yellow
docker exec sqlserver_site_a /opt/mssql-tools18/bin/sqlcmd -S localhost -U sa -P 'StrongPass123!' -C -Q "SET NOCOUNT ON; USE SiteA_DB; SELECT MaDB, TenDB, Vung FROM DoiBong" -W -s"," -h-1

# Check Site B data  
Write-Host "`nSite B - DoiBong:" -ForegroundColor Yellow
docker exec sqlserver_site_b /opt/mssql-tools18/bin/sqlcmd -S localhost -U sa -P 'StrongPass123!' -C -Q "SET NOCOUNT ON; USE SiteB_DB; SELECT MaDB, TenDB, Vung FROM DoiBong" -W -s"," -h-1

# Check Site Global view
Write-Host "`nSite Global - DoiBong_View (Union từ Site A + B):" -ForegroundColor Yellow
docker exec sqlserver_site_global /opt/mssql-tools18/bin/sqlcmd -S localhost -U sa -P 'StrongPass123!' -C -Q "SET NOCOUNT ON; USE SiteGlobal_DB; SELECT MaDB, TenDB, Vung FROM DoiBong_View" -W -s"," -h-1

Write-Host "`n=== Hoàn tất! ===" -ForegroundColor Green
Write-Host "Web app: http://localhost:8080" -ForegroundColor Cyan
