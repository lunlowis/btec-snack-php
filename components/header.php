<?php
// Phần đầu trang: logo, tìm kiếm, giỏ hàng, menu, thanh admin.
$soGio = demGioHang($conn);
$tenKhach = daDangNhap() ? tenHienThi($conn) : "-";
$menuItems = [];
$seenMenuUrls = [];
$menuResult = mysqli_query($conn, "SELECT TieuDe, DuongDan FROM MenuWebsite WHERE HienThi = 1 ORDER BY ThuTu, ID_Menu");
if ($menuResult) {
    while ($menuItem = mysqli_fetch_assoc($menuResult)) {
        $menuUrlKey = strtolower(trim((string)$menuItem["DuongDan"]));
        if (isset($seenMenuUrls[$menuUrlKey])) {
            continue;
        }

        $seenMenuUrls[$menuUrlKey] = true;
        $menuItems[] = $menuItem;
    }
} else {
    error_log("Không thể tải menu website: " . mysqli_error($conn));
}

$currentPage = basename($_SERVER["SCRIPT_NAME"] ?? "index.php");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($tieuDe) ? e($tieuDe) : "Cửa hàng Snack"; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(appUrl("css/style.css?v=20261206-ui")); ?>">
</head>
<body>
<div class="wrapper">
    <div class="header">
        <a href="<?php echo e(appUrl("index.php")); ?>"><img id="logo" src="<?php echo e(appUrl("img/images.png")); ?>" alt="logo"></a>

        <form class="search-container" action="<?php echo e(appUrl("index.php")); ?>" method="get">
            <input class="search-text" type="text" name="timkiem" placeholder="Tìm kiếm sản phẩm, danh mục..."
                   value="<?php echo isset($tuKhoa) ? e($tuKhoa) : ""; ?>">
            <button class="search-button" type="submit">Tìm kiếm</button>
            <a class="fas fa-shopping-cart cart-icon" href="<?php echo e(appUrl("giohang.php")); ?>" title="Giỏ hàng">
                <?php if ($soGio > 0) { ?>
                    <span class="cart-count-badge"><?php echo $soGio; ?></span>
                <?php } ?>
            </a>
        </form>

        <div class="account-area">
            <?php if (daDangNhap()) { ?>
                <button class="account-trigger" type="button" id="account-trigger-btn" aria-expanded="false">
                    <i class="fa-solid fa-circle-user"></i>
                    <span>Xin chào, <strong><?php echo e($tenKhach); ?></strong></span>
                    <i class="fa-solid fa-chevron-down"></i>
                </button>
                <div class="account-dropdown" id="account-dropdown">
                    <a href="<?php echo e(appUrl("themthongtin.php")); ?>"><i class="fa-regular fa-id-card"></i> Thông tin tài khoản</a>
                    <a href="<?php echo e(appUrl("diachi.php")); ?>"><i class="fa-solid fa-location-dot"></i> Địa chỉ giao hàng</a>
                    <a href="<?php echo e(appUrl("giohang.php")); ?>"><i class="fa-solid fa-bag-shopping"></i> Giỏ hàng của tôi</a>
                    <a href="<?php echo e(appUrl("donhang_cuatoi.php")); ?>"><i class="fa-solid fa-receipt"></i> Đơn hàng của tôi</a>
                    <a href="<?php echo e(appUrl("dangxuat.php")); ?>"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
                </div>
            <?php } else { ?>
                <a class="account-trigger" href="<?php echo e(appUrl("dangnhap.php")); ?>"><i class="fa-solid fa-circle-user"></i><span>Đăng nhập / Đăng ký</span></a>
            <?php } ?>
        </div>
    </div>

    <div class="menu">
        <ul>
            <?php foreach ($menuItems as $menuItem) {
                $duongDan = (string)$menuItem["DuongDan"];
                $href = preg_match('/^(?:https?:)?\/\/|^\/|#/i', $duongDan) ? $duongDan : appUrl($duongDan);
                $isActive = ($currentPage === basename($duongDan)) ? ' class="active"' : '';
            ?>
                <li><a href="<?php echo e($href); ?>"<?php echo $isActive; ?>><?php echo e($menuItem["TieuDe"]); ?></a></li>
            <?php } ?>
        </ul>
    </div>

    <?php if (laAdmin() || coQuyen("products.manage") || coQuyen("categories.manage") || coQuyen("orders.manage") || coQuyen("statistics.view")) { ?>
    <div class="admin-ribbon">
        <strong><i class="fa-solid fa-shield-halved"></i> QUẢN TRỊ: <?php echo e($_SESSION["RoleName"] ?? ""); ?></strong>
        <div class="admin-ribbon-links">
            <?php if (coQuyen("products.manage")) { ?><a href="<?php echo e(appUrl("admin/sanpham.php")); ?>">Sản phẩm</a><?php } ?>
            <?php if (coQuyen("categories.manage")) { ?><a href="<?php echo e(appUrl("admin/danhmuc.php")); ?>">Danh mục</a><?php } ?>
            <?php if (coQuyen("orders.manage")) { ?><a href="<?php echo e(appUrl("admin/donhang.php")); ?>">Đơn hàng</a><?php } ?>
            <?php if (laAdmin()) { ?>
                <a href="<?php echo e(appUrl("admin/nguoidung.php")); ?>">Người dùng</a>
                <a href="<?php echo e(appUrl("admin/_menu.php")); ?>">Menu</a>
                <a href="<?php echo e(appUrl("admin/phanquyen.php")); ?>">Phân quyền</a>
            <?php } ?>
            <?php if (coQuyen("statistics.view")) { ?><a href="<?php echo e(appUrl("admin/thongke.php")); ?>">Thống kê</a><?php } ?>
        </div>
    </div>
    <?php } ?>

<script>
(function () {
    var btn = document.getElementById("account-trigger-btn");
    var menu = document.getElementById("account-dropdown");
    if (!btn || !menu) return;
    btn.addEventListener("click", function (e) {
        e.stopPropagation();
        var shown = menu.classList.toggle("show");
        btn.setAttribute("aria-expanded", shown ? "true" : "false");
    });
    document.addEventListener("click", function (e) {
        if (!menu.contains(e.target) && !btn.contains(e.target)) {
            menu.classList.remove("show");
            btn.setAttribute("aria-expanded", "false");
        }
    });
})();
</script>
