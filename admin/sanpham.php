<?php
require_once __DIR__ . "/../config/connect.php";
batQuyen("products.manage");

$q = trim($_GET["q"] ?? "");
$status = $_GET["trangthai"] ?? "";
if (!in_array($status, ["", "0", "1"], true)) {
    $status = "";
}
$stmt = mysqli_prepare(
    $conn,
    "SELECT s.*, m.tenhang
     FROM sanpham s LEFT JOIN mathang m ON s.ID_mathang = m.ID_mathang
     WHERE (? = '' OR s.tensp LIKE ?)
       AND (? = '' OR s.TrangThai = ?)
     ORDER BY s.ID_sanpham DESC"
);
$like = "%" . $q . "%";
$statusValue = $status === "" ? -1 : (int)$status;
mysqli_stmt_bind_param($stmt, "sssi", $q, $like, $status, $statusValue);
mysqli_stmt_execute($stmt);
$products = mysqli_stmt_get_result($stmt);
$csrf = csrfToken();

$adminPageTitle = "Quản lý sản phẩm - Admin";
require_once __DIR__ . "/_nav.php";
?>

<main class="ui-card">
    <div class="page-head">
        <div>
            <h1>Quản lý sản phẩm</h1>
            <p>Thêm, chỉnh sửa giá bán, tồn kho và trạng thái hiển thị sản phẩm</p>
        </div>
        <div class="page-head-actions">
            <a class="btn-ui btn-primary" href="sanpham_them.php">
                <i class="fa-solid fa-plus"></i> Thêm sản phẩm
            </a>
        </div>
    </div>

    <?php if (!empty($_GET["msg"])) {
        $msgText = (string)$_GET["msg"];
        $msgDisplay = $msgText === "added" ? "Đã thêm sản phẩm mới." : ($msgText === "updated" ? "Đã cập nhật sản phẩm." : $msgText);
    ?>
        <div class="alert-ui alert-info">
            <i class="fa-solid fa-circle-info"></i>
            <span><?php echo e($msgDisplay); ?></span>
        </div>
    <?php } ?>

    <form method="get" class="admin-filter-bar">
        <input class="ui-input" type="search" name="q" value="<?php echo e($q); ?>" placeholder="Tìm tên sản phẩm...">
        <select class="ui-select" name="trangthai">
            <option value="">Tất cả trạng thái</option>
            <option value="1" <?php echo $status === "1" ? "selected" : ""; ?>>Đang bán</option>
            <option value="0" <?php echo $status === "0" ? "selected" : ""; ?>>Đã ẩn</option>
        </select>
        <button type="submit" class="btn-ui btn-secondary"><i class="fa-solid fa-filter"></i> Lọc</button>
        <?php if ($q !== "" || $status !== "") { ?>
            <a class="btn-ui btn-outline" href="sanpham.php">Xóa lọc</a>
        <?php } ?>
    </form>

    <div class="table-wrap">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Tồn kho</th>
                    <th>Giá 50g</th>
                    <th>Giá bán (100g/mặc định)</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($products) > 0) {
                while ($sp = mysqli_fetch_assoc($products)) { ?>
                    <tr>
                        <td>#<?php echo (int)$sp["ID_sanpham"]; ?></td>
                        <td>
                            <?php if ($sp["anh"] !== "") { ?>
                                <img class="table-thumb" src="<?php echo e(preg_match('/^(?:[a-z][a-z0-9+.-]*:|\/|#)/i', $sp["anh"]) ? $sp["anh"] : "../" . $sp["anh"]); ?>" alt="">
                            <?php } ?>
                        </td>
                        <td><strong><?php echo e($sp["tensp"]); ?></strong></td>
                        <td><?php echo e($sp["tenhang"] ?? ""); ?></td>
                        <td><?php echo (int)$sp["soluong"]; ?></td>
                        <td><?php echo tien($sp["gia_50"]); ?></td>
                        <td><strong><?php echo tien(($sp["gia_100"] ?: $sp["Gia100g"]) ?: 0); ?></strong></td>
                        <td>
                            <span class="status-badge <?php echo (int)$sp["TrangThai"] ? "badge-done" : "badge-cancel"; ?>">
                                <?php echo (int)$sp["TrangThai"] ? "Đang bán" : "Đã ẩn"; ?>
                            </span>
                        </td>
                        <td>
                            <div class="inline-form-row">
                                <a class="btn-ui btn-secondary btn-sm" href="sanpham_sua.php?id=<?php echo (int)$sp["ID_sanpham"]; ?>">
                                    <i class="fa-solid fa-pen"></i> Sửa
                                </a>
                                <form method="post" action="sanpham_xoa.php" onsubmit="return confirm('Xóa sản phẩm này?')">
                                    <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                                    <input type="hidden" name="id" value="<?php echo (int)$sp["ID_sanpham"]; ?>">
                                    <button class="btn-ui btn-danger btn-sm" type="submit">
                                        <i class="fa-solid fa-trash-can"></i> Xóa
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php }
            } else { ?>
                <tr><td colspan="9" style="text-align:center;padding:26px;">Không tìm thấy sản phẩm phù hợp.</td></tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</main>
</div>
</body>
</html>
<?php mysqli_stmt_close($stmt); ?>
