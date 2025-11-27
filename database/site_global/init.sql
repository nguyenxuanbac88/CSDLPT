-- =============================================
-- SQL Server 2022 - Site Global
-- Chứa TranDau, ThamGia
-- Cấu hình Linked Servers và Triggers để phân mảnh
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

-- Bảng view cục bộ để nhận INSERT/UPDATE/DELETE từ PHP
-- Bảng DoiBong_View tại Site Global
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'DoiBong_View')
BEGIN
    CREATE TABLE DoiBong_View (
        MaDB VARCHAR(10) PRIMARY KEY,
        TenDB NVARCHAR(100) NOT NULL,
        CLB NVARCHAR(100) NOT NULL,
        Vung NVARCHAR(20) NOT NULL CHECK (Vung IN (N'Miền Bắc', N'Miền Nam'))
    );
END
GO

-- Bảng CauThu_View tại Site Global
IF NOT EXISTS (SELECT * FROM sys.tables WHERE name = 'CauThu_View')
BEGIN
    CREATE TABLE CauThu_View (
        MaCT VARCHAR(10) PRIMARY KEY,
        HoTen NVARCHAR(100) NOT NULL,
        MaDB VARCHAR(10) NOT NULL,
        CONSTRAINT FK_CauThu_DoiBong_View FOREIGN KEY (MaDB) 
            REFERENCES DoiBong_View(MaDB) ON DELETE CASCADE
    );
END
GO

-- =============================================
-- CẤU HÌNH LINKED SERVERS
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
-- TRIGGERS PHÂN MẢNH DỮ LIỆU (Không dùng distributed transaction)
-- =============================================

-- Trigger INSERT DoiBong - Phân phối đến Site A hoặc Site B
IF EXISTS (SELECT * FROM sys.triggers WHERE name = 'trg_DoiBong_Insert')
    DROP TRIGGER trg_DoiBong_Insert;
GO

CREATE TRIGGER trg_DoiBong_Insert
ON DoiBong_View
INSTEAD OF INSERT
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT OFF;
    
    DECLARE @MaDB VARCHAR(10), @TenDB NVARCHAR(100), @CLB NVARCHAR(100), @Vung NVARCHAR(20);
    DECLARE @SQL NVARCHAR(MAX);
    
    DECLARE cur CURSOR FOR SELECT MaDB, TenDB, CLB, Vung FROM inserted;
    OPEN cur;
    
    FETCH NEXT FROM cur INTO @MaDB, @TenDB, @CLB, @Vung;
    
    WHILE @@FETCH_STATUS = 0
    BEGIN
        -- Insert vào bảng local trước
        INSERT INTO DoiBong_View (MaDB, TenDB, CLB, Vung)
        VALUES (@MaDB, @TenDB, @CLB, @Vung);
        
        -- Phân phối đến Site A (Miền Bắc) hoặc Site B (Miền Nam) bằng sp_executesql
        IF @Vung = N'Miền Bắc'
        BEGIN
            SET @SQL = N'INSERT INTO SITE_A.SiteA_DB.dbo.DoiBong (MaDB, TenDB, CLB, Vung) VALUES (@p1, @p2, @p3, @p4)';
            EXEC sp_executesql @SQL, N'@p1 VARCHAR(10), @p2 NVARCHAR(100), @p3 NVARCHAR(100), @p4 NVARCHAR(20)', 
                @MaDB, @TenDB, @CLB, @Vung;
        END
        ELSE IF @Vung = N'Miền Nam'
        BEGIN
            SET @SQL = N'INSERT INTO SITE_B.SiteB_DB.dbo.DoiBong (MaDB, TenDB, CLB, Vung) VALUES (@p1, @p2, @p3, @p4)';
            EXEC sp_executesql @SQL, N'@p1 VARCHAR(10), @p2 NVARCHAR(100), @p3 NVARCHAR(100), @p4 NVARCHAR(20)', 
                @MaDB, @TenDB, @CLB, @Vung;
        END
        
        FETCH NEXT FROM cur INTO @MaDB, @TenDB, @CLB, @Vung;
    END
    
    CLOSE cur;
    DEALLOCATE cur;
END
GO

