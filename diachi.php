<?php
require_once __DIR__ . "/config/connect.php";
batDangNhap();

$email = $_SESSION["Email"];
$message = "";
$messageOk = false;
$editId = (int)($_GET["sua"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfHopLe($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        exit("Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.");
    }

    $action = $_POST["action"] ?? "";
    $id = (int)($_POST["id"] ?? 0);
    if ($action === "delete" && $id > 0) {
        $stmt = mysqli_prepare($conn, "DELETE FROM DiaChiNguoiDung WHERE ID_diachi = ? AND Email_ND = ?");
        mysqli_stmt_bind_param($stmt, "is", $id, $email);
        mysqli_stmt_execute($stmt);
        $deleted = mysqli_stmt_affected_rows($stmt) > 0;
        $messageOk = $deleted;
        $message = $deleted ? "Đã xóa địa chỉ." : "Không tìm thấy địa chỉ.";
        mysqli_stmt_close($stmt);
    } elseif ($action === "save") {
        $name = trim($_POST["hoten"] ?? "");
        $phone = trim($_POST["sdt"] ?? "");
        $address = trim($_POST["diachi"] ?? "");
        if ($name === "" || $address === "" || !preg_match('/^[0-9+().\-\s]{8,20}$/', $phone)) {
            $message = "Vui lòng nhập tên, địa chỉ và số điện thoại hợp lệ.";
        } elseif ($id > 0) {
            $stmt = mysqli_prepare($conn, "UPDATE DiaChiNguoiDung SET HoTen = ?, DienThoai = ?, DiaChi = ? WHERE ID_diachi = ? AND Email_ND = ?");
            mysqli_stmt_bind_param($stmt, "sssis", $name, $phone, $address, $id, $email);
            if (mysqli_stmt_execute($stmt)) {
                $messageOk = true;
                $message = "Đã cập nhật địa chỉ.";
            } else {
                error_log("Lỗi cập nhật địa chỉ: " . mysqli_stmt_error($stmt));
                $message = "Không thể cập nhật địa chỉ.";
            }
            mysqli_stmt_close($stmt);
            $editId = 0;
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO DiaChiNguoiDung (Email_ND, HoTen, DienThoai, DiaChi) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssss", $email, $name, $phone, $address);
            if (mysqli_stmt_execute($stmt)) {
                $messageOk = true;
                $message = "Đã thêm địa chỉ mới.";
            } else {
                error_log("Lỗi thêm địa chỉ: " . mysqli_stmt_error($stmt));
                $message = "Không thể thêm địa chỉ.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

$editing = null;
if ($editId > 0) {
    $stmt = mysqli_prepare($conn, "SELECT ID_diachi, HoTen, DienThoai, DiaChi FROM DiaChiNguoiDung WHERE ID_diachi = ? AND Email_ND = ?");
    mysqli_stmt_bind_param($stmt, "is", $editId, $email);
    mysqli_stmt_execute($stmt);
    $editing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}
$stmt = mysqli_prepare($conn, "SELECT ID_diachi, HoTen, DienThoai, DiaChi, NgayTao FROM DiaChiNguoiDung WHERE Email_ND = ? ORDER BY ID_diachi DESC");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$addresses = mysqli_stmt_get_result($stmt);
$csrf = csrfToken();

$tieuDe = "Địa chỉ giao hàng - Cửa hàng Snack";
require_once __DIR__ . "/components/header.php";
?>

<main class="subpage-narrow">
    <div class="page-head">
        <div>
            <h1>Địa chỉ giao hàng</h1>
            <p>Quản lý sổ địa chỉ để điền nhanh khi đặt hàng</p>
        </div>
        <div class="page-head-actions">
            <a class="btn-ui btn-outline" href="themthongtin.php"><i class="fa-regular fa-id-card"></i> Tài khoản</a>
            <a class="btn-ui btn-primary" href="index.php"><i class="fa-solid fa-store"></i> Về cửa hàng</a>
        </div>
    </div>

    <?php if ($message !== "") { ?>
        <div class="alert-ui <?php echo $messageOk ? "alert-success" : "alert-error"; ?>">
            <i class="fa-solid <?php echo $messageOk ? "fa-circle-check" : "fa-circle-exclamation"; ?>"></i>
            <span><?php echo e($message); ?></span>
        </div>
    <?php } ?>

    <section class="ui-card">
        <h2 class="ui-card-title">
            <i class="fa-solid <?php echo $editing ? "fa-pen-to-square" : "fa-location-dot"; ?>"></i>
            <?php echo $editing ? "Cập nhật địa chỉ" : "Thêm địa chỉ mới"; ?>
        </h2>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?php echo (int)($editing["ID_diachi"] ?? 0); ?>">

            <div class="form-grid-2">
                <div class="ui-field">
                    <label for="addr-name">Họ tên người nhận</label>
                    <input id="addr-name" class="ui-input" name="hoten" maxlength="100" required value="<?php echo e($editing["HoTen"] ?? $_SESSION["HoTen"] ?? ""); ?>">
                </div>
                <div class="ui-field">
                    <label for="addr-phone">Số điện thoại</label>
                    <input id="addr-phone" class="ui-input" name="sdt" type="tel" maxlength="20" required value="<?php echo e($editing["DienThoai"] ?? ""); ?>">
                </div>
            </div>

            <div class="ui-field">
                <label for="addr-detail">Địa chỉ chi tiết</label>
                <input id="addr-detail" class="ui-input" name="diachi" maxlength="255" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành..." required value="<?php echo e($editing["DiaChi"] ?? ""); ?>">
            </div>

            <div class="page-head-actions">
                <button type="submit" class="btn-ui btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> <?php echo $editing ? "Lưu thay đổi" : "Thêm địa chỉ"; ?>
                </button>
                <?php if ($editing) { ?>
                    <a class="btn-ui btn-outline" href="diachi.php">Hủy chỉnh sửa</a>
                <?php } ?>
            </div>
        </form>
    </section>

    <section class="ui-card">
        <h2 class="ui-card-title"><i class="fa-solid fa-address-book"></i> Sổ địa chỉ đã lưu</h2>
        <?php if (mysqli_num_rows($addresses) > 0) { ?>
            <div class="table-wrap">
                <table class="modern-table">
                    <thead>
                        <tr><th>Họ tên</th><th>Số điện thoại</th><th>Địa chỉ</th><th>Thao tác</th></tr>
                    </thead>
                    <tbody>
                    <?php while ($address = mysqli_fetch_assoc($addresses)) { ?>
                        <tr>
                            <td><strong><?php echo e($address["HoTen"]); ?></strong></td>
                            <td><?php echo e($address["DienThoai"]); ?></td>
                            <td><?php echo e($address["DiaChi"]); ?></td>
                            <td>
                                <div class="inline-form-row">
                                    <a class="btn-ui btn-secondary btn-sm" href="diachi.php?sua=<?php echo (int)$address["ID_diachi"]; ?>">
                                        <i class="fa-solid fa-pen"></i> Sửa
                                    </a>
                                    <form method="post" onsubmit="return confirm('Xóa địa chỉ này?')">
                                        <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo (int)$address["ID_diachi"]; ?>">
                                        <button class="btn-ui btn-danger btn-sm" type="submit">
                                            <i class="fa-solid fa-trash-can"></i> Xóa
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <div class="empty-state" style="padding:28px 16px;">
                <i class="fa-solid fa-map-location-dot"></i>
                <h3>Chưa có địa chỉ nào</h3>
                <p>Hãy thêm địa chỉ nhận hàng ở biểu mẫu phía trên.</p>
            </div>
        <?php } ?>
    </section>
</main>

<?php
mysqli_stmt_close($stmt);
require_once __DIR__ . "/components/footer.php";
?>
