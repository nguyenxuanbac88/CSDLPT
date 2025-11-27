# Script xem MongoDB logs nhanh
# Chạy: .\view_mongo_logs.ps1

Write-Host "=== MONGODB OPERATION LOGS ===" -ForegroundColor Cyan

# Xem 20 log mới nhất
Write-Host "`nĐang lấy 20 log mới nhất..." -ForegroundColor Yellow
docker exec mongodb_logging mongosh -u admin -p admin123 --quiet --eval "use distributed_db_logs; db.operation_logs.find().sort({timestamp: -1}).limit(20).forEach(log => { print(JSON.stringify(log, null, 2)); print('---'); });"

# Thống kê
Write-Host "`n=== THỐNG KÊ ===" -ForegroundColor Green
docker exec mongodb_logging mongosh -u admin -p admin123 --quiet --eval "use distributed_db_logs; print('Tổng log: ' + db.operation_logs.countDocuments()); db.operation_logs.aggregate([{`$group: {_id: '`$operation', count: {`$sum: 1}}}]).forEach(r => print(r._id + ': ' + r.count));"

Write-Host "`n=== DONE ===" -ForegroundColor Cyan
