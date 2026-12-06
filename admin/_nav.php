<?php
$adminPageTitle = $adminPageTitle ?? "Quản trị - Cửa hàng Snack";
$adminCurrent = basename($_SERVER["SCRIPT_NAME"] ?? "");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($adminPageTitle); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(appUrl("css/style.css?v=20261206-order-details")); ?>">
</head>
<body class="admin-body">
<div class="admin-shell">
    <header class="admin-nav-card">
        <div class="admin-brand">
            <div class="admin-brand-icon"><i class="fa-solid fa-shield-halved"></i></div>
            <div>
                <strong>BTEC Snack Admin</strong>
                <span><?php echo e($_SESSION["HoTen"] ?? $_SESSION["Email"] ?? ""); ?> · <?php echo e($_SESSION["RoleName"] ?? ""); ?></span>
            </div>
        </div>
        <nav class="admin-nav-links" aria-label="Điều hướng quản trị">
            <?php if (coQuyen("products.manage")) { ?>
                <a href="sanpham.php" class="<?php echo in_array($adminCurrent, ["sanpham.php", "sanpham_them.php", "sanpham_sua.php"], true) ? "active" : ""; ?>">
                    <i class="fa-solid fa-box"></i> Sản phẩm
                </a>
            <?php } ?>
            <?php if (coQuyen("categories.manage")) { ?>
                <a href="danhmuc.php" class="<?php echo $adminCurrent === "danhmuc.php" ? "active" : ""; ?>">
                    <i class="fa-solid fa-tags"></i> Danh mục
                </a>
            <?php } ?>
            <?php if (coQuyen("orders.manage")) { ?>
                <a href="donhang.php" class="<?php echo $adminCurrent === "donhang.php" ? "active" : ""; ?>">
                    <i class="fa-solid fa-receipt"></i> Đơn hàng
                </a>
            <?php } ?>
            <?php if (laAdmin()) { ?>
                <a href="nguoidung.php" class="<?php echo $adminCurrent === "nguoidung.php" ? "active" : ""; ?>">
                    <i class="fa-solid fa-users"></i> Người dùng
                </a>
                <a href="_menu.php" class="<?php echo $adminCurrent === "_menu.php" ? "active" : ""; ?>">
                    <i class="fa-solid fa-bars"></i> Menu
                </a>
                <a href="phanquyen.php" class="<?php echo $adminCurrent === "phanquyen.php" ? "active" : ""; ?>">
                    <i class="fa-solid fa-user-shield"></i> Phân quyền
                </a>
            <?php } ?>
            <?php if (coQuyen("statistics.view")) { ?>
                <a href="thongke.php" class="<?php echo $adminCurrent === "thongke.php" ? "active" : ""; ?>">
                    <i class="fa-solid fa-chart-column"></i> Thống kê
                </a>
            <?php } ?>
            <a href="../index.php"><i class="fa-solid fa-store"></i> Cửa hàng</a>
            <a href="../dangxuat.php"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
        </nav>
    </header>
