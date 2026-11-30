USE cuahang_snack;
SET NAMES utf8mb4;

SET @schema_name = DATABASE();

SET @ddl = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = @schema_name AND TABLE_NAME = 'NguoiDung' AND COLUMN_NAME = 'HoTen') = 0,
    'ALTER TABLE NguoiDung ADD COLUMN HoTen VARCHAR(100) NULL AFTER MaND',
    'SELECT 1'
);
PREPARE migration_stmt FROM @ddl;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @ddl = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = @schema_name AND TABLE_NAME = 'sanpham' AND COLUMN_NAME = 'TrangThai') = 0,
    'ALTER TABLE sanpham ADD COLUMN TrangThai TINYINT(1) NOT NULL DEFAULT 1 AFTER soluong',
    'SELECT 1'
);
PREPARE migration_stmt FROM @ddl;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @ddl = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = @schema_name AND TABLE_NAME = 'DonHang' AND COLUMN_NAME = 'HoTen') = 0,
    'ALTER TABLE DonHang ADD COLUMN HoTen VARCHAR(100) NULL AFTER Email',
    'SELECT 1'
);
PREPARE migration_stmt FROM @ddl;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @ddl = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = @schema_name AND TABLE_NAME = 'DonHang' AND COLUMN_NAME = 'SoDienThoai') = 0,
    'ALTER TABLE DonHang ADD COLUMN SoDienThoai VARCHAR(20) NULL AFTER HoTen',
    'SELECT 1'
);
PREPARE migration_stmt FROM @ddl;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @ddl = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = @schema_name AND TABLE_NAME = 'DonHang' AND COLUMN_NAME = 'DiaChiGiaoHang') = 0,
    'ALTER TABLE DonHang ADD COLUMN DiaChiGiaoHang VARCHAR(255) NULL AFTER SoDienThoai',
    'SELECT 1'
);
PREPARE migration_stmt FROM @ddl;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @ddl = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = @schema_name AND TABLE_NAME = 'DonHang' AND COLUMN_NAME = 'TonKhoDaTru') = 0,
    'ALTER TABLE DonHang ADD COLUMN TonKhoDaTru TINYINT(1) NOT NULL DEFAULT 0 AFTER DiaChiGiaoHang',
    'SELECT 1'
);
PREPARE migration_stmt FROM @ddl;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

UPDATE NguoiDung
SET HoTen = SUBSTRING_INDEX(Email, '@', 1)
WHERE HoTen IS NULL OR HoTen = '';

UPDATE PhanQuyen SET TenQuyen = 'Quản trị viên' WHERE MaQuyen = 1;
UPDATE PhanQuyen SET TenQuyen = 'Khách hàng' WHERE MaQuyen = 2;
INSERT INTO PhanQuyen (MaQuyen, TenQuyen) VALUES (3, 'Nhân viên')
ON DUPLICATE KEY UPDATE TenQuyen = VALUES(TenQuyen);

CREATE TABLE IF NOT EXISTS MenuWebsite (
    ID_Menu INT NOT NULL AUTO_INCREMENT,
    TieuDe VARCHAR(100) NOT NULL,
    DuongDan VARCHAR(255) NOT NULL,
    ThuTu INT NOT NULL DEFAULT 0,
    HienThi TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (ID_Menu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO MenuWebsite (TieuDe, DuongDan, ThuTu, HienThi)
SELECT 'Trang chủ', 'index.php', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM MenuWebsite WHERE DuongDan = 'index.php');
INSERT INTO MenuWebsite (TieuDe, DuongDan, ThuTu, HienThi)
SELECT 'Liên hệ', 'lienhe.php', 2, 1
WHERE NOT EXISTS (SELECT 1 FROM MenuWebsite WHERE DuongDan = 'lienhe.php');
INSERT INTO MenuWebsite (TieuDe, DuongDan, ThuTu, HienThi)
SELECT 'Sản phẩm được quan tâm', 'hotsp.php', 3, 1
WHERE NOT EXISTS (SELECT 1 FROM MenuWebsite WHERE DuongDan = 'hotsp.php');

CREATE TABLE IF NOT EXISTS LichSuDonHang (
    ID_LichSu INT NOT NULL AUTO_INCREMENT,
    ID_DonHang INT NOT NULL,
    TrangThai VARCHAR(50) NOT NULL,
    GhiChu VARCHAR(255) NULL,
    MaND INT NULL,
    NgayCapNhat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (ID_LichSu),
    CONSTRAINT FK_LichSuDonHang_DonHang
        FOREIGN KEY (ID_DonHang) REFERENCES DonHang (ID_DonHang)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO LichSuDonHang (ID_DonHang, TrangThai, GhiChu, MaND)
SELECT d.ID_DonHang, COALESCE(d.TrangThai, 'Chờ xử lý'), 'Đơn hàng đã có trước khi bật lịch sử', NULL
FROM DonHang d
WHERE NOT EXISTS (
    SELECT 1 FROM LichSuDonHang h WHERE h.ID_DonHang = d.ID_DonHang
);

CREATE TABLE IF NOT EXISTS luotxem_sanpham (
    ID_sanpham INT NOT NULL,
    LuotXem INT NOT NULL DEFAULT 0,
    PRIMARY KEY (ID_sanpham),
    CONSTRAINT FK_luotxem_sanpham_sanpham
        FOREIGN KEY (ID_sanpham) REFERENCES sanpham (ID_sanpham)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
