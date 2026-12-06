<?php
require_once __DIR__ . "/../config/connect.php";
batAdmin();

$thongbao = "";
$thongbaoOk = false;
$editId = (int)($_GET["sua"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfHopLe($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        exit("Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.");
    }

    $action = $_POST["action"] ?? "";
    $id = (int)($_POST["id"] ?? 0);

    if ($action === "save") {
        $title = trim($_POST["TieuDe"] ?? "");
        $url = trim($_POST["DuongDan"] ?? "");
        $orderValue = filter_var($_POST["ThuTu"] ?? null, FILTER_VALIDATE_INT);
        $order = $orderValue === false ? -1 : (int)$orderValue;
        $visibleValue = (string)($_POST["HienThi"] ?? "");
        $visible = (int)$visibleValue;

        if ($title === "" || mb_strlen($title, "UTF-8") > 100 || !preg_match('/^[A-Za-z0-9_-]+\.php$/', $url) || !is_file(dirname(__DIR__) . DIRECTORY_SEPARATOR . $url) || $order < 0 || !in_array($visibleValue, ["0", "1"], true)) {
            $thongbao = "Thông tin menu không hợp lệ. Đường dẫn chỉ được là tên trang PHP nội bộ.";
        } else {
            $duplicateStmt = mysqli_prepare(
                $conn,
                "SELECT ID_Menu FROM MenuWebsite WHERE DuongDan = ? AND ID_Menu <> ? LIMIT 1"
            );
            if (!$duplicateStmt) {
                error_log("Lỗi kiểm tra đường dẫn menu: " . mysqli_error($conn));
                $thongbao = "Không thể kiểm tra đường dẫn menu.";
            } else {
                mysqli_stmt_bind_param($duplicateStmt, "si", $url, $id);
                if (!mysqli_stmt_execute($duplicateStmt)) {
                    error_log("Lỗi kiểm tra đường dẫn menu: " . mysqli_stmt_error($duplicateStmt));
                    $thongbao = "Không thể kiểm tra đường dẫn menu.";
                } elseif (mysqli_fetch_assoc(mysqli_stmt_get_result($duplicateStmt))) {
                    $thongbao = "Đường dẫn này đã được sử dụng trong một mục menu khác.";
                }
                mysqli_stmt_close($duplicateStmt);
            }

            if ($thongbao === "") {
                if ($id > 0) {
                    $stmt = mysqli_prepare($conn, "UPDATE MenuWebsite SET TieuDe = ?, DuongDan = ?, ThuTu = ?, HienThi = ? WHERE ID_Menu = ?");
                    mysqli_stmt_bind_param($stmt, "ssiii", $title, $url, $order, $visible, $id);
                    if (mysqli_stmt_execute($stmt)) {
                        $thongbaoOk = true;
                        $thongbao = "Đã cập nhật mục menu.";
                    } else {
                        error_log("Lỗi cập nhật menu: " . mysqli_stmt_error($stmt));
                        $thongbao = "Không thể cập nhật menu.";
                    }
                    mysqli_stmt_close($stmt);
                    $editId = 0;
                } else {
                    $stmt = mysqli_prepare($conn, "INSERT INTO MenuWebsite (TieuDe, DuongDan, ThuTu, HienThi) VALUES (?, ?, ?, ?)");
                    mysqli_stmt_bind_param($stmt, "ssii", $title, $url, $order, $visible);
                    if (mysqli_stmt_execute($stmt)) {
                        $thongbaoOk = true;
                        $thongbao = "Đã thêm mục menu.";
                    } else {
                        error_log("Lỗi thêm menu: " . mysqli_stmt_error($stmt));
                        $thongbao = "Không thể thêm menu.";
                    }
                    mysqli_stmt_close($stmt);
                }
            }
        }
    } elseif ($action === "delete" && $id > 0) {
        $stmt = mysqli_prepare($conn, "DELETE FROM MenuWebsite WHERE ID_Menu = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $thongbaoOk = true;
            $thongbao = "Đã xóa mục menu.";
        } else {
            error_log("Lỗi xóa menu: " . mysqli_stmt_error($stmt));
            $thongbao = "Không thể xóa menu.";
        }
        mysqli_stmt_close($stmt);
    }
}

$editing = null;
if ($editId > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM MenuWebsite WHERE ID_Menu = ?");
    mysqli_stmt_bind_param($stmt, "i", $editId);
    mysqli_stmt_execute($stmt);
    $editing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}
$items = mysqli_query($conn, "SELECT * FROM MenuWebsite ORDER BY ThuTu, ID_Menu");
$csrf = csrfToken();

$adminPageTitle = "Quản lý menu - Admin";
require_once __DIR__ . "/_nav.php";
?>

<main class="ui-card" style="max-width:1000px;margin:0 auto;">
    <div class="page-head">
        <div>
            <h1>Quản lý menu website</h1>
            <p>Cấu hình các liên kết hiển thị trên thanh menu chính của cửa hàng</p>
        </div>
    </div>

    <?php if ($thongbao !== "") { ?>
        <div class="alert-ui <?php echo $thongbaoOk ? "alert-success" : "alert-error"; ?>">
            <i class="fa-solid <?php echo $thongbaoOk ? "fa-circle-check" : "fa-circle-exclamation"; ?>"></i>
            <span><?php echo e($thongbao); ?></span>
        </div>
    <?php } ?>

    <form method="post" style="margin-bottom:22px;">
        <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?php echo (int)($editing["ID_Menu"] ?? 0); ?>">

        <div class="form-grid-2">
            <div class="ui-field">
                <label for="menu-title">Tên mục</label>
                <input id="menu-title" class="ui-input" name="TieuDe" maxlength="100" required value="<?php echo e($editing["TieuDe"] ?? ""); ?>">
            </div>
            <div class="ui-field">
                <label for="menu-url">Đường dẫn PHP nội bộ</label>
                <input id="menu-url" class="ui-input" name="DuongDan" placeholder="index.php" required value="<?php echo e($editing["DuongDan"] ?? ""); ?>">
            </div>
            <div class="ui-field">
                <label for="menu-order">Thứ tự</label>
                <input id="menu-order" class="ui-input" type="number" name="ThuTu" min="0" required value="<?php echo e($editing["ThuTu"] ?? "0"); ?>">
            </div>
            <div class="ui-field">
                <label for="menu-vis">Hiển thị</label>
                <select id="menu-vis" class="ui-select" name="HienThi">
                    <option value="1" <?php echo (int)($editing["HienThi"] ?? 1) === 1 ? "selected" : ""; ?>>Bật</option>
                    <option value="0" <?php echo isset($editing["HienThi"]) && (int)$editing["HienThi"] === 0 ? "selected" : ""; ?>>Tắt</option>
                </select>
            </div>
        </div>

        <div class="page-head-actions">
            <button type="submit" class="btn-ui btn-primary">
                <i class="fa-solid <?php echo $editing ? "fa-floppy-disk" : "fa-plus"; ?>"></i>
                <?php echo $editing ? "Lưu thay đổi" : "Thêm mục menu"; ?>
            </button>
            <?php if ($editing) { ?>
                <a class="btn-ui btn-outline" href="_menu.php">Hủy</a>
            <?php } ?>
        </div>
    </form>

    <div class="table-wrap">
        <table class="modern-table">
            <thead>
                <tr><th>Tên mục</th><th>Đường dẫn</th><th>Thứ tự</th><th>Hiển thị</th><th>Thao tác</th></tr>
            </thead>
            <tbody>
            <?php while ($item = mysqli_fetch_assoc($items)) { ?>
                <tr>
                    <td><strong><?php echo e($item["TieuDe"]); ?></strong></td>
                    <td><code><?php echo e($item["DuongDan"]); ?></code></td>
                    <td><?php echo (int)$item["ThuTu"]; ?></td>
                    <td>
                        <span class="status-badge <?php echo (int)$item["HienThi"] ? "badge-done" : "badge-neutral"; ?>">
                            <?php echo (int)$item["HienThi"] ? "Đang bật" : "Đang tắt"; ?>
                        </span>
                    </td>
                    <td>
                        <div class="inline-form-row">
                            <a class="btn-ui btn-secondary btn-sm" href="_menu.php?sua=<?php echo (int)$item["ID_Menu"]; ?>">
                                <i class="fa-solid fa-pen"></i> Sửa
                            </a>
                            <form method="post" onsubmit="return confirm('Xóa mục menu này?')">
                                <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo (int)$item["ID_Menu"]; ?>">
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
</main>
</div>
</body>
</html>
