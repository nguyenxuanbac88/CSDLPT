-- =============================================
-- SQL Server 2022 - Site A (Miền Bắc)
-- Chứa dữ liệu đội bóng và cầu thủ Miền Bắc
-- =============================================

USE master;
GO

-- Tạo database nếu chưa có
IF NOT EXISTS (SELECT name FROM sys.databases WHERE name = 'SiteA_DB')
BEGIN
    CREATE DATABASE SiteA_DB;
END
GO

-- Set database collation
ALTER DATABASE SiteA_DB COLLATE Vietnamese_CI_AS;
GO

USE SiteA_DB;
GO

-- Tạo bảng DoiBong
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'DoiBong')
BEGIN
    CREATE TABLE DoiBong (
        MaDB VARCHAR(10) PRIMARY KEY,
        TenDB NVARCHAR(100) NOT NULL,
        CLB NVARCHAR(100) NOT NULL,
        Vung NVARCHAR(20) NOT NULL DEFAULT N'Miền Bắc',
        CONSTRAINT CHK_Vung_SiteA CHECK (Vung = N'Miền Bắc')
    );
END
GO

-- Tạo bảng CauThu
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'CauThu')
BEGIN
    CREATE TABLE CauThu (
        MaCT VARCHAR(10) PRIMARY KEY,
        HoTen NVARCHAR(100) NOT NULL,
        MaDB VARCHAR(10) NOT NULL,
        CONSTRAINT FK_CauThu_DoiBong FOREIGN KEY (MaDB) REFERENCES DoiBong(MaDB) 
            ON DELETE CASCADE ON UPDATE CASCADE
    );
END
GO

-- Insert sample data - Miền Bắc teams
INSERT INTO DoiBong (MaDB, TenDB, CLB, Vung) VALUES
(N'HNFC', N'Hà Nội FC', N'V.League 1', N'Miền Bắc'),
(N'HPFC', N'Hải Phòng FC', N'V.League 1', N'Miền Bắc'),
(N'CAHN', N'Công An Hà Nội', N'V.League 1', N'Miền Bắc'),
(N'NDFC', N'Nam Định FC', N'V.League 1', N'Miền Bắc');
GO

-- Insert sample players - 3 per team
INSERT INTO CauThu (MaCT, HoTen, MaDB) VALUES
-- Hà Nội FC
(N'CT001', N'Nguyễn Quang Hải', N'HNFC'),
(N'CT002', N'Đoàn Văn Hậu', N'HNFC'),
(N'CT003', N'Nguyễn Thành Chung', N'HNFC'),
-- Hải Phòng FC
(N'CT004', N'Lương Xuân Trường', N'HPFC'),
(N'CT005', N'Nguyễn Văn Toàn', N'HPFC'),
(N'CT006', N'Đặng Văn Lâm', N'HPFC'),
-- Công An Hà Nội
(N'CT007', N'Phan Văn Đức', N'CAHN'),
(N'CT008', N'Bùi Tiến Dũng', N'CAHN'),
(N'CT009', N'Đỗ Hùng Dũng', N'CAHN'),
-- Nam Định FC
(N'CT010', N'Nguyễn Văn Quyết', N'NDFC'),
(N'CT011', N'Trần Đình Trọng', N'NDFC'),
(N'CT012', N'Phạm Đức Huy', N'NDFC');
GO

PRINT 'Site A (Miền Bắc) initialized successfully!';
GO
