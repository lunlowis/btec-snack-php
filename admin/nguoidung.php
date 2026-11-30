<?php
require_once __DIR__ . "/../config/connect.php";
// Chỉ Quản trị viên (MaQuyen = 1) mới có quyền truy cập trang quản lý người dùng và phân quyền.
batAdmin();

$thongbao = "";
$thongbaoOk = false;
$q = trim($_GET["q"] ?? "");
$createSubmitted = false;

// Lấy danh sách vai trò từ bảng PhanQuyen để kiểm tra hợp lệ khi tạo/cập nhật tài khoản.
$roleList = [];
$validRoleIds = [];
$rolesResult = mysqli_query($conn, "SELECT MaQuyen, TenQuyen FROM PhanQuyen ORDER BY MaQuyen");
if ($rolesResult) {
    while ($roleRow = mysqli_fetch_assoc($rolesResult)) {
        $roleList[] = $roleRow;
        $validRoleIds[] = (string)(int)$roleRow["MaQuyen"];
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfHopLe($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        exit("Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.");
    }

    $action = $_POST["action"] ?? "update";

    if ($action === "create") {
        $createSubmitted = true;
        $hoTen = trim($_POST["HoTen"] ?? "");
        $email = trim($_POST["Email"] ?? "");
        $matKhau = (string)($_POST["MatKhau"] ?? "");
        $xacNhan = (string)($_POST["XacNhanMatKhau"] ?? "");
        $roleValue = (string)($_POST["MaQuyen"] ?? "2");
        $statusValue = (string)($_POST["TrangThai"] ?? "1");
        $maQuyen = (int)$roleValue;
        $trangThai = (int)$statusValue;

        if ($hoTen === "" || mb_strlen($hoTen, "UTF-8") > 100) {
            $thongbao = "Vui lòng nhập họ tên hợp lệ (tối đa 100 ký tự).";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email, "UTF-8") > 100) {
            $thongbao = "Địa chỉ email không hợp lệ.";
        } elseif (strlen($matKhau) < 6) {
            $thongbao = "Mật khẩu phải có ít nhất 6 ký tự.";
        } elseif ($matKhau !== $xacNhan) {
            $thongbao = "Mật khẩu xác nhận không khớp.";
        } elseif (!in_array($roleValue, $validRoleIds, true) || !in_array($statusValue, ["0", "1"], true)) {
            $thongbao = "Vai trò hoặc trạng thái không hợp lệ.";
        } else {
            // Kiểm tra trùng email trước khi tạo.
            $check = mysqli_prepare($conn, "SELECT MaND FROM NguoiDung WHERE Email = ? LIMIT 1");
            mysqli_stmt_bind_param($check, "s", $email);
            mysqli_stmt_execute($check);
            $daTonTai = mysqli_num_rows(mysqli_stmt_get_result($check)) > 0;
            mysqli_stmt_close($check);

            if ($daTonTai) {
                $thongbao = "Email này đã tồn tại trong hệ thống.";
            } else {
                // Băm mật khẩu một chiều bằng password_hash (PASSWORD_DEFAULT -> bcrypt) để bảo toàn thông tin.
                $matKhauBam = password_hash($matKhau, PASSWORD_DEFAULT);

                $insert = mysqli_prepare(
                    $conn,
                    "INSERT INTO NguoiDung (HoTen, Email, MatKhau, MaQuyen, TrangThai) VALUES (?, ?, ?, ?, ?)"
                );
                mysqli_stmt_bind_param($insert, "sssii", $hoTen, $email, $matKhauBam, $maQuyen, $trangThai);
                if (mysqli_stmt_execute($insert)) {
                    $thongbaoOk = true;
                    $thongbao = "Đã tạo tài khoản mới cho " . $email . " (mật khẩu đã được mã băm an toàn).";
                    $createSubmitted = false;
                } else {
                    error_log("Lỗi tạo người dùng: " . mysqli_stmt_error($insert));
                    $thongbao = "Không thể tạo tài khoản. Vui lòng thử lại.";
                }
                mysqli_stmt_close($insert);
            }
        }
    } else {
        $maND = (int)($_POST["MaND"] ?? 0);
        $roleValue = (string)($_POST["MaQuyen"] ?? "");
        $statusValue = (string)($_POST["TrangThai"] ?? "");
        $maQuyen = (int)$roleValue;
        $trangThai = (int)$statusValue;

        if ($maND <= 0 || !in_array($roleValue, $validRoleIds, true) || !in_array($statusValue, ["0", "1"], true)) {
            $thongbao = "Thông tin người dùng không hợp lệ.";
        } elseif ($maND === (int)$_SESSION["MaND"]) {
            $thongbao = "Không thể thay đổi vai trò hoặc trạng thái tài khoản đang đăng nhập.";
        } else {
            $current = mysqli_prepare($conn, "SELECT MaQuyen, TrangThai FROM NguoiDung WHERE MaND = ?");
            mysqli_stmt_bind_param($current, "i", $maND);
            mysqli_stmt_execute($current);
            $user = mysqli_fetch_assoc(mysqli_stmt_get_result($current));
            mysqli_stmt_close($current);

            if (!$user) {
                $thongbao = "Không tìm thấy tài khoản.";
            } elseif ((int)$user["MaQuyen"] === 1 && (int)$user["TrangThai"] === 1 && ($maQuyen !== 1 || $trangThai !== 1)) {
                $count = mysqli_query($conn, "SELECT COUNT(*) AS tong FROM NguoiDung WHERE MaQuyen = 1 AND TrangThai = 1");
                $adminCount = (int)(mysqli_fetch_assoc($count)["tong"] ?? 0);
                if ($adminCount <= 1) {
                    $thongbao = "Hệ thống phải còn ít nhất một quản trị viên đang hoạt động.";
                }
            }

            if ($thongbao === "") {
                $update = mysqli_prepare($conn, "UPDATE NguoiDung SET MaQuyen = ?, TrangThai = ? WHERE MaND = ?");
                mysqli_stmt_bind_param($update, "iii", $maQuyen, $trangThai, $maND);
                if (mysqli_stmt_execute($update)) {
                    $thongbaoOk = true;
                    $thongbao = "Đã cập nhật vai trò và trạng thái tài khoản.";
                } else {
                    error_log("Lỗi cập nhật người dùng: " . mysqli_stmt_error($update));
                    $thongbao = "Không thể cập nhật tài khoản.";
                }
                mysqli_stmt_close($update);
            }
        }
    }
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT nd.MaND, nd.HoTen, nd.Email, nd.MatKhau, nd.MaQuyen, nd.TrangThai, pq.TenQuyen
     FROM NguoiDung nd
     LEFT JOIN PhanQuyen pq ON pq.MaQuyen = nd.MaQuyen
     WHERE (? = '' OR nd.Email LIKE ? OR nd.HoTen LIKE ?)
     ORDER BY nd.MaND DESC"
);
$qLike = "%" . $q . "%";
mysqli_stmt_bind_param($stmt, "sss", $q, $qLike, $qLike);
mysqli_stmt_execute($stmt);
$users = mysqli_stmt_get_result($stmt);
$csrf = csrfToken();

