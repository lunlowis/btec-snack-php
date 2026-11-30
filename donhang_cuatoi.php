<?php
require_once __DIR__ . "/config/connect.php";
batDangNhap();

$email = $_SESSION["Email"];
$message = "";
$messageOk = false;
$csrf = csrfToken();

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "cancel_order") {
    if (!csrfHopLe($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        exit("Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.");
    }

    $cancelId = (int)($_POST["order_id"] ?? 0);
    if ($cancelId > 0) {
        mysqli_begin_transaction($conn);
        try {
            $find = mysqli_prepare($conn, "SELECT TrangThai, TonKhoDaTru FROM DonHang WHERE ID_DonHang = ? AND Email = ? FOR UPDATE");
            mysqli_stmt_bind_param($find, "is", $cancelId, $email);
            mysqli_stmt_execute($find);
            $targetOrder = mysqli_fetch_assoc(mysqli_stmt_get_result($find));
            mysqli_stmt_close($find);

            if (!$targetOrder) {
                throw new RuntimeException("Không tìm thấy đơn hàng.");
            }
            if ((string)$targetOrder["TrangThai"] !== "Chờ xử lý") {
                throw new RuntimeException("Chỉ có thể hủy đơn hàng khi đang ở trạng thái Chờ xử lý.");
            }

            if ((int)$targetOrder["TonKhoDaTru"] === 1) {
                $detailsQ = mysqli_prepare($conn, "SELECT ID_SanPham, SoLuong FROM ChiTietDonHang WHERE ID_DonHang = ?");
                mysqli_stmt_bind_param($detailsQ, "i", $cancelId);
                mysqli_stmt_execute($detailsQ);
                $linesRes = mysqli_stmt_get_result($detailsQ);
                $restock = mysqli_prepare($conn, "UPDATE sanpham SET soluong = soluong + ? WHERE ID_sanpham = ?");
                while ($line = mysqli_fetch_assoc($linesRes)) {
                    if ($line["ID_SanPham"] !== null) {
                        $qty = (int)$line["SoLuong"];
                        $pid = (int)$line["ID_SanPham"];
                        mysqli_stmt_bind_param($restock, "ii", $qty, $pid);
                        mysqli_stmt_execute($restock);
                    }
                }
                mysqli_stmt_close($restock);
                mysqli_stmt_close($detailsQ);
            }

            $up = mysqli_prepare($conn, "UPDATE DonHang SET TrangThai = 'Đã hủy', TonKhoDaTru = 0 WHERE ID_DonHang = ? AND Email = ?");
            mysqli_stmt_bind_param($up, "is", $cancelId, $email);
            mysqli_stmt_execute($up);
            mysqli_stmt_close($up);

            $hist = mysqli_prepare($conn, "INSERT INTO LichSuDonHang (ID_DonHang, TrangThai, GhiChu, MaND) VALUES (?, 'Đã hủy', 'Khách hàng tự hủy đơn', ?)");
            $maND = (int)$_SESSION["MaND"];
            mysqli_stmt_bind_param($hist, "ii", $cancelId, $maND);
            mysqli_stmt_execute($hist);
            mysqli_stmt_close($hist);

            mysqli_commit($conn);
            $messageOk = true;
            $message = "Đã hủy đơn hàng #" . $cancelId . ".";
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $message = $e->getMessage();
        }
    }
}

$stmt = mysqli_prepare($conn, "SELECT ID_DonHang, NgayDat, TongTien, TrangThai FROM DonHang WHERE Email = ? ORDER BY NgayDat DESC, ID_DonHang DESC");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);

