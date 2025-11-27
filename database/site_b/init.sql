-- =============================================
-- SQL Server 2022 - Site B (Miền Nam)
-- Chứa dữ liệu đội bóng và cầu thủ Miền Nam
-- =============================================

USE master;
GO

-- Tạo database nếu chưa có
IF NOT EXISTS (SELECT name FROM sys.databases WHERE name = 'SiteB_DB')
BEGIN
    CREATE DATABASE SiteB_DB;
END
GO

-- Set database collation
ALTER DATABASE SiteB_DB COLLATE Vietnamese_CI_AS;
GO

USE SiteB_DB;
GO

-- Tạo bảng DoiBong
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'DoiBong')
BEGIN
    CREATE TABLE DoiBong (
        MaDB VARCHAR(10) PRIMARY KEY,
        TenDB NVARCHAR(100) NOT NULL,
        CLB NVARCHAR(100) NOT NULL,
        Vung NVARCHAR(20) NOT NULL DEFAULT N'Miền Nam',
        CONSTRAINT CHK_Vung_SiteB CHECK (Vung = N'Miền Nam')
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

-- Insert sample data - Miền Nam teams
INSERT INTO DoiBong (MaDB, TenDB, CLB, Vung) VALUES
(N'HAGL', N'Hoàng Anh Gia Lai', N'V.League 1', N'Miền Nam'),
(N'BDFC', N'Bình Dương FC', N'V.League 1', N'Miền Nam'),
(N'SGFC', N'Sài Gòn FC', N'V.League 1', N'Miền Nam'),
(N'CTFC', N'Cần Thơ FC', N'V.League 1', N'Miền Nam');
GO

-- Insert sample players - 3 per team
INSERT INTO CauThu (MaCT, HoTen, MaDB) VALUES
-- Hoàng Anh Gia Lai
(N'CT013', N'Nguyễn Tuấn Anh', N'HAGL'),
(N'CT014', N'Nguyễn Công Phượng', N'HAGL'),
(N'CT015', N'Xuân Trường', N'HAGL'),
-- Bình Dương FC
(N'CT016', N'Tiến Linh', N'BDFC'),
(N'CT017', N'Văn Đức', N'BDFC'),
(N'CT018', N'Minh Vương', N'BDFC'),
-- Sài Gòn FC
(N'CT019', N'Phi Sơn', N'SGFC'),
(N'CT020', N'Công Vinh', N'SGFC'),
(N'CT021', N'Văn Lâm', N'SGFC'),
-- Cần Thơ FC
(N'CT022', N'Minh Phương', N'CTFC'),
(N'CT023', N'Tấn Tài', N'CTFC'),
(N'CT024', N'Văn Thắng', N'CTFC');
GO

PRINT 'Site B (Miền Nam) initialized successfully!';
GO
