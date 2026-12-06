<?php
require_once __DIR__ . "/../config/connect.php";
batAdmin();

$thongbao = "";
$thongbaoOk = false;
$csrf = csrfToken();

$schemaResult = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS SoBang
     FROM information_schema.TABLES
     WHERE TABLE_SCHEMA = DATABASE()
       AND TABLE_NAME IN ('ChucNang', 'PhanQuyen_ChucNang')"
);
if (!$schemaResult) {
    error_log("Lỗi kiểm tra bảng phân quyền: " . mysqli_error($conn));
    die("Không thể kiểm tra cấu trúc cơ sở dữ liệu.");
}
$schema = mysqli_fetch_assoc($schemaResult);
if ((int)$schema["SoBang"] !== 2) {
    $adminPageTitle = "Cần cập nhật cơ sở dữ liệu - Admin";
    require_once __DIR__ . "/_nav.php";
?>
    <main class="ui-card">
        <div class="alert-ui alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>Chức năng phân quyền chưa được cài đặt trong cơ sở dữ liệu.</span>
        </div>
        <p>Hãy chạy file <code>database/cap_nhat_database.sql</code> trên database <code>cuahang_snack</code>, sau đó tải lại trang này.</p>
    </main>
    </div>
    </body>
    </html>
<?php
    exit;
}

$permissionResult = mysqli_query($conn, "SELECT MaChucNang, TenChucNang FROM ChucNang ORDER BY MaChucNang");
if (!$permissionResult) {
    error_log("Lỗi tải danh sách chức năng: " . mysqli_error($conn));
    die("Không thể tải danh sách chức năng. Hãy kiểm tra cơ sở dữ liệu.");
}
$permissions = [];
while ($permission = mysqli_fetch_assoc($permissionResult)) {
    $permissions[] = $permission;
}

$roleResult = mysqli_query($conn, "SELECT MaQuyen, TenQuyen FROM PhanQuyen ORDER BY MaQuyen");
if (!$roleResult) {
    error_log("Lỗi tải vai trò: " . mysqli_error($conn));
    die("Không thể tải danh sách vai trò.");
}
$roles = [];
while ($role = mysqli_fetch_assoc($roleResult)) {
    $roles[] = $role;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfHopLe($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        exit("Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.");
    }

    $roleId = filter_var($_POST["save_role"] ?? null, FILTER_VALIDATE_INT);
    $roleExists = false;
    foreach ($roles as $role) {
        if ((int)$role["MaQuyen"] === $roleId) {
            $roleExists = true;
            break;
        }
    }

    $rightsInput = $_POST["rights"] ?? [];
    $submittedRights = is_array($rightsInput) ? ($rightsInput[$roleId] ?? []) : null;
    $validPermissionKeys = array_column($permissions, "MaChucNang");
    if ($roleId === false || $roleId === 1 || !$roleExists || !is_array($rightsInput) || !is_array($submittedRights)) {
        $thongbao = "Vai trò không hợp lệ hoặc không thể chỉnh quyền quản trị viên.";
    } else {
        $submittedRights = array_values(array_unique($submittedRights));
        foreach ($submittedRights as $right) {
            if (!is_string($right) || !in_array($right, $validPermissionKeys, true)) {
                $thongbao = "Danh sách quyền gửi lên không hợp lệ.";
                break;
            }
        }

        if ($thongbao === "") {
            mysqli_begin_transaction($conn);
            $delete = mysqli_prepare($conn, "DELETE FROM PhanQuyen_ChucNang WHERE MaQuyen = ?");
            if (!$delete) {
                mysqli_rollback($conn);
                error_log("Lỗi chuẩn bị cập nhật quyền: " . mysqli_error($conn));
                $thongbao = "Không thể cập nhật quyền. Vui lòng thử lại.";
            } else {
                mysqli_stmt_bind_param($delete, "i", $roleId);
                $saved = mysqli_stmt_execute($delete);
                if (!$saved) {
                    error_log("Lỗi xóa quyền cũ: " . mysqli_stmt_error($delete));
                }
                mysqli_stmt_close($delete);

                if ($saved && count($submittedRights) > 0) {
                    $insert = mysqli_prepare($conn, "INSERT INTO PhanQuyen_ChucNang (MaQuyen, MaChucNang) VALUES (?, ?)");
                    if (!$insert) {
                        error_log("Lỗi chuẩn bị lưu quyền: " . mysqli_error($conn));
                        $saved = false;
                    } else {
                        foreach ($submittedRights as $right) {
                            mysqli_stmt_bind_param($insert, "is", $roleId, $right);
                            if (!mysqli_stmt_execute($insert)) {
                                error_log("Lỗi lưu quyền: " . mysqli_stmt_error($insert));
                                $saved = false;
                                break;
                            }
                        }
                        mysqli_stmt_close($insert);
                    }
                }

                if ($saved) {
                    mysqli_commit($conn);
                    $thongbaoOk = true;
                    $thongbao = "Đã lưu quyền cho vai trò.";
                } else {
                    mysqli_rollback($conn);
                    $thongbao = "Không thể lưu quyền. Vui lòng thử lại.";
                }
            }
        }
    }
}