$detailId = (int)($_GET["id"] ?? 0);
$order = null;
$details = null;
$history = null;
if ($detailId > 0) {
    $orderStmt = mysqli_prepare($conn, "SELECT ID_DonHang, HoTen, SoDienThoai, DiaChiGiaoHang, NgayDat, TongTien, TrangThai FROM DonHang WHERE ID_DonHang = ? AND Email = ?");
    mysqli_stmt_bind_param($orderStmt, "is", $detailId, $email);
    mysqli_stmt_execute($orderStmt);
    $order = mysqli_fetch_assoc(mysqli_stmt_get_result($orderStmt));
    mysqli_stmt_close($orderStmt);
    if ($order) {
        $detailStmt = mysqli_prepare($conn, "SELECT TenSanPham, KichThuoc, Gia, SoLuong, ThanhTien FROM ChiTietDonHang WHERE ID_DonHang = ?");
        mysqli_stmt_bind_param($detailStmt, "i", $detailId);
        mysqli_stmt_execute($detailStmt);
        $details = mysqli_stmt_get_result($detailStmt);

        $historyStmt = mysqli_prepare($conn, "SELECT TrangThai, GhiChu, NgayCapNhat FROM LichSuDonHang WHERE ID_DonHang = ? ORDER BY NgayCapNhat DESC, ID_LichSu DESC");
        mysqli_stmt_bind_param($historyStmt, "i", $detailId);
        mysqli_stmt_execute($historyStmt);
        $history = mysqli_stmt_get_result($historyStmt);
    }
}

$tieuDe = "Đơn hàng của tôi - Cửa hàng Snack";
require_once __DIR__ . "/components/header.php";
?>

