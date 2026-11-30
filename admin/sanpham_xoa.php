<?php
require_once __DIR__ . "/../config/connect.php";
batQuyen("products.manage");

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrfHopLe($_POST["csrf_token"] ?? null)) {
    http_response_code(400);
    exit("Yêu cầu không hợp lệ. Hãy quay lại và thử lại.");
}

$id = (int)($_POST["id"] ?? 0);
if ($id <= 0) {
    header("Location: sanpham.php");
    exit;
}

$check = mysqli_prepare($conn, "SELECT COUNT(*) AS tong FROM ChiTietDonHang WHERE ID_SanPham = ?");
mysqli_stmt_bind_param($check, "i", $id);
mysqli_stmt_execute($check);
$used = (int)(mysqli_fetch_assoc(mysqli_stmt_get_result($check))["tong"] ?? 0);
mysqli_stmt_close($check);

if ($used > 0) {
    header("Location: sanpham.php?msg=" . urlencode("Sản phẩm đã có trong đơn hàng, hãy tạm ẩn thay vì xóa."));
    exit;
}

mysqli_begin_transaction($conn);
try {
    $cart = mysqli_prepare($conn, "DELETE FROM giohang WHERE ID_sanpham = ?");
    mysqli_stmt_bind_param($cart, "i", $id);
    mysqli_stmt_execute($cart);
    mysqli_stmt_close($cart);

    $views = mysqli_prepare($conn, "DELETE FROM luotxem_sanpham WHERE ID_sanpham = ?");
    mysqli_stmt_bind_param($views, "i", $id);
    mysqli_stmt_execute($views);
    mysqli_stmt_close($views);

    $imgStmt = mysqli_prepare($conn, "SELECT anh FROM sanpham WHERE ID_sanpham = ?");
    mysqli_stmt_bind_param($imgStmt, "i", $id);
    mysqli_stmt_execute($imgStmt);
    $imgRow = mysqli_fetch_assoc(mysqli_stmt_get_result($imgStmt));
    mysqli_stmt_close($imgStmt);

    $delete = mysqli_prepare($conn, "DELETE FROM sanpham WHERE ID_sanpham = ?");
    mysqli_stmt_bind_param($delete, "i", $id);
    mysqli_stmt_execute($delete);
    $deleted = mysqli_stmt_affected_rows($delete);
    mysqli_stmt_close($delete);

    mysqli_commit($conn);
    if ($deleted > 0 && $imgRow && strpos((string)$imgRow["anh"], "uploads/") === 0) {
        $oldFile = __DIR__ . "/../" . $imgRow["anh"];
        if (is_file($oldFile)) {
            @unlink($oldFile);
        }
    }
    $message = $deleted > 0 ? "Đã xóa sản phẩm." : "Không tìm thấy sản phẩm.";
} catch (Throwable $e) {
    mysqli_rollback($conn);
    $message = "Không thể xóa sản phẩm: " . $e->getMessage();
}

header("Location: sanpham.php?msg=" . urlencode($message));
exit;