-- Trigger UPDATE DoiBong
IF EXISTS (SELECT * FROM sys.triggers WHERE name = 'trg_DoiBong_Update')
    DROP TRIGGER trg_DoiBong_Update;
GO

CREATE TRIGGER trg_DoiBong_Update
ON DoiBong_View
INSTEAD OF UPDATE
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT OFF;
    
    DECLARE @MaDB VARCHAR(10), @TenDB NVARCHAR(100), @CLB NVARCHAR(100), @Vung NVARCHAR(20);
    DECLARE @SQL NVARCHAR(MAX);
    
    DECLARE cur CURSOR FOR SELECT MaDB, TenDB, CLB, Vung FROM inserted;
    OPEN cur;
    
    FETCH NEXT FROM cur INTO @MaDB, @TenDB, @CLB, @Vung;
    
    WHILE @@FETCH_STATUS = 0
    BEGIN
        -- Update tại Site Global
        UPDATE DoiBong_View 
        SET TenDB = @TenDB, CLB = @CLB, Vung = @Vung
        WHERE MaDB = @MaDB;
        
        -- Update tại Site tương ứng
        IF @Vung = N'Miền Bắc'
        BEGIN
            SET @SQL = N'UPDATE SITE_A.SiteA_DB.dbo.DoiBong SET TenDB = @p1, CLB = @p2 WHERE MaDB = @p3';
            EXEC sp_executesql @SQL, N'@p1 NVARCHAR(100), @p2 NVARCHAR(100), @p3 VARCHAR(10)', @TenDB, @CLB, @MaDB;
        END
        ELSE IF @Vung = N'Miền Nam'
        BEGIN
            SET @SQL = N'UPDATE SITE_B.SiteB_DB.dbo.DoiBong SET TenDB = @p1, CLB = @p2 WHERE MaDB = @p3';
            EXEC sp_executesql @SQL, N'@p1 NVARCHAR(100), @p2 NVARCHAR(100), @p3 VARCHAR(10)', @TenDB, @CLB, @MaDB;
        END
        
        FETCH NEXT FROM cur INTO @MaDB, @TenDB, @CLB, @Vung;
    END
    
    CLOSE cur;
    DEALLOCATE cur;
END
GO

-- Trigger DELETE DoiBong (không dùng vì có CASCADE FK)
-- PHP sẽ xử lý DELETE trực tiếp
GO

-- Trigger INSERT CauThu - Phân phối dựa trên MaDB
IF EXISTS (SELECT * FROM sys.triggers WHERE name = 'trg_CauThu_Insert')
    DROP TRIGGER trg_CauThu_Insert;
GO

CREATE TRIGGER trg_CauThu_Insert
ON CauThu_View
INSTEAD OF INSERT
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT OFF;
    
    DECLARE @MaCT VARCHAR(10), @HoTen NVARCHAR(100), @MaDB VARCHAR(10), @Vung NVARCHAR(20);
    DECLARE @SQL NVARCHAR(MAX);
    
    DECLARE cur CURSOR FOR SELECT MaCT, HoTen, MaDB FROM inserted;
    OPEN cur;
    
    FETCH NEXT FROM cur INTO @MaCT, @HoTen, @MaDB;
    
    WHILE @@FETCH_STATUS = 0
    BEGIN
        -- Lấy Vùng của đội bóng
        SELECT @Vung = Vung FROM DoiBong_View WHERE MaDB = @MaDB;
        
        -- Insert vào Site Global
        INSERT INTO CauThu_View (MaCT, HoTen, MaDB)
        VALUES (@MaCT, @HoTen, @MaDB);
        
        -- Phân phối đến Site tương ứng
        IF @Vung = N'Miền Bắc'
        BEGIN
            SET @SQL = N'INSERT INTO SITE_A.SiteA_DB.dbo.CauThu (MaCT, HoTen, MaDB) VALUES (@p1, @p2, @p3)';
            EXEC sp_executesql @SQL, N'@p1 VARCHAR(10), @p2 NVARCHAR(100), @p3 VARCHAR(10)', @MaCT, @HoTen, @MaDB;
        END
        ELSE IF @Vung = N'Miền Nam'
        BEGIN
            SET @SQL = N'INSERT INTO SITE_B.SiteB_DB.dbo.CauThu (MaCT, HoTen, MaDB) VALUES (@p1, @p2, @p3)';
            EXEC sp_executesql @SQL, N'@p1 VARCHAR(10), @p2 NVARCHAR(100), @p3 VARCHAR(10)', @MaCT, @HoTen, @MaDB;
        END
        
        FETCH NEXT FROM cur INTO @MaCT, @HoTen, @MaDB;
    END
    
    CLOSE cur;
    DEALLOCATE cur;
