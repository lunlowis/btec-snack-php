<?php
require_once __DIR__ . "/../config/connect.php";
batQuyen("orders.manage");

$statuses = ["Chờ xử lý", "Đã duyệt", "Đang xử lý", "Đang giao", "Hoàn thành", "Đã hủy"];
$statusTransitions = [
    "Chờ xử lý" => ["Đã duyệt", "Đang xử lý", "Đã hủy"],
    "Đã duyệt" => ["Đang xử lý", "Đang giao", "Đã hủy"],
    "Đang xử lý" => ["Đang giao", "Đã hủy"],
    "Đang giao" => ["Hoàn thành"],
    "Hoàn thành" => [],
    "Đã hủy" => []
];
$message = "";
$messageOk = false;
$csrf = csrfToken();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfHopLe($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        exit("Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.");
    }

    $orderId = (int)($_POST["order_id"] ?? 0);
    $newStatus = $_POST["trangthai"] ?? "";
    if ($orderId <= 0 || !in_array($newStatus, $statuses, true)) {
        $message = "Thông tin cập nhật đơn hàng không hợp lệ.";
    } else {
        mysqli_begin_transaction($conn);
        try {
            $find = mysqli_prepare($conn, "SELECT TrangThai, TonKhoDaTru FROM DonHang WHERE ID_DonHang = ? FOR UPDATE");
            mysqli_stmt_bind_param($find, "i", $orderId);
            mysqli_stmt_execute($find);
            $order = mysqli_fetch_assoc(mysqli_stmt_get_result($find));
            mysqli_stmt_close($find);
            if (!$order) {
                throw new RuntimeException("Không tìm thấy đơn hàng.");
            }

            $oldStatus = (string)$order["TrangThai"];
            $allowedTransitions = $statusTransitions[$oldStatus] ?? [];
            if ($oldStatus !== $newStatus && !in_array($newStatus, $allowedTransitions, true)) {
                throw new RuntimeException("Trạng thái đơn hàng không thể chuyển theo quy trình.");
            }
            if ($oldStatus !== $newStatus) {
                if ($newStatus === "Đã hủy" && (int)$order["TonKhoDaTru"] === 1) {
                    $details = mysqli_prepare($conn, "SELECT ID_SanPham, SoLuong FROM ChiTietDonHang WHERE ID_DonHang = ?");
                    mysqli_stmt_bind_param($details, "i", $orderId);
                    mysqli_stmt_execute($details);
                    $lines = mysqli_stmt_get_result($details);
                    $stock = mysqli_prepare($conn, "UPDATE sanpham SET soluong = soluong + ? WHERE ID_sanpham = ?");
                    while ($line = mysqli_fetch_assoc($lines)) {
                        if ($line["ID_SanPham"] !== null) {
                            $qty = (int)$line["SoLuong"];
                            $productId = (int)$line["ID_SanPham"];
                            mysqli_stmt_bind_param($stock, "ii", $qty, $productId);
                            mysqli_stmt_execute($stock);
                        }
                    }
                    mysqli_stmt_close($stock);
                    mysqli_stmt_close($details);
                }

                $updateSql = $newStatus === "Đã hủy"
                    ? "UPDATE DonHang SET TrangThai = ?, TonKhoDaTru = 0 WHERE ID_DonHang = ?"
                    : "UPDATE DonHang SET TrangThai = ? WHERE ID_DonHang = ?";
                $update = mysqli_prepare($conn, $updateSql);
                mysqli_stmt_bind_param($update, "si", $newStatus, $orderId);
                if (!mysqli_stmt_execute($update)) {
                    throw new RuntimeException("Không cập nhật được đơn hàng.");
                }
                mysqli_stmt_close($update);

                $history = mysqli_prepare($conn, "INSERT INTO LichSuDonHang (ID_DonHang, TrangThai, GhiChu, MaND) VALUES (?, ?, ?, ?)");
                $note = "Cập nhật trạng thái từ " . $oldStatus . " sang " . $newStatus;
                $actor = (int)$_SESSION["MaND"];
                mysqli_stmt_bind_param($history, "issi", $orderId, $newStatus, $note, $actor);
                mysqli_stmt_execute($history);
                mysqli_stmt_close($history);
            }

            mysqli_commit($conn);
            $messageOk = true;
            $message = "Đã cập nhật trạng thái đơn hàng #" . $orderId . ".";
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $message = $e->getMessage();
        }
    }
}

