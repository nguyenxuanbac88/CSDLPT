-- =============================================
-- SQL Server 2022 - Site Global
-- Chứa TranDau, ThamGia
-- Cấu hình Linked Servers để truy vấn trong suốt
-- =============================================

USE master;
GO

-- Tạo database Site Global
IF NOT EXISTS (SELECT name FROM sys.databases WHERE name = 'SiteGlobal_DB')
BEGIN
    CREATE DATABASE SiteGlobal_DB;
END
GO

-- Set database collation
ALTER DATABASE SiteGlobal_DB COLLATE Vietnamese_CI_AS;
GO

USE SiteGlobal_DB;
GO

-- =============================================
-- Tạo các bảng tại Site Global
-- =============================================

-- Bảng TranDau
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'TranDau')
BEGIN
    CREATE TABLE TranDau (
        MaTD VARCHAR(10) PRIMARY KEY,
        MaDB1 VARCHAR(10) NOT NULL,
        MaDB2 VARCHAR(10) NOT NULL,
        TrongTai NVARCHAR(100) NOT NULL,
        SanDau NVARCHAR(100) NOT NULL
    );
END
GO

-- Bảng ThamGia
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'ThamGia')
BEGIN
    CREATE TABLE ThamGia (
        MaTD VARCHAR(10) NOT NULL,
        MaCT VARCHAR(10) NOT NULL,
        SoTrai INT DEFAULT 0,
        PRIMARY KEY (MaTD, MaCT),
        CONSTRAINT FK_ThamGia_TranDau FOREIGN KEY (MaTD) 
            REFERENCES TranDau(MaTD) ON DELETE CASCADE
    );
END
GO

-- =============================================
-- CẤU HÌNH LINKED SERVERS (TẠO TRƯỚC KHI TẠO VIEWS)
-- =============================================

-- Enable Ad Hoc Distributed Queries
EXEC sp_configure 'show advanced options', 1;
RECONFIGURE;
EXEC sp_configure 'Ad Hoc Distributed Queries', 1;
RECONFIGURE;
GO

-- Chờ 5 giây để Site A và Site B khởi động
WAITFOR DELAY '00:00:05';
GO

-- Linked Server đến Site A
IF NOT EXISTS (SELECT * FROM sys.servers WHERE name = 'SITE_A')
BEGIN
    EXEC sp_addlinkedserver   
        @server='SITE_A',
        @srvproduct='',
        @provider='SQLNCLI',
        @datasrc='sqlserver_site_a',
        @catalog='SiteA_DB';
    
    EXEC sp_addlinkedsrvlogin 
        @rmtsrvname='SITE_A',
        @useself='FALSE',
        @rmtuser='sa',
        @rmtpassword='StrongPass123!';
END
GO

-- Linked Server đến Site B
IF NOT EXISTS (SELECT * FROM sys.servers WHERE name = 'SITE_B')
BEGIN
    EXEC sp_addlinkedserver   
        @server='SITE_B',
        @srvproduct='',
        @provider='SQLNCLI',
        @datasrc='sqlserver_site_b',
        @catalog='SiteB_DB';
    
    EXEC sp_addlinkedsrvlogin 
        @rmtsrvname='SITE_B',
        @useself='FALSE',
        @rmtuser='sa',
        @rmtpassword='StrongPass123!';
END
GO

-- =============================================
-- TẠO VIEWS (UNION ALL từ Site A và Site B)
-- Đảm bảo tính TRONG SUỐT - Tất cả query qua Site Global
-- =============================================

WAITFOR DELAY '00:00:05';
GO

-- VIEW DoiBong_View: UNION ALL dữ liệu từ Site A và Site B (READ-ONLY)
IF EXISTS (SELECT * FROM sys.views WHERE name = 'DoiBong_View')
    DROP VIEW DoiBong_View;
GO

CREATE VIEW DoiBong_View AS
SELECT MaDB, TenDB, CLB, Vung FROM SITE_A.SiteA_DB.dbo.DoiBong
UNION ALL
SELECT MaDB, TenDB, CLB, Vung FROM SITE_B.SiteB_DB.dbo.DoiBong;
GO

