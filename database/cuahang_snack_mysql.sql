-- MySQL version of doan.sql for the PHP/MySQLi project.

-- SQL Server stored procedures were not converted; this file provides tables and seed data.

CREATE DATABASE IF NOT EXISTS `cuahang_snack` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE `cuahang_snack`;

SET NAMES utf8mb4;



CREATE TABLE `ChiTietDonHang` (
  `ID_CT` INT NOT NULL AUTO_INCREMENT,
  `ID_DonHang` INT NULL,
  `ID_SanPham` INT NULL,
  `TenSanPham` VARCHAR(200) NULL,
  `KichThuoc` VARCHAR(50) NULL,
  `Gia` DECIMAL(18, 0) NULL,
  `SoLuong` INT NULL,
  `ThanhTien` DECIMAL(38,0) GENERATED ALWAYS AS (`Gia`*`SoLuong`) STORED,
  CONSTRAINT `PK_ChiTietDonHang` PRIMARY KEY (`ID_CT`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `DiaChi` (
  `ID_DiaChi` INT NOT NULL AUTO_INCREMENT,
  `Email` VARCHAR(100) NULL,
  `HoTen` VARCHAR(100) NULL,
  `SoDienThoai` VARCHAR(20) NULL,
  `DiaChiCuThe` VARCHAR(255) NULL,
  CONSTRAINT `PK_DiaChi` PRIMARY KEY (`ID_DiaChi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `DiaChiNguoiDung` (
  `ID_diachi` INT NOT NULL AUTO_INCREMENT,
  `Email_ND` VARCHAR(100) NOT NULL,
  `HoTen` VARCHAR(100) NOT NULL,
  `DienThoai` VARCHAR(20) NOT NULL,
  `DiaChi` VARCHAR(255) NOT NULL,
  `NgayTao` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `PK_DiaChiNguoiDung` PRIMARY KEY (`ID_diachi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `DonHang` (
  `ID_DonHang` INT NOT NULL AUTO_INCREMENT,
  `Email` VARCHAR(100) NULL,
  `HoTen` VARCHAR(100) NULL,
  `SoDienThoai` VARCHAR(20) NULL,
  `DiaChiGiaoHang` VARCHAR(255) NULL,
  `TonKhoDaTru` TINYINT(1) NOT NULL DEFAULT 0,
  `NgayDat` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
  `TongTien` DECIMAL(18, 0) NULL,
  `TrangThai` VARCHAR(50) NULL DEFAULT 'Chờ xử lý',
  CONSTRAINT `PK_DonHang` PRIMARY KEY (`ID_DonHang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `LichSuDonHang` (
  `ID_LichSu` INT NOT NULL AUTO_INCREMENT,
  `ID_DonHang` INT NOT NULL,
  `TrangThai` VARCHAR(50) NOT NULL,
  `GhiChu` VARCHAR(255) NULL,
  `MaND` INT NULL,
  `NgayCapNhat` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `PK_LichSuDonHang` PRIMARY KEY (`ID_LichSu`),
  CONSTRAINT `FK_LichSuDonHang_DonHang` FOREIGN KEY (`ID_DonHang`) REFERENCES `DonHang` (`ID_DonHang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `giohang` (
  `ID_giohang` INT NOT NULL AUTO_INCREMENT,
  `Tensp_gh` LONGTEXT NULL,
  `motasp_gh` LONGTEXT NULL,
  `cannang_gh` LONGTEXT NULL,
  `soluong_gh` INT NULL,
  `ID_sanpham` INT NULL,
  `anhsp_gh` LONGTEXT NULL,
  `Email_ND` VARCHAR(100) NULL,
  CONSTRAINT `PK_giohang` PRIMARY KEY (`ID_giohang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `mathang` (
  `ID_mathang` INT NOT NULL AUTO_INCREMENT,
  `tenhang` VARCHAR(255) NULL,
  CONSTRAINT `PK_mathang` PRIMARY KEY (`ID_mathang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `NguoiDung` (
  `MaND` INT NOT NULL AUTO_INCREMENT,
  `HoTen` VARCHAR(100) NULL,
  `Email` VARCHAR(100) NULL,
  `MatKhau` VARCHAR(100) NULL,
  `MaQuyen` INT NULL,
  `TrangThai` TINYINT(1) NULL DEFAULT 1,
  CONSTRAINT `PK_NguoiDung` PRIMARY KEY (`MaND`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `PhanQuyen` (
  `MaQuyen` INT NOT NULL,
  `TenQuyen` VARCHAR(50) NULL,
  CONSTRAINT `PK_PhanQuyen` PRIMARY KEY (`MaQuyen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `ChucNang` (
  `MaChucNang` VARCHAR(64) NOT NULL,
  `TenChucNang` VARCHAR(100) NOT NULL,
  CONSTRAINT `PK_ChucNang` PRIMARY KEY (`MaChucNang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `PhanQuyen_ChucNang` (
  `MaQuyen` INT NOT NULL,
  `MaChucNang` VARCHAR(64) NOT NULL,
  CONSTRAINT `PK_PhanQuyen_ChucNang` PRIMARY KEY (`MaQuyen`, `MaChucNang`),
  CONSTRAINT `FK_PQC_PhanQuyen` FOREIGN KEY (`MaQuyen`) REFERENCES `PhanQuyen` (`MaQuyen`),
  CONSTRAINT `FK_PQC_ChucNang` FOREIGN KEY (`MaChucNang`) REFERENCES `ChucNang` (`MaChucNang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `sanpham` (
  `ID_sanpham` INT NOT NULL AUTO_INCREMENT,
  `tensp` LONGTEXT NULL,
  `anh` LONGTEXT NULL,
  `motasanpham` LONGTEXT NULL,
  `cannang` LONGTEXT NULL,
  `soluong` INT NULL,
  `TrangThai` TINYINT(1) NOT NULL DEFAULT 1,
  `ID_mathang` INT NULL,
  `Gia100g` DECIMAL(18, 0) NULL,
  `Gia50g` INT NULL,
  `Gia200g` INT NULL,
  `Gia500g` INT NULL,
  `gia_50` INT NULL,
  `gia_100` INT NULL,
  `gia_200` INT NULL,
  `gia_500` INT NULL,
  CONSTRAINT `PK_sanpham` PRIMARY KEY (`ID_sanpham`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `MenuWebsite` (
  `ID_Menu` INT NOT NULL AUTO_INCREMENT,
  `TieuDe` VARCHAR(100) NOT NULL,
  `DuongDan` VARCHAR(255) NOT NULL,
  `ThuTu` INT NOT NULL DEFAULT 0,
  `HienThi` TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT `PK_MenuWebsite` PRIMARY KEY (`ID_Menu`),
  CONSTRAINT `UQ_MenuWebsite_DuongDan` UNIQUE (`DuongDan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `MenuWebsite` (`TieuDe`, `DuongDan`, `ThuTu`, `HienThi`) VALUES
  ('Trang chủ', 'index.php', 1, 1),
  ('Liên hệ', 'lienhe.php', 2, 1),
  ('Sản phẩm được quan tâm', 'hotsp.php', 3, 1);

CREATE TABLE `luotxem_sanpham` (
  `ID_sanpham` INT NOT NULL,
  `LuotXem` INT NOT NULL DEFAULT 0,
  CONSTRAINT `PK_luotxem_sanpham` PRIMARY KEY (`ID_sanpham`),
  CONSTRAINT `FK_luotxem_sanpham_sanpham` FOREIGN KEY (`ID_sanpham`) REFERENCES `sanpham` (`ID_sanpham`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1, 2, 6, 'Bánh tráng nướng', '100g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (2, 3, 8, 'Bánh tráng chà bông', '100g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (3, 4, 1, 'bò khô', '100g', 50000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (4, 4, 2, 'bánh tráng trộn', '100g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (5, 5, 6, 'Bánh tráng nướng', '100g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (6, 5, 1, 'bò khô', '50g', 50000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (7, 6, 2, 'bánh tráng trộn', '50g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (8, 13, 1, 'bò khô', '50g', 50000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1002, 1004, 6, 'Bánh tráng nướng', '500g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1003, 1004, 2, 'bánh tráng trộn', '500g', 30000, 2);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1004, 1005, 6, 'Bánh tráng nướng', '500g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1005, 1005, 2, 'bánh tráng trộn', '500g', 30000, 2);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1006, 1006, 6, 'Bánh tráng nướng', '500g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1007, 1006, 2, 'bánh tráng trộn', '500g', 30000, 2);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1008, 1007, 6, 'Bánh tráng nướng', '500g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1009, 1007, 2, 'bánh tráng trộn', '500g', 30000, 2);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1010, 1008, 6, 'Bánh tráng nướng', '500g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1011, 1008, 2, 'bánh tráng trộn', '500g', 30000, 2);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1012, 1009, 6, 'Bánh tráng nướng', '500g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1013, 1009, 2, 'bánh tráng trộn', '500g', 30000, 2);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1014, 1010, 4, 'Mít sấy', '500g', 35000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1015, 1011, 11, 'Bánh tráng thịt bằm', '500g', 30000, 3);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1016, 1012, 6, 'Bánh tráng nướng', '500g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1017, 1012, 2, 'bánh tráng trộn', '500g', 30000, 2);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1018, 1012, 3, 'Snack đậu Hà Lan', '50g', 25000, 3);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1019, 1012, 4, 'Mít sấy', '500g', 35000, 2);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1020, 1013, 29, 'Mận sấy', '500g', 35000, 3);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1021, 1013, 2, 'bánh tráng trộn', '500g', 30000, 2);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1022, 1013, 2, 'bánh tráng trộn', '50g', 30000, 2);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1023, 1014, 2, 'bánh tráng trộn', '50g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1024, 1014, 1, 'bò khô', '500g', 50000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1025, 1015, 2, 'bánh tráng trộn', '200g', 30000, 2);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1026, 1016, 2, 'bánh tráng trộn', '50g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1027, 1017, 2, 'bánh tráng trộn', '500g', 30000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1028, 1018, 2, 'bánh tráng trộn', '50g', 15000, 1);

INSERT INTO `ChiTietDonHang` (`ID_CT`, `ID_DonHang`, `ID_SanPham`, `TenSanPham`, `KichThuoc`, `Gia`, `SoLuong`) VALUES (1029, 1019, 1, 'bò khô', '100g', 28000, 1);

INSERT INTO `DiaChi` (`ID_DiaChi`, `Email`, `HoTen`, `SoDienThoai`, `DiaChiCuThe`) VALUES (5, 'hailuan2005@gmail.com', 'nguyễn hải luân', '0934240366', 'yên bái, Tỉnh Hưng Yên');

INSERT INTO `DiaChi` (`ID_DiaChi`, `Email`, `HoTen`, `SoDienThoai`, `DiaChiCuThe`) VALUES (6, 'admin@gmail.com', 'nguyễn hải luân', '0934240366', 'Đại Học Hạ Long, Tỉnh Quảng Ninh');

INSERT INTO `DiaChiNguoiDung` (`ID_diachi`, `Email_ND`, `HoTen`, `DienThoai`, `DiaChi`, `NgayTao`) VALUES (1, 'hailuan2005@gmail.com', 'nguyễn hải luân', '0934240366', 'đại học hạ long, Tỉnh Quảng Ninh', '2025-12-27T22:01:59.787');

INSERT INTO `DiaChiNguoiDung` (`ID_diachi`, `Email_ND`, `HoTen`, `DienThoai`, `DiaChi`, `NgayTao`) VALUES (2, 'admin@gmail.com', 'nguyễn hải luân', '0934240366', 'đại học hạ long, Tỉnh Quảng Ninh', '2025-12-27T22:22:34.030');

INSERT INTO `DiaChiNguoiDung` (`ID_diachi`, `Email_ND`, `HoTen`, `DienThoai`, `DiaChi`, `NgayTao`) VALUES (3, 'admin@gmail.com', 'trần ngọc anh thư', '0934240366', 'yên bái, Tỉnh Quảng Ngãi', '2025-12-27T22:23:03.337');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1, 'admin@gmail.com', '2025-12-17T15:09:22.180', 0, 'Hoàn thành');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (2, 'admin@gmail.com', '2025-12-17T15:12:42.760', 30000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (3, 'user@gmail.com', '2025-12-17T19:51:06.300', 30000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (4, 'user@gmail.com', '2025-12-18T08:59:57.347', 80000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (5, 'hailuan2005@gmail.com', '2025-12-25T16:50:27.170', 80000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (6, 'admin@gmail.com', '2025-12-25T16:51:21.630', 30000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (7, 'hailuan2005@gmail.com', '2025-12-25T17:02:15.027', 0, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (8, 'hailuan2005@gmail.com', '2025-12-25T17:03:41.243', 0, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (9, 'hailuan2005@gmail.com', '2025-12-25T17:04:51.430', 0, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (10, 'hailuan2005@gmail.com', '2025-12-25T17:04:55.590', 0, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (11, 'hailuan2005@gmail.com', '2025-12-25T17:05:16.587', 0, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (12, 'hailuan2005@gmail.com', '2025-12-25T17:09:15.650', NULL, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (13, 'hailuan2005@gmail.com', '2025-12-25T17:10:59.037', 50000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (14, '1234@gmail.com', '2025-12-25T18:20:06.490', 0, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (15, '1234@gmail.com', '2025-12-25T18:30:40.257', 0, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (16, 'admin@gmail.com', '2025-12-26T13:44:08.370', 0, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (17, 'hailuan2005@gmail.com', '2025-12-26T17:07:58.610', 0, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1003, 'admin@gmail.com', '2025-12-27T19:42:29.117', 0, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1004, 'admin@gmail.com', '2025-12-27T20:48:29.700', 90000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1005, 'admin@gmail.com', '2025-12-27T20:48:31.993', 90000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1006, 'admin@gmail.com', '2025-12-27T20:48:32.920', 90000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1007, 'admin@gmail.com', '2025-12-27T20:48:33.347', 90000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1008, 'admin@gmail.com', '2025-12-27T20:48:33.750', 90000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1009, 'admin@gmail.com', '2025-12-27T20:48:34.187', 90000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1010, 'hailuan2005@gmail.com', '2025-12-27T20:59:24.237', 35000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1011, 'hailuan2005@gmail.com', '2025-12-27T21:06:42.517', 90000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1012, 'admin@gmail.com', '2025-12-27T21:35:03.237', 235000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1013, 'hailuan2005@gmail.com', '2025-12-27T22:02:01.780', 225000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1014, 'hailuan2005@gmail.com', '2025-12-27T22:58:07.673', 80000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1015, 'admin@gmail.com', '2025-12-28T07:44:58.000', 60000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1016, 'admin@gmail.com', '2025-12-28T08:31:08.940', 30000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1017, 'admin@gmail.com', '2025-12-28T08:32:10.033', 30000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1018, 'admin@gmail.com', '2025-12-28T08:44:33.070', 15000, 'Chờ xử lý');

INSERT INTO `DonHang` (`ID_DonHang`, `Email`, `NgayDat`, `TongTien`, `TrangThai`) VALUES (1019, 'admin@gmail.com', '2025-12-28T09:30:21.440', 28000, 'Chờ xử lý');

INSERT INTO `mathang` (`ID_mathang`, `tenhang`) VALUES (1, 'Bánh tráng');

INSERT INTO `mathang` (`ID_mathang`, `tenhang`) VALUES (2, 'Đồ khô');

INSERT INTO `mathang` (`ID_mathang`, `tenhang`) VALUES (3, 'Đồ ăn vặt');

INSERT INTO `mathang` (`ID_mathang`, `tenhang`) VALUES (4, 'Trái cây sấy');

INSERT INTO `mathang` (`ID_mathang`, `tenhang`) VALUES (6, 'Thức uống');

INSERT INTO `NguoiDung` (`MaND`, `Email`, `MatKhau`, `MaQuyen`, `TrangThai`) VALUES (1, 'admin@gmail.com', '123', 1, 1);

INSERT INTO `NguoiDung` (`MaND`, `Email`, `MatKhau`, `MaQuyen`, `TrangThai`) VALUES (2, 'user@gmail.com', '123', 2, 1);

INSERT INTO `NguoiDung` (`MaND`, `Email`, `MatKhau`, `MaQuyen`, `TrangThai`) VALUES (3, 'hailuan2005@gmail.com', '123', 2, 1);

INSERT INTO `NguoiDung` (`MaND`, `Email`, `MatKhau`, `MaQuyen`, `TrangThai`) VALUES (4, 'hl@gmail.com', '123', 2, 1);

INSERT INTO `NguoiDung` (`MaND`, `Email`, `MatKhau`, `MaQuyen`, `TrangThai`) VALUES (5, '1234@gmail.com', '123456', 2, 1);

INSERT INTO `PhanQuyen` (`MaQuyen`, `TenQuyen`) VALUES (1, 'Quản trị viên');

INSERT INTO `PhanQuyen` (`MaQuyen`, `TenQuyen`) VALUES (2, 'Khách hàng');

INSERT INTO `PhanQuyen` (`MaQuyen`, `TenQuyen`) VALUES (3, 'Nhân viên');

INSERT INTO `ChucNang` (`MaChucNang`, `TenChucNang`) VALUES
  ('products.manage', 'Quản lý sản phẩm'),
  ('categories.manage', 'Quản lý danh mục'),
  ('orders.manage', 'Quản lý đơn hàng'),
  ('statistics.view', 'Xem thống kê');

INSERT INTO `PhanQuyen_ChucNang` (`MaQuyen`, `MaChucNang`) VALUES
  (3, 'products.manage'),
  (3, 'categories.manage'),
  (3, 'orders.manage'),
  (3, 'statistics.view');

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (1, 'bò khô', 'img/khobo.jpg', 'Khô bò vị mặn – ngọt – cay, cực kỳ quen thuộc, dễ bảo quản, ăn rất cuốn.', '500g', 1, 2, 50000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (2, 'bánh tráng trộn', 'img/t5.jpg', 'Bánh tráng được cắt sợi trộn cùng khô bò, hành phi, rau răm, trứng cút và sốt me tạo nên hương vị khó quên.', '200g', 1, 1, 30000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (3, 'Snack đậu Hà Lan', 'img/s1.jpg', 'Que đậu Hà Lan giòn rụm, vị tự nhiên, bổ dưỡng cho mọi lứa tuổi.', '50g', 1, 3, 25000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (4, 'Mít sấy', 'img/mitsay.jpg', 'Mít sấy ngọt tự nhiên, nhiều chất xơ, tốt cho tiêu hóa.', '200g', 1, 4, 35000, 25000, 35000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (5, 'bánh tráng cuộn bơ', 'img/t2.jpg', 'Phiên bản nâng cấp của bánh tráng trộn, bánh tráng được cuộn lại và phủ bên ngoài lớp bơ béo ngậy, thơm lừng, tăng độ hấp dẫn.', '200g', 1, 1, 30000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (6, 'Bánh tráng nướng', 'img/t3.jpg', 'Món ăn vặt đặc trưng Sài Gòn, được mệnh danh là “pizza Việt Nam”, luôn gây sốt vì hương vị thơm ngon khó cưỡng.', '200g', 1, 1, 30000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (7, 'Bánh tráng chiên', 'img/t4.jpg', 'Món ăn vặt gắn liền với tuổi thơ, giòn béo, kết hợp cùng nhân đậm đà và thơm lừng khiến ai nếm thử cũng mê mẩn.', '200g', 1, 1, 30000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (8, 'Bánh tráng chà bông', 'img/t5.jpg', 'Bánh tráng nguyên bản kết hợp hành phi, mỡ hành và chà bông mềm, dai, thơm ngậy – ăn một lần là ghiền.', '200g', 1, 1, 30000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (9, 'Bánh tráng muối tôm', 'img/t6.jpg', 'Bánh tráng kết hợp với muối tôm, tôm khô trộn gia vị tạo vị mặn – cay hấp dẫn.', '200g', 1, 1, 30000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (10, 'Bánh tráng tắc', 'img/t7.jpg', 'Bánh tráng trộn sốt tắc chua cay độc đáo, chỉ nghe tên đã muốn thử ngay.', '200g', 1, 1, 30000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (11, 'Bánh tráng thịt bằm', 'img/t8.jpg', 'Sự kết hợp lạ mà hợp giữa thịt bằm, hành phi, tỏi và nước sốt đậm đà.', '200g', 1, 1, 30000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (12, 'Bánh tráng nướng', 'img/t9.jpg', 'Bánh tráng cuộn dai kết hợp nước sốt chua cay đặc biệt, cực hút giới trẻ.', '200g', 1, 1, 30000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (13, 'Bánh tráng me', 'img/t10.jpg', 'Bánh tráng cuộn với khô bò, hành phi, hành lá, trứng cút… mang hương vị quen thuộc nhưng rất cuốn hút.', '200g', 1, 1, 30000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (14, 'Bánh tráng mắm ruốc', 'img/t12.jpg', 'Bánh tráng nướng giòn thơm hòa quyện cùng mắm ruốc đậm đà, mùi thơm lôi cuốn khó tả.', '200g', 1, 1, 30000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (15, 'Khô trâu', 'img/khotrau.jpg', 'Đặc sản Tây Bắc, bên ngoài đen, bên trong đỏ sợi, thơm mùi khói bếp đặc trưng.', '500g', 1, 2, 50000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (16, 'Thịt heo gác bếp', 'img/khoheo1.jpg', 'Giống cách làm khô trâu nhưng vẫn có vị ngon riêng, là món nổi tiếng của vùng Tây Bắc.', '500g', 1, 2, 50000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (17, 'Khô gà lá chanh', 'img/khoga1.jpg', 'Khô gà giòn, sợi mềm, hòa quyện vị cay – mặn – ngọt và mùi thơm lá chanh.', '500g', 1, 2, 50000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (18, 'Khô heo cháy tỏi', 'img/khoheo.jpg', 'Khô heo đậm đà, thơm nhiều tỏi phi, mềm vừa, ăn rất đưa miệng.', '500g', 1, 2, 50000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (19, 'Khoai tây que nhân phô mai', 'img/khoaitayque.jpg', 'Lớp ngoài giòn, bên trong phô mai béo mịn thơm ngon.', '50g', 1, 3, 25000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (20, 'Snack tai heo', 'img/s3.jpg', 'Miếng snack giòn, vị cay ngọt, tạo hình giống tai heo thú vị.', '50g', 1, 3, 25000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (21, 'Snack xương chó', 'img/s4.jpg', 'Snack giòn hình xương, vị mặn ngọt vui miệng.', '50g', 1, 3, 25000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (22, 'Snack nui chiên', 'img/s6.jpg', 'Nui chiên giòn rụm, vị ngọt mặn hài hòa, ăn là ghiền.', '50g', 1, 3, 25000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (23, 'Khoai tây chiên', 'img/s7.jpg', 'Khoai tây lát mỏng chiên giòn, vị muối nhẹ, hợp mọi lứa tuổi.', '50g', 1, 3, 25000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (24, 'Chuối sấy', 'img/chuóiay.jpg', 'Chuối sấy giòn ngọt, ngon hơn khi ăn cùng sữa chua hoặc yến mạch.', '200g', 1, 4, 35000, 25000, 35000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (25, 'Nho khô', 'img/nhokho.jpg', 'Nho khô đủ loại màu (đen, xanh, vàng) nhưng đều ngọt và bổ dưỡng.', '200g', 1, 4, 35000, 25000, 35000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (26, 'Táo sấy', 'img/taosay.jpg', 'Táo sấy giòn hoặc dẻo, vị ngọt thanh độc đáo.', '200g', 1, 4, 35000, 25000, 35000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (27, 'Việt quất sấy', 'img/vietquat.jpg', 'Việt quất sấy giàu chất chống oxy hóa, tốt cho tim mạch và sắc đẹp.', '200g', 1, 4, 35000, 25000, 35000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (28, 'Dâu tây sấy', 'img/dautay.jpg', 'Vị chua ngọt hài hòa, nhiều dưỡng chất tốt cho da và sức khỏe.', '200g', 1, 4, 35000, 25000, 35000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (29, 'Mận sấy', 'img/mansay.jpg', 'Mận sấy thơm ngon, hỗ trợ tiêu hóa và giúp tăng cân lành mạnh.', '200g', 1, 4, 35000, 25000, 35000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (30, 'Mơ sấy', 'img/mosaykho.jpg', 'Giàu kali, chất xơ, sắt và vitamin A, C, E.', '200g', 1, 4, 35000, 25000, 35000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (31, 'Khoai lang sấy', 'img/khoailangsaykho.jpg', 'Khoai lang sấy giàu vitamin A, B, C, giá rẻ, ngon và bổ dưỡng.', '200g', 1, 4, 35000, 25000, 35000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (33, 'CoCa-Cola', 'img/uong_Coca_co_tot_khong_57b0f440a7.jpg', 'là nước giải khát có gas nổi tiếng toàn cầu, ra đời năm 1886, với hương vị đặc trưng sảng khoái.', NULL, 1, 6, 10000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);

INSERT INTO `sanpham` (`ID_sanpham`, `tensp`, `anh`, `motasanpham`, `cannang`, `soluong`, `ID_mathang`, `Gia100g`, `Gia50g`, `Gia200g`, `Gia500g`, `gia_50`, `gia_100`, `gia_200`, `gia_500`) VALUES (35, 'trà chanh', 'img/download (1).jpg', 'là thức uống thanh mát, chua nhẹ, giúp giải khát nhanh.', 'Chai', 2, 6, 10000, 25000, 30000, 50000, 15000, 28000, 52000, 120000);



ALTER TABLE `ChiTietDonHang` ADD CONSTRAINT `FK_CT_DH` FOREIGN KEY (`ID_DonHang`) REFERENCES `DonHang` (`ID_DonHang`);

ALTER TABLE `ChiTietDonHang` ADD CONSTRAINT `FK_CT_SanPham` FOREIGN KEY (`ID_SanPham`) REFERENCES `sanpham` (`ID_sanpham`);

ALTER TABLE `NguoiDung` ADD CONSTRAINT `FK_NguoiDung_PhanQuyen_MaQuyen` FOREIGN KEY (`MaQuyen`) REFERENCES `PhanQuyen` (`MaQuyen`);