$rolePermissions = [];
$grantResult = mysqli_query($conn, "SELECT MaQuyen, MaChucNang FROM PhanQuyen_ChucNang");
if (!$grantResult) {
    error_log("Lỗi tải quyền vai trò: " . mysqli_error($conn));
    die("Không thể tải quyền vai trò.");
}
while ($grant = mysqli_fetch_assoc($grantResult)) {
    $rolePermissions[(int)$grant["MaQuyen"]][] = (string)$grant["MaChucNang"];
}

$adminPageTitle = "Phân quyền - Admin";
require_once __DIR__ . "/_nav.php";
?>

<main class="ui-card">
    <div class="page-head">
        <div>
            <h1>Phân quyền theo vai trò</h1>
            <p>Chọn các khu vực mà từng vai trò được phép quản lý hoặc xem.</p>
        </div>
    </div>

    <div class="alert-ui alert-info">
        <i class="fa-solid fa-circle-info"></i>
        <span>Quản trị viên luôn có toàn quyền và không thể tắt tại đây. Tài khoản khác chỉ truy cập được các chức năng được chọn.</span>
    </div>

    <?php if ($thongbao !== "") { ?>
        <div class="alert-ui <?php echo $thongbaoOk ? "alert-success" : "alert-error"; ?>">
            <i class="fa-solid <?php echo $thongbaoOk ? "fa-circle-check" : "fa-circle-exclamation"; ?>"></i>
            <span><?php echo e($thongbao); ?></span>
        </div>
    <?php } ?>

    <form method="post">
        <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
        <div class="table-wrap">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Vai trò</th>
                        <?php foreach ($permissions as $permission) { ?>
                            <th><?php echo e($permission["TenChucNang"]); ?></th>
                        <?php } ?>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($roles as $role) {
                    $roleId = (int)$role["MaQuyen"];
                    $isAdminRole = $roleId === 1;
                ?>
                    <tr>
                        <td><strong><?php echo e($role["TenQuyen"]); ?></strong></td>
                        <?php if ($isAdminRole) { ?>
                            <td colspan="<?php echo count($permissions); ?>" style="text-align:center;">
                                <span class="status-badge badge-done">Toàn quyền hệ thống</span>
                            </td>
                        <?php } else {
                            foreach ($permissions as $permission) {
                                $key = (string)$permission["MaChucNang"];
                                $checked = in_array($key, $rolePermissions[$roleId] ?? [], true);
                        ?>
                            <td style="text-align:center;">
                                <input
                                    type="checkbox"
                                    name="rights[<?php echo $roleId; ?>][]"
                                    value="<?php echo e($key); ?>"
                                    aria-label="<?php echo e($permission["TenChucNang"] . " - " . $role["TenQuyen"]); ?>"
                                    <?php echo $checked ? "checked" : ""; ?>
                                >
                            </td>
                        <?php }
                        } ?>
                        <td>
                            <?php if ($isAdminRole) { ?>
                                <span class="status-badge badge-neutral">Cố định</span>
                            <?php } else { ?>
                                <button class="btn-ui btn-primary btn-sm" type="submit" name="save_role" value="<?php echo $roleId; ?>">
                                    <i class="fa-solid fa-floppy-disk"></i> Lưu quyền
                                </button>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </form>
</main>
</div>
</body>
</html>