-- VIEW CauThu_View: UNION ALL dữ liệu từ Site A và Site B (READ-ONLY)
IF EXISTS (SELECT * FROM sys.views WHERE name = 'CauThu_View')
    DROP VIEW CauThu_View;
GO

CREATE VIEW CauThu_View AS
SELECT MaCT, HoTen, MaDB FROM SITE_A.SiteA_DB.dbo.CauThu
UNION ALL
SELECT MaCT, HoTen, MaDB FROM SITE_B.SiteB_DB.dbo.CauThu;
GO

-- =============================================
-- 100% API-LEVEL ROUTING
-- PHP GlobalView xử lý tất cả INSERT/UPDATE/DELETE
-- VIEWs chỉ để READ (đảm bảo tính trong suốt)
-- =============================================

-- =============================================
-- DỮ LIỆU TRANDAU VÀ THAMGIA
-- =============================================

-- Trận 1: Hà Nội FC vs Hoàng Anh Gia Lai
INSERT INTO TranDau VALUES (N'TD001', N'HNFC', N'HAGL', N'Nguyễn Trọng Thư', N'Sân Hàng Đẫy');
INSERT INTO ThamGia VALUES (N'TD001', N'CT001', 2);
INSERT INTO ThamGia VALUES (N'TD001', N'CT002', 0);
INSERT INTO ThamGia VALUES (N'TD001', N'CT003', 1);
INSERT INTO ThamGia VALUES (N'TD001', N'CT014', 1);
INSERT INTO ThamGia VALUES (N'TD001', N'CT015', 0);
GO

-- Trận 2: Hải Phòng FC vs Bình Dương FC
INSERT INTO TranDau VALUES (N'TD002', N'HPFC', N'BDFC', N'Trương Quốc Dũng', N'Sân Lạch Tray');
INSERT INTO ThamGia VALUES (N'TD002', N'CT004', 1);
INSERT INTO ThamGia VALUES (N'TD002', N'CT005', 0);
INSERT INTO ThamGia VALUES (N'TD002', N'CT016', 2);
INSERT INTO ThamGia VALUES (N'TD002', N'CT017', 1);
GO

-- Trận 3: Công An Hà Nội vs Sài Gòn FC
INSERT INTO TranDau VALUES (N'TD003', N'CAHN', N'SGFC', N'Võ Minh Trí', N'Sân Hàng Đẫy');
INSERT INTO ThamGia VALUES (N'TD003', N'CT007', 2);
INSERT INTO ThamGia VALUES (N'TD003', N'CT008', 1);
INSERT INTO ThamGia VALUES (N'TD003', N'CT019', 0);
INSERT INTO ThamGia VALUES (N'TD003', N'CT020', 1);
GO

-- Trận 4: Nam Định FC vs Cần Thơ FC
INSERT INTO TranDau VALUES (N'TD004', N'NDFC', N'CTFC', N'Nguyễn Trọng Thư', N'Sân Thiên Trường');
INSERT INTO ThamGia VALUES (N'TD004', N'CT010', 1);
INSERT INTO ThamGia VALUES (N'TD004', N'CT011', 0);
INSERT INTO ThamGia VALUES (N'TD004', N'CT022', 2);
INSERT INTO ThamGia VALUES (N'TD004', N'CT023', 0);
GO

-- Trận 5: Hà Nội FC vs Sài Gòn FC
INSERT INTO TranDau VALUES (N'TD005', N'HNFC', N'SGFC', N'Hoàng Anh Tuấn', N'Sân Mỹ Đình');
INSERT INTO ThamGia VALUES (N'TD005', N'CT001', 3);
INSERT INTO ThamGia VALUES (N'TD005', N'CT003', 0);
INSERT INTO ThamGia VALUES (N'TD005', N'CT019', 1);
INSERT INTO ThamGia VALUES (N'TD005', N'CT021', 0);
GO

PRINT 'Site Global initialized with Linked Servers (100% API-level routing) successfully!';
GO
