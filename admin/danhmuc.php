<?php
require_once __DIR__ . "/../config/connect.php";
batQuyen("categories.manage");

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
    $name = trim($_POST["tenhang"] ?? "");

    if ($action === "save" && $name !== "" && mb_strlen($name, "UTF-8") <= 255) {
        if ($id > 0) {
            $stmt = mysqli_prepare($conn, "UPDATE mathang SET tenhang = ? WHERE ID_mathang = ?");
            mysqli_stmt_bind_param($stmt, "si", $name, $id);
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO mathang (tenhang) VALUES (?)");
            mysqli_stmt_bind_param($stmt, "s", $name);
        }
        if (mysqli_stmt_execute($stmt)) {
            $thongbaoOk = true;
            $thongbao = "Đã lưu danh mục.";
        } else {
            error_log("Lỗi lưu danh mục: " . mysqli_stmt_error($stmt));
            $thongbao = "Không thể lưu danh mục.";
        }
        mysqli_stmt_close($stmt);
        $editId = 0;
    } elseif ($action === "delete" && $id > 0) {
        $check = mysqli_prepare($conn, "SELECT COUNT(*) AS tong FROM sanpham WHERE ID_mathang = ?");
        mysqli_stmt_bind_param($check, "i", $id);
        mysqli_stmt_execute($check);
        $count = (int)(mysqli_fetch_assoc(mysqli_stmt_get_result($check))["tong"] ?? 0);
        mysqli_stmt_close($check);
        if ($count > 0) {
            $thongbao = "Không thể xóa danh mục đang có sản phẩm.";
        } else {
            $delete = mysqli_prepare($conn, "DELETE FROM mathang WHERE ID_mathang = ?");
            mysqli_stmt_bind_param($delete, "i", $id);
            if (mysqli_stmt_execute($delete)) {
                $thongbaoOk = true;
                $thongbao = "Đã xóa danh mục.";
            } else {
                error_log("Lỗi xóa danh mục: " . mysqli_stmt_error($delete));
                $thongbao = "Không thể xóa danh mục.";
            }
            mysqli_stmt_close($delete);
        }
    } else {
        $thongbao = "Vui lòng nhập tên danh mục hợp lệ.";
    }
}

$editing = null;
if ($editId > 0) {
    $stmt = mysqli_prepare($conn, "SELECT ID_mathang, tenhang FROM mathang WHERE ID_mathang = ?");
    mysqli_stmt_bind_param($stmt, "i", $editId);
    mysqli_stmt_execute($stmt);
    $editing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
}
$rows = mysqli_query($conn, "SELECT m.ID_mathang, m.tenhang, COUNT(s.ID_sanpham) AS SoSanPham FROM mathang m LEFT JOIN sanpham s ON s.ID_mathang = m.ID_mathang GROUP BY m.ID_mathang, m.tenhang ORDER BY m.ID_mathang");
$csrf = csrfToken();

$adminPageTitle = "Quản lý danh mục - Admin";
require_once __DIR__ . "/_nav.php";
?>

<main class="ui-card" style="max-width:960px;margin:0 auto;">
    <div class="page-head">
        <div>
            <h1>Quản lý danh mục</h1>
            <p>Tổ chức các nhóm mặt hàng hiển thị trên cửa hàng</p>
        </div>
    </div>

    <?php if ($thongbao !== "") { ?>
        <div class="alert-ui <?php echo $thongbaoOk ? "alert-success" : "alert-error"; ?>">
            <i class="fa-solid <?php echo $thongbaoOk ? "fa-circle-check" : "fa-circle-exclamation"; ?>"></i>
            <span><?php echo e($thongbao); ?></span>
        </div>
    <?php } ?>

    <form method="post" class="admin-filter-bar" style="margin-bottom:22px;">
        <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?php echo (int)($editing["ID_mathang"] ?? 0); ?>">
        <input id="tenhang" class="ui-input" name="tenhang" maxlength="255" placeholder="Nhập tên danh mục..." required value="<?php echo e($editing["tenhang"] ?? ""); ?>" style="flex:1;min-width:240px;">
        <button type="submit" class="btn-ui btn-primary">
            <i class="fa-solid <?php echo $editing ? "fa-floppy-disk" : "fa-plus"; ?>"></i>
            <?php echo $editing ? "Lưu thay đổi" : "Thêm danh mục"; ?>
        </button>
        <?php if ($editing) { ?>
            <a class="btn-ui btn-outline" href="danhmuc.php">Hủy sửa</a>
        <?php } ?>
    </form>

    <div class="table-wrap">
        <table class="modern-table">
            <thead>
                <tr><th>ID</th><th>Tên danh mục</th><th>Số sản phẩm</th><th>Thao tác</th></tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($rows)) { ?>
                <tr>
                    <td>#<?php echo (int)$row["ID_mathang"]; ?></td>
                    <td><strong><?php echo e($row["tenhang"]); ?></strong></td>
                    <td><span class="status-badge badge-neutral"><?php echo (int)$row["SoSanPham"]; ?> sản phẩm</span></td>
                    <td>
                        <div class="inline-form-row">
                            <a class="btn-ui btn-secondary btn-sm" href="danhmuc.php?sua=<?php echo (int)$row["ID_mathang"]; ?>">
                                <i class="fa-solid fa-pen"></i> Sửa
                            </a>
                            <form method="post" onsubmit="return confirm('Xóa danh mục này?')">
                                <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo (int)$row["ID_mathang"]; ?>">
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