$filter = $_GET["trangthai"] ?? "";
if ($filter !== "" && !in_array($filter, $statuses, true)) {
    $filter = "";
}
$stmt = mysqli_prepare(
    $conn,
    "SELECT ID_DonHang, Email, HoTen, SoDienThoai, DiaChiGiaoHang, NgayDat, TongTien, TrangThai
     FROM DonHang WHERE (? = '' OR TrangThai = ?) ORDER BY NgayDat DESC, ID_DonHang DESC"
);
mysqli_stmt_bind_param($stmt, "ss", $filter, $filter);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);

$adminPageTitle = "Quản lý đơn hàng - Admin";
require_once __DIR__ . "/_nav.php";
?>

<main class="ui-card">
    <div class="page-head">
        <div>
            <h1>Quản lý đơn hàng</h1>
            <p>Theo dõi, lọc trạng thái và cập nhật tiến độ giao hàng</p>
        </div>
    </div>

    <?php if ($message !== "") { ?>
        <div class="alert-ui <?php echo $messageOk ? "alert-success" : "alert-error"; ?>">
            <i class="fa-solid <?php echo $messageOk ? "fa-circle-check" : "fa-circle-exclamation"; ?>"></i>
            <span><?php echo e($message); ?></span>
        </div>
    <?php } ?>

    <form method="get" class="admin-filter-bar">
        <select class="ui-select" name="trangthai" aria-label="Lọc trạng thái">
            <option value="">Tất cả trạng thái</option>
            <?php foreach ($statuses as $status) { ?>
                <option value="<?php echo e($status); ?>" <?php echo $filter === $status ? "selected" : ""; ?>><?php echo e($status); ?></option>
            <?php } ?>
        </select>
        <button type="submit" class="btn-ui btn-secondary"><i class="fa-solid fa-filter"></i> Lọc</button>
        <?php if ($filter !== "") { ?>
            <a class="btn-ui btn-outline" href="donhang.php">Tất cả</a>
        <?php } ?>
    </form>

    <?php
    $detailId = (int)($_GET["id"] ?? 0);
    if ($detailId > 0) {
        $orderCheck = mysqli_prepare($conn, "SELECT ID_DonHang, TrangThai FROM DonHang WHERE ID_DonHang = ?");
        mysqli_stmt_bind_param($orderCheck, "i", $detailId);
        mysqli_stmt_execute($orderCheck);
        $detailOrder = mysqli_fetch_assoc(mysqli_stmt_get_result($orderCheck));
        mysqli_stmt_close($orderCheck);
    ?>
        <section class="order-detail-section" aria-label="Chi tiết đơn hàng">
            <?php if (!$detailOrder) { ?>
                <div class="alert-ui alert-error" style="margin-bottom:0;">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>Không tìm thấy đơn hàng #<?php echo $detailId; ?>.</span>
                </div>
            <?php } else {
                $detailStmt = mysqli_prepare($conn, "SELECT TenSanPham, KichThuoc, Gia, SoLuong, ThanhTien FROM ChiTietDonHang WHERE ID_DonHang = ?");
                mysqli_stmt_bind_param($detailStmt, "i", $detailId);
                mysqli_stmt_execute($detailStmt);
                $details = mysqli_stmt_get_result($detailStmt);
            ?>
                <div class="page-head" style="margin-bottom:16px;">
                    <div>
                        <h2 class="ui-card-title" id="order-detail-title" style="margin-bottom:8px; padding-bottom:0; border:0;">
                            <i class="fa-solid fa-box-open"></i> Chi tiết đơn hàng #<?php echo $detailId; ?>
                        </h2>
                        <span class="status-badge <?php echo e(lopTrangThaiDon($detailOrder["TrangThai"])); ?>"><?php echo e($detailOrder["TrangThai"]); ?></span>
                    </div>
                    <a class="btn-ui btn-outline btn-sm" href="donhang.php<?php echo $filter !== "" ? "?trangthai=" . urlencode($filter) : ""; ?>#order-list">
                        <i class="fa-solid fa-xmark"></i> Đóng
                    </a>
                </div>
                <?php if (mysqli_num_rows($details) === 0) { ?>
                    <div class="alert-ui alert-info" style="margin-bottom:0;">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Đơn hàng này chưa có thông tin sản phẩm chi tiết.</span>
                    </div>
                <?php } else { ?>
                    <div class="table-wrap">
                        <table class="modern-table">
                            <thead><tr><th>Sản phẩm</th><th>Quy cách</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th></tr></thead>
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
                <?php } ?>
                <?php mysqli_stmt_close($detailStmt); ?>

                <?php
                $historyStmt = mysqli_prepare($conn, "SELECT h.TrangThai, h.GhiChu, h.NgayCapNhat, n.HoTen FROM LichSuDonHang h LEFT JOIN NguoiDung n ON n.MaND = h.MaND WHERE h.ID_DonHang = ? ORDER BY h.NgayCapNhat DESC, h.ID_LichSu DESC");
                mysqli_stmt_bind_param($historyStmt, "i", $detailId);
                mysqli_stmt_execute($historyStmt);
                $historyRows = mysqli_stmt_get_result($historyStmt);
                ?>
                <h3 class="ui-card-title" style="margin-top:20px;"><i class="fa-solid fa-clock-rotate-left"></i> Lịch sử trạng thái</h3>
                <ul class="timeline-list">
                    <?php while ($history = mysqli_fetch_assoc($historyRows)) { ?>
                        <li>
                            <small><?php echo e($history["NgayCapNhat"]); ?> · Bởi: <?php echo e($history["HoTen"] ?? "Khách hàng"); ?></small>
                            <strong><?php echo e($history["TrangThai"]); ?></strong> — <?php echo e($history["GhiChu"]); ?>
                        </li>
                    <?php } ?>
                </ul>
                <?php mysqli_stmt_close($historyStmt); ?>
            <?php } ?>
        </section>
    <?php } ?>

    <div class="table-wrap" id="order-list">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>Mã</th>
                    <th>Ngày đặt</th>
                    <th>Khách hàng</th>
                    <th>Liên hệ</th>
                    <th>Địa chỉ</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Cập nhật</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($order = mysqli_fetch_assoc($orders)) {
                $nextList = array_unique(array_merge([$order["TrangThai"]], $statusTransitions[$order["TrangThai"]] ?? []));
                $isFinal = count($statusTransitions[$order["TrangThai"]] ?? []) === 0;
            ?>
                <tr>
                    <td><a class="btn-ui btn-outline btn-sm" href="donhang.php?id=<?php echo (int)$order["ID_DonHang"]; ?>#order-detail-title" aria-label="Xem chi tiết đơn hàng #<?php echo (int)$order["ID_DonHang"]; ?>" title="Xem sản phẩm trong đơn hàng"><i class="fa-solid fa-eye"></i> #<?php echo (int)$order["ID_DonHang"]; ?></a></td>
                    <td><?php echo e($order["NgayDat"]); ?></td>
                    <td><strong><?php echo e($order["HoTen"] ?? ""); ?></strong><br><small style="color:#7c6f67;"><?php echo e($order["Email"]); ?></small></td>
                    <td><?php echo e($order["SoDienThoai"] ?? ""); ?></td>
                    <td><?php echo e($order["DiaChiGiaoHang"] ?? ""); ?></td>
                    <td><strong><?php echo tien($order["TongTien"]); ?></strong></td>
                    <td><span class="status-badge <?php echo e(lopTrangThaiDon($order["TrangThai"])); ?>"><?php echo e($order["TrangThai"]); ?></span></td>
                    <td>
                        <form method="post" class="inline-form-row">
                            <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                            <input type="hidden" name="order_id" value="<?php echo (int)$order["ID_DonHang"]; ?>">
                            <select class="ui-select" name="trangthai" <?php echo $isFinal ? "disabled" : ""; ?>>
                                <?php foreach ($nextList as $status) { ?>
                                    <option value="<?php echo e($status); ?>" <?php echo $order["TrangThai"] === $status ? "selected" : ""; ?>><?php echo e($status); ?></option>
                                <?php } ?>
                            </select>
                            <button type="submit" class="btn-ui btn-primary btn-sm" <?php echo $isFinal ? "disabled" : ""; ?>>Lưu</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</main>

</div>
</body>
</html>
<?php mysqli_stmt_close($stmt); ?>