$adminPageTitle = "Quản lý người dùng - Admin";
require_once __DIR__ . "/_nav.php";
?>

<?php if ($thongbao !== "") { ?>
    <div class="alert-ui <?php echo $thongbaoOk ? "alert-success" : "alert-error"; ?>">
        <i class="fa-solid <?php echo $thongbaoOk ? "fa-circle-check" : "fa-circle-exclamation"; ?>"></i>
        <span><?php echo e($thongbao); ?></span>
    </div>
<?php } ?>

<section class="ui-card" style="margin-bottom:22px;">
    <h2 class="ui-card-title"><i class="fa-solid fa-user-plus"></i> Tạo tài khoản mới (Phân quyền &amp; Mã băm mật khẩu)</h2>

    <div class="alert-ui alert-info">
        <i class="fa-solid fa-shield-halved"></i>
        <span>
            Mật khẩu khi tạo được băm một chiều bằng <code>password_hash(..., PASSWORD_DEFAULT)</code> trước khi lưu MySQL.
            Quyền hạn theo vai trò: <strong>Quản trị viên</strong> (toàn quyền), <strong>Nhân viên</strong> (sản phẩm, danh mục, đơn hàng, thống kê), <strong>Khách hàng</strong> (mua sắm).
        </span>
    </div>

    <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
        <input type="hidden" name="action" value="create">

        <div class="form-grid-2">
            <div class="ui-field">
                <label for="new-name">Họ và tên</label>
                <input
                    id="new-name"
                    class="ui-input"
                    type="text"
                    name="HoTen"
                    maxlength="100"
                    placeholder="Nguyễn Văn A"
                    required
                    value="<?php echo $createSubmitted ? e($_POST["HoTen"] ?? "") : ""; ?>"
                >
            </div>

            <div class="ui-field">
                <label for="new-email">Email đăng nhập</label>
                <input
                    id="new-email"
                    class="ui-input"
                    type="email"
                    name="Email"
                    maxlength="100"
                    placeholder="nhanvien@example.com"
                    required
                    value="<?php echo $createSubmitted ? e($_POST["Email"] ?? "") : ""; ?>"
                >
            </div>

            <div class="ui-field">
                <label for="new-pass">Mật khẩu (tối thiểu 6 ký tự)</label>
                <input
                    id="new-pass"
                    class="ui-input"
                    type="password"
                    name="MatKhau"
                    minlength="6"
                    placeholder="Nhập mật khẩu"
                    required
                >
            </div>

            <div class="ui-field">
                <label for="new-pass-confirm">Xác nhận mật khẩu</label>
                <input
                    id="new-pass-confirm"
                    class="ui-input"
                    type="password"
                    name="XacNhanMatKhau"
                    minlength="6"
                    placeholder="Nhập lại mật khẩu"
                    required
                >
            </div>

            <div class="ui-field">
                <label for="new-role">Vai trò phân quyền</label>
                <select id="new-role" class="ui-select" name="MaQuyen" required>
                    <?php
                    $selectedRole = $createSubmitted ? (string)($_POST["MaQuyen"] ?? "2") : "2";
                    foreach ($roleList as $role) {
                        $val = (string)(int)$role["MaQuyen"];
                    ?>
                        <option value="<?php echo e($val); ?>" <?php echo $selectedRole === $val ? "selected" : ""; ?>>
                            <?php echo e($role["TenQuyen"]); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="ui-field">
                <label for="new-status">Trạng thái ban đầu</label>
                <?php $selectedStatus = $createSubmitted ? (string)($_POST["TrangThai"] ?? "1") : "1"; ?>
                <select id="new-status" class="ui-select" name="TrangThai">
                    <option value="1" <?php echo $selectedStatus === "1" ? "selected" : ""; ?>>Hoạt động</option>
                    <option value="0" <?php echo $selectedStatus === "0" ? "selected" : ""; ?>>Đã khóa</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn-ui btn-primary">
            <i class="fa-solid fa-user-check"></i> Tạo tài khoản
        </button>
    </form>
</section>

<main class="ui-card">
    <div class="page-head">
        <div>
            <h1>Danh sách tài khoản &amp; phân quyền</h1>
            <p>Thay đổi vai trò Quản trị viên, Nhân viên, Khách hàng và trạng thái hoạt động</p>
        </div>
    </div>

    <form method="get" class="admin-filter-bar">
        <input class="ui-input" type="search" name="q" value="<?php echo e($q); ?>" placeholder="Tìm theo tên hoặc email...">
        <button type="submit" class="btn-ui btn-secondary"><i class="fa-solid fa-magnifying-glass"></i> Tìm</button>
        <?php if ($q !== "") { ?>
            <a class="btn-ui btn-outline" href="nguoidung.php">Xóa lọc</a>
        <?php } ?>
    </form>

    <div class="table-wrap">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>Mã</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Mã băm mật khẩu</th>
                    <th>Vai trò &amp; Trạng thái</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($user = mysqli_fetch_assoc($users)) {
                $hashInfo = password_get_info((string)$user["MatKhau"]);
                $daBam = !empty($hashInfo["algoName"]) && $hashInfo["algoName"] !== "unknown";
            ?>
                <tr>
                    <td>#<?php echo (int)$user["MaND"]; ?></td>
                    <td><strong><?php echo e($user["HoTen"] ?? ""); ?></strong></td>
                    <td><?php echo e($user["Email"]); ?></td>
                    <td>
                        <?php if ($daBam) { ?>
                            <span class="status-badge badge-done" title="Mật khẩu được lưu dạng hàm băm một chiều">
                                <i class="fa-solid fa-lock"></i> Đã băm (<?php echo e($hashInfo["algoName"]); ?>)
                            </span>
                        <?php } else { ?>
                            <span class="status-badge badge-pending" title="Tài khoản mẫu cũ, sẽ tự băm khi đăng nhập">
                                <i class="fa-solid fa-triangle-exclamation"></i> Chưa băm (mẫu cũ)
                            </span>
                        <?php } ?>
                    </td>
                    <td>
                        <form method="post" class="inline-form-row">
                            <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="MaND" value="<?php echo (int)$user["MaND"]; ?>">
                            <select class="ui-select" name="MaQuyen" aria-label="Vai trò">
                                <?php foreach ($roleList as $role) { ?>
                                    <option value="<?php echo (int)$role["MaQuyen"]; ?>" <?php echo (int)$role["MaQuyen"] === (int)$user["MaQuyen"] ? "selected" : ""; ?>>
                                        <?php echo e($role["TenQuyen"]); ?>
                                    </option>
                                <?php } ?>
                            </select>
                            <select class="ui-select" name="TrangThai" aria-label="Trạng thái">
                                <option value="1" <?php echo (int)$user["TrangThai"] === 1 ? "selected" : ""; ?>>Hoạt động</option>
                                <option value="0" <?php echo (int)$user["TrangThai"] === 0 ? "selected" : ""; ?>>Đã khóa</option>
                            </select>
                            <button type="submit" class="btn-ui btn-primary btn-sm">Cập nhật</button>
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
