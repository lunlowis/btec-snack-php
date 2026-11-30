<?php
// Kết nối cơ sở dữ liệu.
require_once __DIR__ . "/../config/connect.php";

$id = isset($_GET["nid"]) ? (int)$_GET["nid"] : 0;
$sp = null;

if ($id > 0) {
    $sql = "SELECT s.*, m.tenhang
            FROM sanpham s
            LEFT JOIN mathang m ON s.ID_mathang = m.ID_mathang
            WHERE s.ID_sanpham = ? AND (s.TrangThai = 1 OR ? = 1)";

    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        $canViewHidden = (laAdmin() || coQuyen("products.manage")) ? 1 : 0;
        mysqli_stmt_bind_param($stmt, "ii", $id, $canViewHidden);
        mysqli_stmt_execute($stmt);
        $ketqua = mysqli_stmt_get_result($stmt);
        $sp = mysqli_fetch_assoc($ketqua);
        mysqli_stmt_close($stmt);
    }
}

$luotXem = 0;
if ($sp) {
    $idSP = (int)$sp["ID_sanpham"];
    $sqlView = "INSERT INTO luotxem_sanpham (ID_sanpham, LuotXem)
                VALUES (?, 1)
                ON DUPLICATE KEY UPDATE
                LuotXem = LuotXem + 1";
    $stmtView = mysqli_prepare($conn, $sqlView);
    if ($stmtView) {
        mysqli_stmt_bind_param($stmtView, "i", $idSP);
        mysqli_stmt_execute($stmtView);
        mysqli_stmt_close($stmtView);
    }

    $viewQuery = mysqli_prepare($conn, "SELECT LuotXem FROM luotxem_sanpham WHERE ID_sanpham = ?");
    if ($viewQuery) {
        mysqli_stmt_bind_param($viewQuery, "i", $idSP);
        mysqli_stmt_execute($viewQuery);
        $viewRow = mysqli_fetch_assoc(mysqli_stmt_get_result($viewQuery));
        $luotXem = (int)($viewRow["LuotXem"] ?? 1);
        mysqli_stmt_close($viewQuery);
    }
}

$duongDanAnh = "";
if ($sp) {
    $duongDanAnh = trim((string)$sp["anh"]);
    if ($duongDanAnh !== "" && !preg_match('~^(https?:)?//|^/~i', $duongDanAnh)) {
        $duongDanAnh = appUrl($duongDanAnh);
    }
}

$tieuDe = $sp ? $sp["tensp"] . " - Cửa hàng Snack" : "Không tìm thấy sản phẩm";
$csrf = csrfToken();
require_once __DIR__ . "/header.php";
?>

<main class="subpage">
    <div class="page-head">
        <div>
            <h1>Chi tiết sản phẩm</h1>
            <p>Xem thông tin chi tiết và đặt mua trực tiếp</p>
        </div>
        <div class="page-head-actions">
            <a class="btn-ui btn-outline" href="<?php echo e(appUrl("index.php")); ?>">
                <i class="fa-solid fa-arrow-left"></i> Quay lại cửa hàng
            </a>
        </div>
    </div>

    <?php if (!$sp) { ?>
        <div class="ui-card empty-state">
            <i class="fa-solid fa-box-open"></i>
            <h3>Không tìm thấy sản phẩm</h3>
            <p>Sản phẩm có thể đã ngừng kinh doanh hoặc không tồn tại.</p>
            <a class="btn-ui btn-primary" href="<?php echo e(appUrl("index.php")); ?>">Khám phá sản phẩm khác</a>
        </div>
    <?php } else {
        $giaBan = (float)(($sp["gia_100"] ?: $sp["Gia100g"]) ?: 0);
        $donVi = ((int)$sp["ID_mathang"] === 6) ? "chai/lon" : "gói";
        $tonKho = (int)$sp["soluong"];
        $dangBan = (int)$sp["TrangThai"] === 1;
    ?>
        <section class="product-detail-card">
            <div class="product-detail-media">
                <?php if ($duongDanAnh !== "") { ?>
                    <img src="<?php echo e($duongDanAnh); ?>" alt="<?php echo e($sp["tensp"]); ?>">
                <?php } else { ?>
                    <i class="fa-solid fa-cookie-bite" style="font-size:64px;color:#e5c8b6;"></i>
                <?php } ?>
            </div>

            <div class="product-detail-info">
                <div class="detail-category-pill">
                    <i class="fa-solid fa-tag"></i>
                    <?php echo e($sp["tenhang"] ?? "Đồ ăn vặt"); ?>
                </div>

                <h1><?php echo e($sp["tensp"]); ?></h1>

                <div class="detail-price-box">
                    <span class="price-main"><?php echo tien($giaBan); ?></span>
                    <span class="price-unit">/ 1 <?php echo e($donVi); ?></span>
                </div>

                <div class="detail-meta-row">
                    <?php if (!$dangBan) { ?>
                        <span class="status-badge badge-cancel"><i class="fa-solid fa-eye-slash"></i> Đang tạm ẩn</span>
                    <?php } elseif ($tonKho > 0) { ?>
                        <span class="status-badge badge-done"><i class="fa-solid fa-check"></i> Còn <?php echo $tonKho; ?> <?php echo e($donVi); ?></span>
                    <?php } else { ?>
                        <span class="status-badge badge-cancel"><i class="fa-solid fa-circle-xmark"></i> Tạm hết hàng</span>
                    <?php } ?>
                    <span class="status-badge badge-neutral">
                        <i class="fa-regular fa-eye"></i> <?php echo number_format($luotXem); ?> lượt xem
                    </span>
                </div>

                <div class="detail-description">
                    <?php
                    $moTaHtml = trim((string)($sp["motasanpham"] ?? ""));
                    if ($moTaHtml !== "") {
                        echo lamSachHtml($moTaHtml);
                    } else {
                        echo "<p>Sản phẩm ăn vặt thơm ngon, được đóng gói cẩn thận tại BTEC Snack Shop.</p>";
                    }
                    ?>
                </div>

                <?php if ($dangBan && $tonKho > 0) { ?>
                    <?php if (daDangNhap()) { ?>
                        <form class="detail-buy-form" method="post" action="<?php echo e(appUrl("giohang.php")); ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                            <input type="hidden" name="nid" value="<?php echo (int)$sp["ID_sanpham"]; ?>">
                            <div class="ui-field qty-field" style="margin-bottom:0;">
                                <label for="detail-qty">Số lượng</label>
                                <input id="detail-qty" class="ui-input" type="number" name="qty" min="1" max="<?php echo $tonKho; ?>" value="1" required>
                            </div>
                            <button type="submit" name="them_gio" value="1" class="btn-ui btn-primary">
                                <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ hàng
                            </button>
                        </form>
                    <?php } else { ?>
                        <a class="btn-ui btn-primary" href="<?php echo e(appUrl("dangnhap.php?returnUrl=" . urlencode($_SERVER["REQUEST_URI"] ?? ""))); ?>">
                            <i class="fa-solid fa-right-to-bracket"></i> Đăng nhập để đặt mua
                        </a>
                    <?php } ?>
                <?php } ?>
            </div>
        </section>
    <?php } ?>
</main>

<?php require_once __DIR__ . "/footer.php"; ?>