<main class="subpage">
    <div class="page-head">
        <div>
            <h1>Đơn hàng của tôi</h1>
            <p>Theo dõi tiến độ xử lý và lịch sử mua hàng của bạn</p>
        </div>
        <div class="page-head-actions">
            <?php if ($detailId > 0) { ?>
                <a class="btn-ui btn-outline" href="donhang_cuatoi.php"><i class="fa-solid fa-arrow-left"></i> Danh sách đơn hàng</a>
            <?php } ?>
            <a class="btn-ui btn-primary" href="index.php"><i class="fa-solid fa-bag-shopping"></i> Tiếp tục mua sắm</a>
        </div>
    </div>

    <?php if ($message !== "") { ?>
        <div class="alert-ui <?php echo $messageOk ? "alert-success" : "alert-error"; ?>">
            <i class="fa-solid <?php echo $messageOk ? "fa-circle-check" : "fa-circle-exclamation"; ?>"></i>
            <span><?php echo e($message); ?></span>
        </div>
    <?php } ?>

    <?php if ($detailId > 0) { ?>
        <?php if (!$order) { ?>
            <div class="ui-card empty-state">
                <i class="fa-solid fa-file-circle-xmark"></i>
                <h3>Không tìm thấy đơn hàng</h3>
                <p>Đơn hàng không tồn tại hoặc không thuộc tài khoản của bạn.</p>
                <a class="btn-ui btn-primary" href="donhang_cuatoi.php">Quay lại danh sách</a>
            </div>
        <?php } else { ?>
            <div class="ui-card">
                <div class="page-head" style="margin-bottom:18px;">
                    <div>
                        <h2 style="margin:0 0 6px; font-size:22px;">Đơn hàng #<?php echo (int)$order["ID_DonHang"]; ?></h2>
                        <p>Ngày đặt: <?php echo e($order["NgayDat"]); ?> · Tổng tiền: <strong style="color:#ed5425;"><?php echo tien($order["TongTien"]); ?></strong></p>
                    </div>
                    <div class="page-head-actions" style="align-items:center;">
                        <span class="status-badge <?php echo e(lopTrangThaiDon($order["TrangThai"])); ?>">
                            <?php echo e($order["TrangThai"]); ?>
                        </span>
                        <?php if ((string)$order["TrangThai"] === "Chờ xử lý") { ?>
                            <form method="post" onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn hàng này?')">
                                <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                                <input type="hidden" name="action" value="cancel_order">
                                <input type="hidden" name="order_id" value="<?php echo (int)$order["ID_DonHang"]; ?>">
                                <button type="submit" class="btn-ui btn-danger btn-sm">
                                    <i class="fa-solid fa-xmark"></i> Hủy đơn hàng
                                </button>
                            </form>
                        <?php } ?>
                    </div>
                </div>

                <?php if (!empty($order["DiaChiGiaoHang"])) { ?>
                    <div class="alert-ui alert-info" style="margin-bottom:18px;">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>
                            <strong>Người nhận:</strong> <?php echo e($order["HoTen"] ?? ""); ?> · <?php echo e($order["SoDienThoai"] ?? ""); ?><br>
                            <strong>Địa chỉ:</strong> <?php echo e($order["DiaChiGiaoHang"]); ?>
                        </span>
                    </div>
                <?php } ?>

                <div class="table-wrap">
                    <table class="modern-table">
                        <thead>
                            <tr><th>Sản phẩm</th><th>Quy cách</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th></tr>
                        </thead>
                        <tbody>
                        <?php while ($line = mysqli_fetch_assoc($details)) { ?>
                            <tr>
                                <td><strong><?php echo e($line["TenSanPham"]); ?></strong></td>
                                <td><?php echo e($line["KichThuoc"]); ?></td>
                                <td><?php echo tien($line["Gia"]); ?></td>
                                <td><?php echo (int)$line["SoLuong"]; ?></td>
                                <td><strong><?php echo tien($line["ThanhTien"]); ?></strong></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="ui-card">
                <h3 class="ui-card-title"><i class="fa-solid fa-clock-rotate-left"></i> Lịch sử trạng thái</h3>
                <ul class="timeline-list">
                    <?php while ($entry = mysqli_fetch_assoc($history)) { ?>
                        <li>
                            <small><?php echo e($entry["NgayCapNhat"]); ?></small>
                            <strong><?php echo e($entry["TrangThai"]); ?></strong>
                            <?php if ($entry["GhiChu"]) { ?> — <?php echo e($entry["GhiChu"]); ?><?php } ?>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="ui-card">
            <?php if (mysqli_num_rows($orders) > 0) { ?>
                <div class="table-wrap">
                    <table class="modern-table">
                        <thead>
                            <tr><th>Mã đơn</th><th>Ngày đặt</th><th>Tổng tiền</th><th>Trạng thái</th><th>Thao tác</th></tr>
                        </thead>
                        <tbody>
                        <?php while ($row = mysqli_fetch_assoc($orders)) { ?>
                            <tr>
                                <td><strong>#<?php echo (int)$row["ID_DonHang"]; ?></strong></td>
                                <td><?php echo e($row["NgayDat"]); ?></td>
                                <td><strong><?php echo tien($row["TongTien"]); ?></strong></td>
                                <td><span class="status-badge <?php echo e(lopTrangThaiDon($row["TrangThai"])); ?>"><?php echo e($row["TrangThai"]); ?></span></td>
                                <td>
                                    <div class="inline-form-row">
                                        <a class="btn-ui btn-secondary btn-sm" href="donhang_cuatoi.php?id=<?php echo (int)$row["ID_DonHang"]; ?>">
                                            <i class="fa-regular fa-eye"></i> Xem chi tiết
                                        </a>
                                        <?php if ((string)$row["TrangThai"] === "Chờ xử lý") { ?>
                                            <form method="post" onsubmit="return confirm('Hủy đơn hàng #<?php echo (int)$row['ID_DonHang']; ?>?')">
                                                <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                                                <input type="hidden" name="action" value="cancel_order">
                                                <input type="hidden" name="order_id" value="<?php echo (int)$row["ID_DonHang"]; ?>">
                                                <button type="submit" class="btn-ui btn-danger btn-sm">Hủy đơn</button>
                                            </form>
                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <div class="empty-state">
                    <i class="fa-solid fa-receipt"></i>
                    <h3>Bạn chưa có đơn hàng nào</h3>
                    <p>Hãy đặt đơn đầu tiên để theo dõi lịch sử mua hàng tại đây.</p>
                    <a class="btn-ui btn-primary" href="index.php">Mua sắm ngay</a>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</main>

<?php
if (isset($detailStmt)) {
    mysqli_stmt_close($detailStmt);
}
if (isset($historyStmt)) {
    mysqli_stmt_close($historyStmt);
}
mysqli_stmt_close($stmt);
require_once __DIR__ . "/components/footer.php";
?>
