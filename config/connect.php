<?php
// Kết nối MySQL bằng MySQLi.
// XAMPP mặc định: máy localhost, tài khoản root, không mật khẩu.
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "cuahang_snack";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Không kết nối được MySQL. Hãy tạo database cuahang_snack rồi import database/cuahang_snack_mysql.sql. Lỗi: " . mysqli_connect_error());
}

// Tiếng Việt không bị lỗi font
mysqli_set_charset($conn, "utf8mb4");

// Session dùng chung cho đăng nhập và giỏ hàng
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// In chữ ra HTML cho an toàn
function e($chuoi)
{
    return htmlspecialchars((string)$chuoi, ENT_QUOTES, "UTF-8");
}

function appUrl($path)
{
    $scriptDirectory = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? "/"));
    if (in_array(basename($scriptDirectory), ["admin", "components"], true)) {
        $scriptDirectory = dirname($scriptDirectory);
    }

    return rtrim($scriptDirectory, "/") . "/" . ltrim($path, "/");
}

function csrfToken()
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

function csrfHopLe($token)
{
    return isset($_SESSION["csrf_token"])
        && is_string($token)
        && hash_equals($_SESSION["csrf_token"], $token);
}

// Định dạng tiền: 15000 -> 15.000 VND
function tien($so)
{
    return number_format((float)$so, 0, ",", ".") . " VND";
}

// Đã đăng nhập hay chưa
function daDangNhap()
{
    return isset($_SESSION["LOGIN"]) && $_SESSION["LOGIN"] == true;
}

// Chưa đăng nhập thì chuyển sang trang đăng nhập
function batDangNhap()
{
    if (!daDangNhap()) {
        $url = urlencode($_SERVER["REQUEST_URI"]);
        header("Location: " . appUrl("dangnhap.php?returnUrl=" . $url));
        exit;
    }

    global $conn;
    $maND = (int)($_SESSION["MaND"] ?? 0);
    $stmt = mysqli_prepare(
        $conn,
        "SELECT nd.MaQuyen, nd.TrangThai, pq.TenQuyen
         FROM NguoiDung nd LEFT JOIN PhanQuyen pq ON pq.MaQuyen = nd.MaQuyen
         WHERE nd.MaND = ? LIMIT 1"
    );
    if (!$stmt) {
        die("Không thể xác thực tài khoản: " . mysqli_error($conn));
    }
    mysqli_stmt_bind_param($stmt, "i", $maND);
    mysqli_stmt_execute($stmt);
    $account = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$account || (int)$account["TrangThai"] !== 1) {
        $_SESSION = [];
        session_regenerate_id(true);
        header("Location: " . appUrl("dangnhap.php"));
        exit;
    }

    $_SESSION["Role"] = (int)$account["MaQuyen"] === 1
        ? "admin"
        : ((int)$account["MaQuyen"] === 3 ? "staff" : "customer");
    $_SESSION["RoleName"] = $account["TenQuyen"] ?? "Khách hàng";
    $_SESSION["MaQuyen"] = (int)$account["MaQuyen"];
}

// Quyền admin lấy từ bảng PhanQuyen, cột TenQuyen
function laAdmin()
{
    return coQuyen("admin");
}

function laNhanVien()
{
    return isset($_SESSION["Role"]) && $_SESSION["Role"] == "staff";
}

