<?php
require_once __DIR__ . "/config/connect.php";
batDangNhap();

$message = "";
$messageOk = false;
$maND = (int)$_SESSION["MaND"];
$stmt = mysqli_prepare($conn, "SELECT HoTen, MatKhau FROM NguoiDung WHERE MaND = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $maND);
mysqli_stmt_execute($stmt);
$account = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$account) {
    http_response_code(404);
    exit("Không tìm thấy tài khoản.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfHopLe($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        exit("Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.");
    }

    if (($_POST["action"] ?? "") === "profile") {
        $name = trim($_POST["hoten"] ?? "");
        if ($name === "" || mb_strlen($name, "UTF-8") > 100) {
            $message = "Vui lòng nhập họ tên hợp lệ.";
        } else {
            $update = mysqli_prepare($conn, "UPDATE NguoiDung SET HoTen = ? WHERE MaND = ?");
            mysqli_stmt_bind_param($update, "si", $name, $maND);
            if (mysqli_stmt_execute($update)) {
                $_SESSION["HoTen"] = $name;
                $account["HoTen"] = $name;
                $messageOk = true;
                $message = "Đã cập nhật thông tin tài khoản.";
            } else {
                error_log("Lỗi cập nhật thông tin tài khoản: " . mysqli_stmt_error($update));
                $message = "Không thể cập nhật thông tin.";
            }
            mysqli_stmt_close($update);
        }
    } elseif (($_POST["action"] ?? "") === "password") {
        $current = $_POST["matkhau_hien_tai"] ?? "";
        $newPassword = $_POST["matkhau_moi"] ?? "";
        $confirm = $_POST["xac_nhan"] ?? "";
        $validCurrent = password_verify($current, (string)$account["MatKhau"])
            || hash_equals((string)$account["MatKhau"], (string)$current);

        if (!$validCurrent) {
            $message = "Mật khẩu hiện tại không chính xác.";
        } elseif (strlen($newPassword) < 8) {
            $message = "Mật khẩu mới cần ít nhất 8 ký tự.";
        } elseif ($newPassword !== $confirm) {
            $message = "Mật khẩu xác nhận không khớp.";
        } else {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $update = mysqli_prepare($conn, "UPDATE NguoiDung SET MatKhau = ? WHERE MaND = ?");
            mysqli_stmt_bind_param($update, "si", $hash, $maND);
            if (mysqli_stmt_execute($update)) {
                $account["MatKhau"] = $hash;
                $messageOk = true;
                $message = "Đã đổi mật khẩu thành công.";
            } else {
                error_log("Lỗi đổi mật khẩu: " . mysqli_stmt_error($update));
                $message = "Không thể đổi mật khẩu.";
            }
            mysqli_stmt_close($update);
        }
    }
}

$csrf = csrfToken();
$tieuDe = "Thông tin tài khoản - Cửa hàng Snack";
require_once __DIR__ . "/components/header.php";
?>

<main class="subpage-narrow">
    <div class="page-head">
        <div>
            <h1>Thông tin tài khoản</h1>
            <p>Quản lý thông tin cá nhân và bảo mật mật khẩu của bạn</p>
        </div>
        <div class="page-head-actions">
            <a class="btn-ui btn-secondary" href="diachi.php"><i class="fa-solid fa-location-dot"></i> Sổ địa chỉ</a>
            <a class="btn-ui btn-outline" href="index.php"><i class="fa-solid fa-arrow-left"></i> Cửa hàng</a>
        </div>
    </div>

    <?php if ($message !== "") { ?>
        <div class="alert-ui <?php echo $messageOk ? "alert-success" : "alert-error"; ?>">
            <i class="fa-solid <?php echo $messageOk ? "fa-circle-check" : "fa-circle-exclamation"; ?>"></i>
            <span><?php echo e($message); ?></span>
        </div>
    <?php } ?>

    <div class="ui-grid-2">
        <section class="ui-card">
            <h2 class="ui-card-title"><i class="fa-regular fa-id-card"></i> Hồ sơ cá nhân</h2>
            <div class="alert-ui alert-info">
                <i class="fa-solid fa-envelope"></i>
                <span>Email tài khoản: <strong><?php echo e($_SESSION["Email"]); ?></strong></span>
            </div>

            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                <input type="hidden" name="action" value="profile">

                <div class="ui-field">
                    <label for="profile-name">Họ và tên</label>
                    <input id="profile-name" class="ui-input" name="hoten" required maxlength="100" value="<?php echo e($account["HoTen"] ?? ""); ?>">
                </div>

                <button type="submit" class="btn-ui btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Lưu thông tin
                </button>
            </form>
        </section>

        <section class="ui-card">
            <h2 class="ui-card-title"><i class="fa-solid fa-lock"></i> Đổi mật khẩu</h2>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                <input type="hidden" name="action" value="password">

                <div class="ui-field">
                    <label for="pw-current">Mật khẩu hiện tại</label>
                    <input id="pw-current" class="ui-input" type="password" name="matkhau_hien_tai" required>
                </div>

                <div class="ui-field">
                    <label for="pw-new">Mật khẩu mới (ít nhất 8 ký tự)</label>
                    <input id="pw-new" class="ui-input" type="password" name="matkhau_moi" minlength="8" required>
                </div>

                <div class="ui-field">
                    <label for="pw-confirm">Xác nhận mật khẩu mới</label>
                    <input id="pw-confirm" class="ui-input" type="password" name="xac_nhan" minlength="8" required>
                </div>

                <button type="submit" class="btn-ui btn-secondary">
                    <i class="fa-solid fa-key"></i> Đổi mật khẩu
                </button>
            </form>
        </section>
    </div>
</main>

<?php require_once __DIR__ . "/components/footer.php"; ?>
