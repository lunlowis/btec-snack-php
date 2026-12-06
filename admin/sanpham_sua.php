<?php
require_once __DIR__ . "/../config/connect.php";
batQuyen("products.manage");
$id = (int)($_GET["id"] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM sanpham WHERE ID_sanpham = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$sp = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if (!$sp) {
    http_response_code(404);
    $adminPageTitle = "Không tìm thấy sản phẩm - Admin";
    require_once __DIR__ . "/_nav.php";
    ?>
    <main class="ui-card empty-state" style="max-width:760px;margin:0 auto;">
        <i class="fa-solid fa-box-open"></i>
        <h1>Không tìm thấy sản phẩm</h1>
        <p>Sản phẩm không tồn tại hoặc đã bị xóa.</p>
        <a class="btn-ui btn-primary" href="sanpham.php">Quay lại danh sách</a>
    </main>
    </div>
    </body>
    </html>
    <?php
    exit;
}

$thongbao = "";
$csrf = csrfToken();
$dsDanhMuc = mysqli_query($conn, "SELECT ID_mathang, tenhang FROM mathang ORDER BY tenhang");
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrfHopLe($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        exit("Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.");
    }

    $ten = trim($_POST["tensp"] ?? "");
    $moTa = trim($_POST["motasanpham"] ?? "");
    $soLuong = max(0, (int)($_POST["soluong"] ?? 0));
    $idMatHang = (int)($_POST["ID_mathang"] ?? 0);
    $trangThaiValue = (string)($_POST["TrangThai"] ?? "1");
    $trangThai = (int)$trangThaiValue;
    $gia50 = max(0, (int)($_POST["gia_50"] ?? 0));
    $gia100 = max(0, (int)($_POST["gia_100"] ?? 0));
    $gia200 = max(0, (int)($_POST["gia_200"] ?? 0));
    $gia500 = max(0, (int)($_POST["gia_500"] ?? 0));
    $anh = $sp["anh"];
    $anhMoi = false;

    if ($ten === "" || $idMatHang <= 0 || !in_array($trangThaiValue, ["0", "1"], true)) {
        $thongbao = "Vui lòng nhập tên sản phẩm và chọn danh mục.";
    } else {
        if (!empty($_FILES["anh"]["name"])) {
            $duoi = strtolower(pathinfo($_FILES["anh"]["name"], PATHINFO_EXTENSION));
            $choPhep = ["jpg", "jpeg", "png", "gif", "webp"];
            $laAnhHopLe = ($_FILES["anh"]["error"] === UPLOAD_ERR_OK) && (@getimagesize($_FILES["anh"]["tmp_name"]) !== false);
            if (!in_array($duoi, $choPhep, true) || !$laAnhHopLe || $_FILES["anh"]["size"] > 5 * 1024 * 1024) {
                $thongbao = "Ảnh không hợp lệ hoặc vượt quá 5 MB.";
            } else {
                $tenFile = "sp_" . bin2hex(random_bytes(8)) . "." . $duoi;
                if (move_uploaded_file($_FILES["anh"]["tmp_name"], __DIR__ . "/../uploads/" . $tenFile)) {
                    $anh = "uploads/" . $tenFile;
                    $anhMoi = true;
                } else {
                    $thongbao = "Không tải được ảnh lên.";
                }
            }
        }
        if ($thongbao === "") {
            $sql = "UPDATE sanpham SET tensp=?, anh=?, motasanpham=?, cannang='100g', soluong=?, TrangThai=?, ID_mathang=?,
                    Gia100g=?, Gia50g=?, Gia200g=?, Gia500g=?, gia_50=?, gia_100=?, gia_200=?, gia_500=?
                    WHERE ID_sanpham=?";
            $up = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($up, "sssiiiiiiiiiiii",
                $ten, $anh, $moTa, $soLuong, $trangThai, $idMatHang,
                $gia100, $gia50, $gia200, $gia500,
                $gia50, $gia100, $gia200, $gia500, $id
            );
            if (mysqli_stmt_execute($up)) {
                if ($anhMoi && strpos((string)$sp["anh"], "uploads/") === 0) {
                    $oldPath = __DIR__ . "/../" . $sp["anh"];
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                header("Location: sanpham.php?msg=updated");
                exit;
            } else {
                $thongbao = "Không cập nhật được sản phẩm.";
            }
            mysqli_stmt_close($up);
        }
    }
}

$adminPageTitle = "Cập nhật sản phẩm - Admin";
require_once __DIR__ . "/_nav.php";
?>

<main class="ui-card" style="max-width:860px;margin:0 auto;">
    <div class="page-head">
        <div>
            <h1>Cập nhật sản phẩm #<?php echo (int)$sp["ID_sanpham"]; ?></h1>
            <p>Chỉnh sửa thông tin chi tiết, hình ảnh và giá bán</p>
        </div>
        <div class="page-head-actions">
            <a class="btn-ui btn-outline" href="sanpham.php"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
    </div>

    <?php if ($thongbao !== "") { ?>
        <div class="alert-ui alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span><?php echo e($thongbao); ?></span>
        </div>
    <?php } ?>

    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">

        <div class="form-grid-2">
            <div class="ui-field">
                <label for="sp-name">Tên sản phẩm</label>
                <input id="sp-name" class="ui-input" name="tensp" required value="<?php echo e($_POST["tensp"] ?? $sp["tensp"]); ?>">
            </div>

            <div class="ui-field">
                <label for="sp-cat">Danh mục</label>
                <select id="sp-cat" class="ui-select" name="ID_mathang" required>
                    <?php if ($dsDanhMuc) {
                        while ($dm = mysqli_fetch_assoc($dsDanhMuc)) {
                            $sel = ((int)$dm["ID_mathang"] === (int)($_POST["ID_mathang"] ?? $sp["ID_mathang"])) ? "selected" : ""; ?>
                            <option value="<?php echo (int)$dm["ID_mathang"]; ?>" <?php echo $sel; ?>><?php echo e($dm["tenhang"]); ?></option>
                    <?php }
                    } ?>
                </select>
            </div>
        </div>

        <div class="ui-field">
            <label for="motasanpham">Mô tả sản phẩm</label>
            <textarea id="motasanpham" class="ui-textarea" name="motasanpham" rows="4"><?php echo e($_POST["motasanpham"] ?? $sp["motasanpham"]); ?></textarea>
        </div>

        <div class="form-grid-2">
            <div class="ui-field">
                <label>Ảnh hiện tại</label>
                <?php if ($sp["anh"] !== "") { ?>
                    <img src="<?php echo e(preg_match('/^(?:[a-z][a-z0-9+.-]*:|\/|#)/i', $sp["anh"]) ? $sp["anh"] : "../" . $sp["anh"]); ?>" alt="Ảnh sản phẩm" style="width:120px;height:100px;object-fit:cover;border-radius:12px;border:1px solid #eadcd2;margin-bottom:8px;display:block;">
                <?php } ?>
                <input class="ui-input" type="file" name="anh" accept=".jpg,.jpeg,.png,.gif,.webp">
            </div>

            <div class="form-grid-2">
                <div class="ui-field">
                    <label for="sp-stock">Tồn kho</label>
                    <input id="sp-stock" class="ui-input" type="number" name="soluong" min="0" required value="<?php echo e($_POST["soluong"] ?? $sp["soluong"]); ?>">
                </div>
                <div class="ui-field">
                    <label for="sp-status">Trạng thái</label>
                    <select id="sp-status" class="ui-select" name="TrangThai">
                        <option value="1" <?php echo (int)($_POST["TrangThai"] ?? $sp["TrangThai"]) === 1 ? "selected" : ""; ?>>Đang bán</option>
                        <option value="0" <?php echo (int)($_POST["TrangThai"] ?? $sp["TrangThai"]) === 0 ? "selected" : ""; ?>>Tạm ẩn</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-grid-2">
            <?php foreach (["50" => "gia_50", "100" => "gia_100", "200" => "gia_200", "500" => "gia_500"] as $g => $col) { ?>
                <div class="ui-field">
                    <label for="col-<?php echo $col; ?>">Giá <?php echo $g === "100" ? "bán chính / 100g" : $g . "g"; ?> (VND)</label>
                    <input id="col-<?php echo $col; ?>" class="ui-input" type="number" name="<?php echo $col; ?>" min="0" required value="<?php echo e($_POST[$col] ?? $sp[$col]); ?>">
                </div>
            <?php } ?>
        </div>

        <div class="page-head-actions">
            <button type="submit" class="btn-ui btn-primary"><i class="fa-solid fa-floppy-disk"></i> Lưu thay đổi</button>
            <a class="btn-ui btn-outline" href="sanpham.php">Hủy</a>
        </div>
    </form>
</main>
</div>

<script src="../ckeditor/ckeditor.js"></script>
<script>
    CKEDITOR.replace('motasanpham', {
        height: 320,
        width: '100%',
        removePlugins: 'easyimage,exportpdf,cloudservices'
    });
</script>
</body>
</html>