function coQuyen($quyen)
{
    if (!daDangNhap()) {
        return false;
    }

    static $maQuyenHienTai = null;
    if ($maQuyenHienTai === null) {
        global $conn;
        $maND = (int)($_SESSION["MaND"] ?? 0);
        $accountStmt = mysqli_prepare(
            $conn,
            "SELECT nd.MaQuyen, nd.TrangThai, pq.TenQuyen
             FROM NguoiDung nd LEFT JOIN PhanQuyen pq ON pq.MaQuyen = nd.MaQuyen
             WHERE nd.MaND = ? LIMIT 1"
        );
        if (!$accountStmt) {
            error_log("Lỗi tải vai trò hiện tại: " . mysqli_error($conn));
            die("Không thể xác thực quyền truy cập.");
        }
        mysqli_stmt_bind_param($accountStmt, "i", $maND);
        if (!mysqli_stmt_execute($accountStmt)) {
            error_log("Lỗi tải vai trò hiện tại: " . mysqli_stmt_error($accountStmt));
            mysqli_stmt_close($accountStmt);
            die("Không thể xác thực quyền truy cập.");
        }
        $account = mysqli_fetch_assoc(mysqli_stmt_get_result($accountStmt));
        mysqli_stmt_close($accountStmt);

        if (!$account || (int)$account["TrangThai"] !== 1) {
            return false;
        }

        $maQuyenHienTai = (int)$account["MaQuyen"];
        $_SESSION["MaQuyen"] = $maQuyenHienTai;
        $_SESSION["Role"] = $maQuyenHienTai === 1
            ? "admin"
            : ($maQuyenHienTai === 3 ? "staff" : "customer");
        $_SESSION["RoleName"] = $account["TenQuyen"] ?? "Khách hàng";
    }

    if ($maQuyenHienTai === 1) {
        return true;
    }

    static $quyenTheoVaiTro = [];
    $maQuyen = $maQuyenHienTai;

    if (!isset($quyenTheoVaiTro[$maQuyen])) {
        global $conn;
        $stmt = mysqli_prepare($conn, "SELECT MaChucNang FROM PhanQuyen_ChucNang WHERE MaQuyen = ?");
        if (!$stmt) {
            error_log("Lỗi tải quyền vai trò: " . mysqli_error($conn));
            die("Không thể tải quyền truy cập. Hãy kiểm tra cơ sở dữ liệu.");
        }

        mysqli_stmt_bind_param($stmt, "i", $maQuyen);
        if (!mysqli_stmt_execute($stmt)) {
            error_log("Lỗi tải quyền vai trò: " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            die("Không thể tải quyền truy cập. Hãy thử lại sau.");
        }

        $quyenTheoVaiTro[$maQuyen] = [];
        $result = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($result)) {
            $quyenTheoVaiTro[$maQuyen][] = (string)$row["MaChucNang"];
        }
        mysqli_stmt_close($stmt);
    }

    return in_array($quyen, $quyenTheoVaiTro[$maQuyen], true);
}

function batQuyen($quyen)
{
    batDangNhap();
    if (!coQuyen($quyen)) {
        http_response_code(403);
        exit("Bạn không có quyền truy cập chức năng này.");
    }
}

function batAdmin()
{
    batQuyen("admin");
}

// Lấy giá theo khối lượng. Giống câu CASE trong GioHang.aspx.cs
function layGia($sanpham, $kichthuoc)
{
    if ($kichthuoc == "50g") {
        return (float)$sanpham["gia_50"];
    }
    if ($kichthuoc == "100g") {
        return (float)$sanpham["gia_100"];
    }
    if ($kichthuoc == "200g") {
        return (float)$sanpham["gia_200"];
    }
    if ($kichthuoc == "500g") {
        return (float)$sanpham["gia_500"];
    }
    return 0;
}

function tenHienThi($conn)
{
    if (!daDangNhap()) {
        return "";
    }

    return $_SESSION["HoTen"] ?? $_SESSION["Email"] ?? "";
}


function moTaNgan($html, $gioiHan = 110)
{
    $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string)$html), ENT_QUOTES, 'UTF-8')));
    if ($text === '') {
        return '';
    }
    return mb_strimwidth($text, 0, $gioiHan, '...', 'UTF-8');
}

function lamSachHtml($html)
{
    $allowed = '<p><br><strong><b><em><i><u><ul><ol><li><h2><h3><h4><blockquote>';
    $clean = strip_tags((string)$html, $allowed);
    // Loại bỏ các thuộc tính sự kiện (onclick, onerror...) và href/src nguy hiểm nếu có
    $clean = preg_replace('/<([a-z][a-z0-9]*)\b[^>]*>/i', '<$1>', $clean);
    return $clean;
}

function lopTrangThaiDon($trangThai)
{
    $map = [
        "Chờ xử lý" => "badge-pending",
        "Đã duyệt" => "badge-approved",
        "Đang xử lý" => "badge-processing",
        "Đang giao" => "badge-shipping",
        "Hoàn thành" => "badge-done",
        "Đã hủy" => "badge-cancel",
    ];
    return $map[$trangThai] ?? "badge-neutral";
}

// Đếm số lượng trong giỏ để hiện lên icon
function demGioHang($conn)
{
    if (!daDangNhap()) {
        return 0;
    }
    $email = $_SESSION["Email"];
    $sql = "SELECT SUM(soluong_gh) AS tong FROM giohang WHERE Email_ND = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return 0;
    }
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $kq = mysqli_stmt_get_result($stmt);
    $dong = mysqli_fetch_assoc($kq);
    mysqli_stmt_close($stmt);
    if (!$dong || $dong["tong"] === null) {
        return 0;
    }
    return (int)$dong["tong"];
}
