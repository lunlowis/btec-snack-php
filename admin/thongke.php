<?php
require_once __DIR__ . "/../config/connect.php";
batQuyen("statistics.view");

$totals = mysqli_query(
    $conn,
    "SELECT
        (SELECT COUNT(*) FROM sanpham) AS TongSanPham,
        (SELECT COUNT(*) FROM sanpham WHERE TrangThai = 1) AS SanPhamDangBan,
        (SELECT COUNT(*) FROM NguoiDung) AS TongNguoiDung,
        (SELECT COUNT(*) FROM NguoiDung WHERE TrangThai = 1) AS TaiKhoanHoatDong,
        (SELECT COUNT(*) FROM DonHang) AS TongDonHang,
        (SELECT COUNT(*) FROM DonHang WHERE TrangThai = 'Chờ xử lý') AS DonChoXuLy,
        (SELECT COALESCE(SUM(TongTien), 0) FROM DonHang WHERE TrangThai = 'Hoàn thành') AS DoanhThuHoanThanh"
);
$summary = mysqli_fetch_assoc($totals);
$monthly = mysqli_query(
    $conn,
    "SELECT DATE_FORMAT(NgayDat, '%Y-%m') AS Thang,
            COUNT(*) AS SoDon,
            COALESCE(SUM(CASE WHEN TrangThai = 'Hoàn thành' THEN TongTien ELSE 0 END), 0) AS DoanhThu
     FROM DonHang
     WHERE NgayDat >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
     GROUP BY DATE_FORMAT(NgayDat, '%Y-%m')
     ORDER BY Thang DESC"
);

$adminPageTitle = "Thống kê cửa hàng - Admin";
require_once __DIR__ . "/_nav.php";
?>

<main>
    <div class="page-head">
        <div>
            <h1>Thống kê cửa hàng</h1>
            <p>Tổng quan sản phẩm, tài khoản, đơn hàng và doanh thu 6 tháng gần nhất</p>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-card-top"><span>Sản phẩm</span><i class="fa-solid fa-box"></i></div>
            <strong><?php echo (int)$summary["TongSanPham"]; ?></strong>
            <small>Đang bán: <?php echo (int)$summary["SanPhamDangBan"]; ?></small>
        </div>
        <div class="stat-card">
            <div class="stat-card-top"><span>Người dùng</span><i class="fa-solid fa-users"></i></div>
            <strong><?php echo (int)$summary["TongNguoiDung"]; ?></strong>
            <small>Đang hoạt động: <?php echo (int)$summary["TaiKhoanHoatDong"]; ?></small>
        </div>
        <div class="stat-card">
            <div class="stat-card-top"><span>Đơn hàng</span><i class="fa-solid fa-receipt"></i></div>
            <strong><?php echo (int)$summary["TongDonHang"]; ?></strong>
            <small>Chờ xử lý: <?php echo (int)$summary["DonChoXuLy"]; ?></small>
        </div>
        <div class="stat-card">
            <div class="stat-card-top"><span>Doanh thu hoàn thành</span><i class="fa-solid fa-sack-dollar"></i></div>
            <strong><?php echo tien($summary["DoanhThuHoanThanh"]); ?></strong>
            <small>Tính trên các đơn đã hoàn thành</small>
        </div>
    </div>

    <section class="ui-card">
        <h2 class="ui-card-title"><i class="fa-solid fa-chart-line"></i> Đơn hàng trong 6 tháng gần nhất</h2>
        <div class="table-wrap">
            <table class="modern-table">
                <thead>
                    <tr><th>Tháng</th><th>Số đơn hàng</th><th>Doanh thu hoàn thành</th></tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($monthly) > 0) {
                    while ($row = mysqli_fetch_assoc($monthly)) { ?>
                        <tr>
                            <td><strong><?php echo e($row["Thang"]); ?></strong></td>
                            <td><?php echo (int)$row["SoDon"]; ?> đơn</td>
                            <td><strong><?php echo tien($row["DoanhThu"]); ?></strong></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr><td colspan="3" style="text-align:center;padding:24px;">Chưa có dữ liệu đơn hàng trong 6 tháng gần đây.</td></tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</div>
</body>
</html>
