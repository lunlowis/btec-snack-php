<?php
require_once __DIR__ . "/config/connect.php";

// Nếu đã đăng nhập thì chuyển trang
if (daDangNhap()) {
    header("Location: " . ((laAdmin() || laNhanVien()) ? "admin/sanpham.php" : "index.php"));
    exit;
}

$thongbao = "";
$csrf = csrfToken();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfHopLe($_POST["csrf_token"] ?? null)) {
        $thongbao = "Phiên làm việc không hợp lệ. Vui lòng tải lại trang và thử lại.";
    } else {
        $email = trim($_POST["email"] ?? "");
        $matkhau = $_POST["matkhau"] ?? "";

        $sql = "SELECT nd.MaND, nd.HoTen, nd.Email, nd.MatKhau,
                       nd.MaQuyen, nd.TrangThai, pq.TenQuyen
                FROM NguoiDung nd
                LEFT JOIN PhanQuyen pq
                ON nd.MaQuyen = pq.MaQuyen
                WHERE nd.Email = ?
                LIMIT 1";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            error_log("Lỗi truy vấn đăng nhập: " . mysqli_error($conn));
            $thongbao = "Hệ thống đang bận. Vui lòng thử lại sau.";
        } else {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $tk = mysqli_fetch_assoc($result);

            mysqli_stmt_close($stmt);

            if ($tk && (int)$tk["TrangThai"] === 1) {
                $matkhauDung = password_verify(
                    $matkhau,
                    (string)$tk["MatKhau"]
                );

                // Hỗ trợ tài khoản cũ lưu mật khẩu dạng chữ thường
                if (
                    !$matkhauDung &&
                    hash_equals((string)$tk["MatKhau"], (string)$matkhau)
                ) {
                    $matkhauDung = true;

                    $hashMoi = password_hash(
                        $matkhau,
                        PASSWORD_DEFAULT
                    );

                    $up = mysqli_prepare(
                        $conn,
                        "UPDATE NguoiDung SET MatKhau = ? WHERE MaND = ?"
                    );
                    if ($up) {
                        mysqli_stmt_bind_param($up, "si", $hashMoi, $tk["MaND"]);
                        mysqli_stmt_execute($up);
                        mysqli_stmt_close($up);
                    }
                }

                if ($matkhauDung) {
                    session_regenerate_id(true);

                    $_SESSION["LOGIN"] = true;
                    $_SESSION["MaND"] = (int)$tk["MaND"];
                    $_SESSION["Email"] = $tk["Email"];
                    $_SESSION["HoTen"] = $tk["HoTen"] ?: $tk["Email"];
                    $_SESSION["Role"] = (int)$tk["MaQuyen"] === 1
                        ? "admin"
                        : ((int)$tk["MaQuyen"] === 3 ? "staff" : "customer");
                    $_SESSION["RoleName"] = $tk["TenQuyen"] ?? "Khách hàng";
                    $_SESSION["MaQuyen"] = (int)$tk["MaQuyen"];

                    $returnUrl = trim((string)($_GET["returnUrl"] ?? ""));
                    $parsed = $returnUrl !== "" ? parse_url($returnUrl) : false;

                    if (
                        $returnUrl !== "" &&
                        $parsed !== false &&
                        empty($parsed["scheme"]) &&
                        empty($parsed["host"]) &&
                        strpos($returnUrl, "//") !== 0 &&
                        strpos($returnUrl, "\\") !== 0 &&
                        !preg_match('/[\r\n]/', $returnUrl)
                    ) {
                        header("Location: " . $returnUrl);
                    } else {
                        header(
                            "Location: " .
                            ((laAdmin() || laNhanVien()) ? "admin/sanpham.php" : "index.php")
                        );
                    }

                    exit;
                }
            }

            $thongbao = "Email hoặc mật khẩu không chính xác, hoặc tài khoản đã bị khóa.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập - Cửa hàng Snack</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=20261206-ui">
</head>
<body>
    <main class="auth-shell">
        <div class="auth-card">
            <div class="auth-brand">
                <div class="auth-brand-badge"><i class="fa-solid fa-cookie-bite"></i></div>
                <h2>Đăng nhập tài khoản</h2>
                <p>Chào mừng bạn quay lại BTEC Snack Shop</p>
            </div>

            <?php if ($thongbao !== "") { ?>
                <div class="alert-ui alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?php echo e($thongbao); ?></span>
                </div>
            <?php } ?>

            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">

                <div class="ui-field">
                    <label for="login-email">Email</label>
                    <input
                        id="login-email"
                        class="ui-input"
                        type="email"
                        name="email"
                        placeholder="you@example.com"
                        required
                        value="<?php echo e($_POST["email"] ?? ""); ?>"
                    >
                </div>

                <div class="ui-field">
                    <label for="login-pass">Mật khẩu</label>
                    <input
                        id="login-pass"
                        class="ui-input"
                        type="password"
                        name="matkhau"
                        placeholder="Nhập mật khẩu"
                        required
                    >
                </div>

                <button type="submit" class="btn-ui btn-primary auth-submit">
                    <i class="fa-solid fa-right-to-bracket"></i> Đăng nhập
                </button>
            </form>

            <div class="auth-foot">
                Chưa có tài khoản? <a href="dangky.php">Đăng ký ngay</a>
                <br>
                <a href="index.php"><i class="fa-solid fa-arrow-left"></i> Quay lại cửa hàng</a>
            </div>
        </div>
    </main>
</body>
</html>
