<?php
require_once __DIR__ . "/../config/connect.php";
batQuyen("products.manage");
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
    $anh = "";

    if ($ten === "" || $idMatHang <= 0 || !in_array($trangThaiValue, ["0", "1"], true)) {
        $thongbao = "Vui lòng nhập tên sản phẩm và chọn danh mục.";
    } else {
        if (!empty($_FILES["anh"]["name"])) {
            $duoi = strtolower(pathinfo($_FILES["anh"]["name"], PATHINFO_EXTENSION));
            $duoiChoPhep = ["jpg", "jpeg", "png", "gif", "webp"];
            $laAnhHopLe = ($_FILES["anh"]["error"] === UPLOAD_ERR_OK) && (@getimagesize($_FILES["anh"]["tmp_name"]) !== false);
            if (!in_array($duoi, $duoiChoPhep, true) || !$laAnhHopLe) {
                $thongbao = "Ảnh không hợp lệ. Chỉ nhận JPG, PNG, GIF hoặc WEBP.";
            } elseif ($_FILES["anh"]["size"] > 5 * 1024 * 1024) {
                $thongbao = "Ảnh không được vượt quá 5 MB.";
            } else {
                $tenFile = "sp_" . bin2hex(random_bytes(8)) . "." . $duoi;
                if (move_uploaded_file($_FILES["anh"]["tmp_name"], __DIR__ . "/../uploads/" . $tenFile)) {
                    $anh = "uploads/" . $tenFile;
                } else {
                    $thongbao = "Không tải được ảnh lên. Hãy kiểm tra thư mục uploads.";
                }
            }
        }

        if ($thongbao === "") {
            $sql = "INSERT INTO sanpham
                    (tensp, anh, motasanpham, cannang, soluong, TrangThai, ID_mathang,
                     Gia100g, Gia50g, Gia200g, Gia500g, gia_50, gia_100, gia_200, gia_500)
                    VALUES (?, ?, ?, '100g', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sssiiiiiiiiiii",
                $ten, $anh, $moTa, $soLuong, $trangThai, $idMatHang,
                $gia100, $gia50, $gia200, $gia500,
                $gia50, $gia100, $gia200, $gia500
            );
            if (mysqli_stmt_execute($stmt)) {
                header("Location: sanpham.php?msg=added");
                exit;
            } else {
                error_log("Lỗi thêm sản phẩm: " . mysqli_error($conn));
                $thongbao = "Không thêm được sản phẩm. Vui lòng thử lại.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

$adminPageTitle = "Thêm sản phẩm - Admin";
require_once __DIR__ . "/_nav.php";
?>

<main class="ui-card" style="max-width:860px;margin:0 auto;">
    <div class="page-head">
        <div>
            <h1>Thêm sản phẩm mới</h1>
            <p>Điền thông tin sản phẩm, ảnh đại diện và giá bán</p>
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
                <input id="sp-name" class="ui-input" name="tensp" required value="<?php echo e($_POST["tensp"] ?? ""); ?>">
            </div>

            <div class="ui-field">
                <label for="sp-cat">Danh mục</label>
                <select id="sp-cat" class="ui-select" name="ID_mathang" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php
                    $selectedCat = (int)($_POST["ID_mathang"] ?? 0);
                    if ($dsDanhMuc) {
                        while ($dm = mysqli_fetch_assoc($dsDanhMuc)) {
                            $sel = ($selectedCat === (int)$dm["ID_mathang"]) ? "selected" : "";
                    ?>
                        <option value="<?php echo (int)$dm["ID_mathang"]; ?>" <?php echo $sel; ?>><?php echo e($dm["tenhang"]); ?></option>
                    <?php }
                    } ?>
                </select>
            </div>
        </div>

        <div class="ui-field">
            <label for="motasanpham">Mô tả sản phẩm</label>
            <textarea id="motasanpham" class="ui-textarea" name="motasanpham" rows="4"><?php echo e($_POST["motasanpham"] ?? ""); ?></textarea>
        </div>

        <div class="form-grid-2">
            <div class="ui-field">
                <label for="sp-img">Ảnh sản phẩm (JPG, PNG, WEBP, tối đa 5 MB)</label>
                <input id="sp-img" class="ui-input" type="file" name="anh" accept=".jpg,.jpeg,.png,.gif,.webp">
            </div>

            <div class="form-grid-2">
                <div class="ui-field">
                    <label for="sp-stock">Tồn kho</label>
                    <input id="sp-stock" class="ui-input" type="number" name="soluong" min="0" value="<?php echo e($_POST["soluong"] ?? "0"); ?>" required>
                </div>
                <div class="ui-field">
                    <label for="sp-status">Trạng thái</label>
                    <select id="sp-status" class="ui-select" name="TrangThai">
                        <option value="1" <?php echo ($_POST["TrangThai"] ?? "1") === "1" ? "selected" : ""; ?>>Đang bán</option>
                        <option value="0" <?php echo ($_POST["TrangThai"] ?? "") === "0" ? "selected" : ""; ?>>Tạm ẩn</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-grid-2">
            <div class="ui-field">
                <label for="g50">Giá 50g (VND)</label>
                <input id="g50" class="ui-input" type="number" name="gia_50" min="0" value="<?php echo e($_POST["gia_50"] ?? "0"); ?>" required>
            </div>
            <div class="ui-field">
                <label for="g100">Giá bán chính / 100g (VND)</label>
                <input id="g100" class="ui-input" type="number" name="gia_100" min="0" value="<?php echo e($_POST["gia_100"] ?? "0"); ?>" required>
            </div>
            <div class="ui-field">
                <label for="g200">Giá 200g (VND)</label>
                <input id="g200" class="ui-input" type="number" name="gia_200" min="0" value="<?php echo e($_POST["gia_200"] ?? "0"); ?>" required>
            </div>
            <div class="ui-field">
                <label for="g500">Giá 500g (VND)</label>
                <input id="g500" class="ui-input" type="number" name="gia_500" min="0" value="<?php echo e($_POST["gia_500"] ?? "0"); ?>" required>
            </div>
        </div>

        <div class="page-head-actions">
            <button type="submit" class="btn-ui btn-primary"><i class="fa-solid fa-floppy-disk"></i> Lưu sản phẩm</button>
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
