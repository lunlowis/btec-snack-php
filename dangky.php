<?php
require_once __DIR__ . "/config/connect.php";

if (daDangNhap()) {
    header("Location: index.php");
    exit;
}

$thongbao = "";
$thanhCong = false;
$csrf = csrfToken();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfHopLe($_POST["csrf_token"] ?? null)) {
        $thongbao = "Phiên làm việc không hợp lệ. Vui lòng tải lại trang và thử lại.";
    } else {
        $hoTen = trim($_POST["hoten"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $matkhau = $_POST["matkhau"] ?? "";
        $nhapLai = $_POST["nhap_lai"] ?? "";

        if ($hoTen === "" || mb_strlen($hoTen, "UTF-8") > 100) {
            $thongbao = "Vui lòng nhập họ và tên hợp lệ.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $thongbao = "Email không hợp lệ.";
        } elseif (strlen($matkhau) < 6) {
            $thongbao = "Mật khẩu phải có ít nhất 6 ký tự.";
        } elseif ($matkhau !== $nhapLai) {
            $thongbao = "Mật khẩu nhập lại không khớp.";
        } else {
            $check = mysqli_prepare($conn, "SELECT MaND FROM NguoiDung WHERE Email = ? LIMIT 1");
            mysqli_stmt_bind_param($check, "s", $email);
            mysqli_stmt_execute($check);
            $daTonTai = mysqli_num_rows(mysqli_stmt_get_result($check)) > 0;
            mysqli_stmt_close($check);

            if ($daTonTai) {
                $thongbao = "Email này đã được đăng ký.";
            } else {
                $hash = password_hash($matkhau, PASSWORD_DEFAULT);
                // MaQuyen = 2 là Khách hàng theo bảng PhanQuyen hiện tại.
                $insert = mysqli_prepare($conn, "INSERT INTO NguoiDung (HoTen, Email, MatKhau, MaQuyen, TrangThai) VALUES (?, ?, ?, 2, 1)");
                mysqli_stmt_bind_param($insert, "sss", $hoTen, $email, $hash);
                if (mysqli_stmt_execute($insert)) {
                    $thanhCong = true;
                    $thongbao = "Đăng ký thành công. Bạn có thể đăng nhập ngay bây giờ.";
                } else {
                    error_log("Lỗi đăng ký: " . mysqli_stmt_error($insert));
                    $thongbao = "Không thể tạo tài khoản. Vui lòng thử lại.";
                }
                mysqli_stmt_close($insert);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký - Cửa hàng Snack</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=20261206-ui">
</head>
<body>
    <main class="auth-shell">
        <div class="auth-card">
            <div class="auth-brand">
                <div class="auth-brand-badge"><i class="fa-solid fa-user-plus"></i></div>
                <h2>Tạo tài khoản BTEC</h2>
                <p>Đăng ký để đặt hàng nhanh chóng và theo dõi đơn của bạn</p>
            </div>

            <?php if ($thongbao !== "") { ?>
                <div class="alert-ui <?php echo $thanhCong ? "alert-success" : "alert-error"; ?>">
                    <i class="fa-solid <?php echo $thanhCong ? "fa-circle-check" : "fa-circle-exclamation"; ?>"></i>
                    <span><?php echo e($thongbao); ?></span>
                </div>
            <?php } ?>

            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">

                <div class="ui-field">
                    <label for="reg-name">Họ và tên</label>
                    <input
                        id="reg-name"
                        class="ui-input"
                        type="text"
                        name="hoten"
                        maxlength="100"
                        placeholder="Nguyễn Văn A"
                        required
                        value="<?php echo $thanhCong ? "" : e($_POST["hoten"] ?? ""); ?>"
                    >
                </div>

                <div class="ui-field">
                    <label for="reg-email">Email</label>
                    <input
                        id="reg-email"
                        class="ui-input"
                        type="email"
                        name="email"
                        placeholder="you@example.com"
                        required
                        value="<?php echo $thanhCong ? "" : e($_POST["email"] ?? ""); ?>"
                    >
                </div>

                <div class="ui-field">
                    <label for="reg-pass">Mật khẩu (ít nhất 6 ký tự)</label>
                    <input
                        id="reg-pass"
                        class="ui-input"
                        type="password"
                        name="matkhau"
                        placeholder="Tối thiểu 6 ký tự"
                        required
                        minlength="6"
                    >
                </div>

                <div class="ui-field">
                    <label for="reg-confirm">Nhập lại mật khẩu</label>
                    <input
                        id="reg-confirm"
                        class="ui-input"
                        type="password"
                        name="nhap_lai"
                        placeholder="Nhập lại mật khẩu"
                        required
                        minlength="6"
                    >
                </div>

                <button type="submit" class="btn-ui btn-primary auth-submit">
                    <i class="fa-solid fa-sparkles"></i> Tạo tài khoản
                </button>
            </form>

            <div class="auth-foot">
                Đã có tài khoản? <a href="dangnhap.php">Đăng nhập</a>
                <br>
                <a href="index.php"><i class="fa-solid fa-arrow-left"></i> Quay lại cửa hàng</a>
            </div>
        </div>
    </main>
</body>
</html>
