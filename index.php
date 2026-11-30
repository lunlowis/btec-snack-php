<?php
// Trang chủ cửa hàng Snack.
require_once __DIR__ . "/config/connect.php";

$tieuDe = "Cửa hàng Snack";

// Lấy từ khóa tìm kiếm và danh mục từ URL.
$tuKhoa = isset($_GET["timkiem"]) ? trim($_GET["timkiem"]) : "";
$idDanhMuc = isset($_GET["danhmuc"]) ? (int)$_GET["danhmuc"] : 0;
$mucGia = $_GET["mucgia"] ?? "";
$sapXep = $_GET["sapxep"] ?? "moinhat";
$sortSql = "ID_sanpham DESC";
if ($sapXep === "giatang") $sortSql = "COALESCE(NULLIF(gia_100,0), Gia100g, 0) ASC";
elseif ($sapXep === "giagiam") $sortSql = "COALESCE(NULLIF(gia_100,0), Gia100g, 0) DESC";
elseif ($sapXep === "az") $sortSql = "tensp ASC";
if (!in_array($mucGia, ["", "1", "2", "3"], true)) $mucGia = "";

// Lấy danh sách danh mục sản phẩm.
$dsMatHang = array();
$sqlMatHang = "SELECT ID_mathang, tenhang FROM mathang ORDER BY ID_mathang";
$kqMatHang = mysqli_query($conn, $sqlMatHang);

if ($kqMatHang) {
    while ($dong = mysqli_fetch_assoc($kqMatHang)) {
        $dsMatHang[] = $dong;
    }
}

// Lấy sản phẩm theo danh mục và từ khóa tìm kiếm.
$dsSanPham = array();
$sqlSanPham = "SELECT * FROM sanpham
               WHERE TrangThai = 1
               AND (? = 0 OR ID_mathang = ?)
               AND (? = '' OR tensp LIKE ? OR motasanpham LIKE ?)
               AND (? = '' OR (? = '1' AND COALESCE(NULLIF(gia_100,0), Gia100g,0) < 20000)
                    OR (? = '2' AND COALESCE(NULLIF(gia_100,0), Gia100g,0) BETWEEN 20000 AND 50000)
                    OR (? = '3' AND COALESCE(NULLIF(gia_100,0), Gia100g,0) > 50000))
               ORDER BY $sortSql";

$stmtSanPham = mysqli_prepare($conn, $sqlSanPham);

if ($stmtSanPham) {
    $tuKhoaLike = "%" . $tuKhoa . "%";
    mysqli_stmt_bind_param(
        $stmtSanPham,
        "iisssssss",
        $idDanhMuc,
        $idDanhMuc,
        $tuKhoa,
        $tuKhoaLike,
        $tuKhoaLike,
        $mucGia,
        $mucGia,
        $mucGia,
        $mucGia
    );

    mysqli_stmt_execute($stmtSanPham);
    $kqSanPham = mysqli_stmt_get_result($stmtSanPham);

    while ($dong = mysqli_fetch_assoc($kqSanPham)) {
        $dsSanPham[] = $dong;
    }

    mysqli_stmt_close($stmtSanPham);
}


?>


<?php require_once __DIR__ . "/components/header.php"; ?>

<div class="content">
    <?php require __DIR__ . "/components/left.php"; ?>
    <?php require __DIR__ . "/components/right.php"; ?>
</div>

<?php require_once __DIR__ . "/components/footer.php"; ?>