END
GO

-- Trigger UPDATE CauThu
IF EXISTS (SELECT * FROM sys.triggers WHERE name = 'trg_CauThu_Update')
    DROP TRIGGER trg_CauThu_Update;
GO

CREATE TRIGGER trg_CauThu_Update
ON CauThu_View
INSTEAD OF UPDATE
AS
BEGIN
    SET NOCOUNT ON;
    SET XACT_ABORT OFF;
    
    DECLARE @MaCT VARCHAR(10), @HoTen NVARCHAR(100), @MaDB VARCHAR(10), @Vung NVARCHAR(20);
    DECLARE @SQL NVARCHAR(MAX);
    
    DECLARE cur CURSOR FOR SELECT MaCT, HoTen, MaDB FROM inserted;
    OPEN cur;
    
    FETCH NEXT FROM cur INTO @MaCT, @HoTen, @MaDB;
    
    WHILE @@FETCH_STATUS = 0
    BEGIN
        SELECT @Vung = Vung FROM DoiBong_View WHERE MaDB = @MaDB;
        
        -- Update tại Site Global
        UPDATE CauThu_View 
        SET HoTen = @HoTen, MaDB = @MaDB
        WHERE MaCT = @MaCT;
        
        -- Update tại Site tương ứng
        IF @Vung = N'Miền Bắc'
        BEGIN
            SET @SQL = N'UPDATE SITE_A.SiteA_DB.dbo.CauThu SET HoTen = @p1, MaDB = @p2 WHERE MaCT = @p3';
            EXEC sp_executesql @SQL, N'@p1 NVARCHAR(100), @p2 VARCHAR(10), @p3 VARCHAR(10)', @HoTen, @MaDB, @MaCT;
        END
        ELSE IF @Vung = N'Miền Nam'
        BEGIN
            SET @SQL = N'UPDATE SITE_B.SiteB_DB.dbo.CauThu SET HoTen = @p1, MaDB = @p2 WHERE MaCT = @p3';
            EXEC sp_executesql @SQL, N'@p1 NVARCHAR(100), @p2 VARCHAR(10), @p3 VARCHAR(10)', @HoTen, @MaDB, @MaCT;
        END
        
        FETCH NEXT FROM cur INTO @MaCT, @HoTen, @MaDB;
    END
    
    CLOSE cur;
    DEALLOCATE cur;
END
GO

-- Trigger DELETE CauThu (không dùng vì có CASCADE FK)
-- PHP sẽ xử lý DELETE trực tiếp
GO

-- =============================================
-- LOAD DỮ LIỆU BAN ĐẦU TỪ SITE A VÀ SITE B
-- =============================================

WAITFOR DELAY '00:00:10';
GO

-- Đồng bộ DoiBong từ Site A
INSERT INTO DoiBong_View (MaDB, TenDB, CLB, Vung)
EXEC ('SELECT MaDB, TenDB, CLB, Vung FROM SITE_A.SiteA_DB.dbo.DoiBong');
GO

-- Đồng bộ DoiBong từ Site B
INSERT INTO DoiBong_View (MaDB, TenDB, CLB, Vung)
EXEC ('SELECT MaDB, TenDB, CLB, Vung FROM SITE_B.SiteB_DB.dbo.DoiBong');
GO

-- Đồng bộ CauThu từ Site A
INSERT INTO CauThu_View (MaCT, HoTen, MaDB)
EXEC ('SELECT MaCT, HoTen, MaDB FROM SITE_A.SiteA_DB.dbo.CauThu');
GO

-- Đồng bộ CauThu từ Site B
INSERT INTO CauThu_View (MaCT, HoTen, MaDB)
EXEC ('SELECT MaCT, HoTen, MaDB FROM SITE_B.SiteB_DB.dbo.CauThu');
GO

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

PRINT 'Site Global initialized with Linked Servers and Triggers successfully!';
GO
