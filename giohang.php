<?php
require_once __DIR__ . "/config/connect.php";
batDangNhap();

$email = $_SESSION["Email"];
$thongbao = "";
$maDonHang = (int)($_GET["success"] ?? 0);
$datHangThanhCong = false;

if ($maDonHang > 0) {
    $checkOrder = mysqli_prepare($conn, "SELECT ID_DonHang FROM DonHang WHERE ID_DonHang = ? AND Email = ? LIMIT 1");
    mysqli_stmt_bind_param($checkOrder, "is", $maDonHang, $email);
    mysqli_stmt_execute($checkOrder);
    $datHangThanhCong = mysqli_fetch_assoc(mysqli_stmt_get_result($checkOrder)) !== null;
    mysqli_stmt_close($checkOrder);
}

// ==========================================
// THÊM SẢN PHẨM VÀO GIỎ HÀNG
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["them_gio"])) {
    if (!csrfHopLe($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        exit("Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.");
    }

    $id = (int)($_POST["nid"] ?? 0);
    $qty = (int)($_POST["qty"] ?? 0);

    $q = mysqli_prepare($conn, "SELECT ID_sanpham,tensp,motasanpham,anh,soluong,ID_mathang,gia_100,Gia100g FROM sanpham WHERE ID_sanpham=? AND TrangThai=1");
    mysqli_stmt_bind_param($q, "i", $id);
    mysqli_stmt_execute($q);
    $sp = mysqli_fetch_assoc(mysqli_stmt_get_result($q));
    mysqli_stmt_close($q);

    if ($sp && $qty > 0 && $qty <= (int)$sp["soluong"]) {
        $donVi = ((int)$sp["ID_mathang"] === 6) ? "chai/lon" : "gói";

        $check = mysqli_prepare($conn, "SELECT ID_giohang,soluong_gh FROM giohang WHERE Email_ND=? AND ID_sanpham=? AND cannang_gh=? LIMIT 1");
        mysqli_stmt_bind_param($check, "sis", $email, $id, $donVi);
        mysqli_stmt_execute($check);
        $old = mysqli_fetch_assoc(mysqli_stmt_get_result($check));
        mysqli_stmt_close($check);

        if ($old) {
            $newQty = min((int)$sp["soluong"], (int)$old["soluong_gh"] + $qty);
            $up = mysqli_prepare($conn, "UPDATE giohang SET soluong_gh=? WHERE ID_giohang=?");
            mysqli_stmt_bind_param($up, "ii", $newQty, $old["ID_giohang"]);
            mysqli_stmt_execute($up);
            mysqli_stmt_close($up);
        } else {
            $ins = mysqli_prepare($conn, "INSERT INTO giohang(Tensp_gh,motasp_gh,cannang_gh,soluong_gh,ID_sanpham,anhsp_gh,Email_ND) VALUES(?,?,?,?,?,?,?)");
            mysqli_stmt_bind_param($ins, "sssiiss", $sp["tensp"], $sp["motasanpham"], $donVi, $qty, $id, $sp["anh"], $email);
            mysqli_stmt_execute($ins);
            mysqli_stmt_close($ins);
        }
        header("Location: giohang.php");
        exit;
    } else {
        $thongbao = "Sản phẩm không tồn tại, đã ngừng bán hoặc không đủ tồn kho.";
    }
}

$csrf = csrfToken();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cap_nhat_gio"])) {
    if (!csrfHopLe($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        exit("Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.");
    }

    $cartId = (int)($_POST["id_giohang"] ?? 0);
    $qty = (int)($_POST["soluong"] ?? 0);
    $check = mysqli_prepare(
        $conn,
        "SELECT g.ID_giohang, s.soluong
         FROM giohang g JOIN sanpham s ON s.ID_sanpham = g.ID_sanpham
         WHERE g.ID_giohang = ? AND g.Email_ND = ? AND s.TrangThai = 1"
    );
    mysqli_stmt_bind_param($check, "is", $cartId, $email);
    mysqli_stmt_execute($check);
    $line = mysqli_fetch_assoc(mysqli_stmt_get_result($check));
    mysqli_stmt_close($check);

    if (!$line || $qty < 1 || $qty > (int)$line["soluong"]) {
        $thongbao = "Số lượng không hợp lệ hoặc vượt quá tồn kho.";
    } else {
        $update = mysqli_prepare($conn, "UPDATE giohang SET soluong_gh = ? WHERE ID_giohang = ? AND Email_ND = ?");
        mysqli_stmt_bind_param($update, "iis", $qty, $cartId, $email);
        mysqli_stmt_execute($update);
        mysqli_stmt_close($update);
        header("Location: giohang.php");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["xoa_giohang"])) {
    if (!csrfHopLe($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        exit("Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.");
    }
    $id = (int)($_POST["id_giohang"] ?? 0);
    $del = mysqli_prepare($conn, "DELETE FROM giohang WHERE ID_giohang = ? AND Email_ND = ?");
    mysqli_stmt_bind_param($del, "is", $id, $email);
    mysqli_stmt_execute($del);
    mysqli_stmt_close($del);
    header("Location: giohang.php");
    exit;
}

// ==========================================
// XỬ LÝ ĐẶT HÀNG
// ==========================================

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["dat_hang"])) {
    if (!csrfHopLe($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        exit("Phiên làm việc không hợp lệ. Hãy tải lại trang và thử lại.");
    }

    $hoTen = trim($_POST["hoten"] ?? "");
    $sdt = trim($_POST["sdt"] ?? "");
    $diaChi = trim($_POST["diachi"] ?? "");

    $items = [];
    $itemsStmt = mysqli_prepare(
        $conn,
        "SELECT g.*,s.soluong AS ton,s.gia_100,s.Gia100g,s.TrangThai AS sanpham_trangthai
         FROM giohang g
         JOIN sanpham s ON s.ID_sanpham = g.ID_sanpham
         WHERE g.Email_ND = ?"
    );
    mysqli_stmt_bind_param($itemsStmt, "s", $email);
    mysqli_stmt_execute($itemsStmt);
    $rs = mysqli_stmt_get_result($itemsStmt);

    while ($r = mysqli_fetch_assoc($rs)) {
        $items[] = $r;
    }
    mysqli_stmt_close($itemsStmt);

    $coSanPhamNgungBan = false;
    foreach ($items as $item) {
        if ((int)$item["sanpham_trangthai"] !== 1) {
            $coSanPhamNgungBan = true;
            break;
        }
    }

    if (!$items) {
        $thongbao = "Giỏ hàng đang trống.";
    } elseif ($coSanPhamNgungBan) {
        $thongbao = "Giỏ hàng có sản phẩm đã ngừng bán. Hãy xóa sản phẩm đó trước khi đặt hàng.";
    } elseif ($hoTen === "" || $diaChi === "" || !preg_match('/^[0-9+().\-\s]{8,20}$/', $sdt)) {
        $thongbao = "Vui lòng nhập họ tên, địa chỉ và số điện thoại hợp lệ.";
    } else {
        mysqli_begin_transaction($conn);

        try {
            $tong = 0;
            foreach ($items as $it) {
                $tong += (float)(($it["gia_100"] ?: $it["Gia100g"]) ?: 0)
                    * (int)$it["soluong_gh"];
            }

            $o = mysqli_prepare(
                $conn,
                "INSERT INTO DonHang(Email,HoTen,SoDienThoai,DiaChiGiaoHang,TonKhoDaTru,TongTien,TrangThai)
                 VALUES(?,?,?,?,?,?, 'Chờ xử lý')"
            );
            $stockDeducted = 1;
            mysqli_stmt_bind_param($o, "ssssid", $email, $hoTen, $sdt, $diaChi, $stockDeducted, $tong);
            if (!mysqli_stmt_execute($o)) {
                throw new Exception("Không tạo được đơn hàng.");
            }
            $orderId = mysqli_insert_id($conn);
            mysqli_stmt_close($o);

            $history = mysqli_prepare(
                $conn,
                "INSERT INTO LichSuDonHang(ID_DonHang,TrangThai,GhiChu,MaND) VALUES(?,'Chờ xử lý','Khách hàng tạo đơn',?)"
            );
            $customerId = (int)$_SESSION["MaND"];
            mysqli_stmt_bind_param($history, "ii", $orderId, $customerId);
            if (!mysqli_stmt_execute($history)) {
                throw new Exception("Không ghi được lịch sử đơn hàng.");
            }
            mysqli_stmt_close($history);

            foreach ($items as $it) {
                if ((int)$it["soluong_gh"] > (int)$it["ton"]) {
                    throw new Exception("Tồn kho đã thay đổi. Vui lòng kiểm tra lại.");
                }

                $price = (float)(($it["gia_100"] ?: $it["Gia100g"]) ?: 0);

                $detail = mysqli_prepare(
                    $conn,
                    "INSERT INTO ChiTietDonHang(ID_DonHang,ID_SanPham,TenSanPham,KichThuoc,Gia,SoLuong)
                     VALUES(?,?,?,?,?,?)"
                );
                mysqli_stmt_bind_param(
                    $detail,
                    "iissdi",
                    $orderId,
                    $it["ID_sanpham"],
                    $it["Tensp_gh"],
                    $it["cannang_gh"],
                    $price,
                    $it["soluong_gh"]
                );
                if (!mysqli_stmt_execute($detail)) {
                    throw new Exception("Không lưu được chi tiết đơn hàng.");
                }
                mysqli_stmt_close($detail);

                $stock = mysqli_prepare(
                    $conn,
                    "UPDATE sanpham SET soluong=soluong-?
                     WHERE ID_sanpham=? AND soluong>=?"
                );
                mysqli_stmt_bind_param(
                    $stock,
                    "iii",
                    $it["soluong_gh"],
                    $it["ID_sanpham"],
                    $it["soluong_gh"]
                );
                mysqli_stmt_execute($stock);

                if (mysqli_stmt_affected_rows($stock) !== 1) {
                    mysqli_stmt_close($stock);
                    throw new Exception("Không đủ tồn kho cho " . $it["Tensp_gh"]);
                }
                mysqli_stmt_close($stock);
            }

            $addressCheck = mysqli_prepare(
                $conn,
                "SELECT ID_diachi FROM DiaChiNguoiDung
                 WHERE Email_ND = ? AND DienThoai = ? AND DiaChi = ? LIMIT 1"
            );
            mysqli_stmt_bind_param($addressCheck, "sss", $email, $sdt, $diaChi);
            mysqli_stmt_execute($addressCheck);
            $existingAddress = mysqli_fetch_assoc(mysqli_stmt_get_result($addressCheck));
            mysqli_stmt_close($addressCheck);
            if ($existingAddress) {
                $addr = mysqli_prepare($conn, "UPDATE DiaChiNguoiDung SET HoTen = ? WHERE ID_diachi = ? AND Email_ND = ?");
                $addressId = (int)$existingAddress["ID_diachi"];
                mysqli_stmt_bind_param($addr, "sis", $hoTen, $addressId, $email);
                mysqli_stmt_execute($addr);
                mysqli_stmt_close($addr);
            } else {
                $addr = mysqli_prepare(
                    $conn,
                    "INSERT INTO DiaChiNguoiDung(Email_ND,HoTen,DienThoai,DiaChi) VALUES(?,?,?,?)"
                );
                mysqli_stmt_bind_param($addr, "ssss", $email, $hoTen, $sdt, $diaChi);
                mysqli_stmt_execute($addr);
                mysqli_stmt_close($addr);
            }

            $clear = mysqli_prepare($conn, "DELETE FROM giohang WHERE Email_ND=?");
            mysqli_stmt_bind_param($clear, "s", $email);
            if (!mysqli_stmt_execute($clear)) {
                throw new Exception("Không thể làm trống giỏ hàng.");
            }
            mysqli_stmt_close($clear);

            mysqli_commit($conn);
            header("Location: giohang.php?success=" . $orderId);
            exit;
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $thongbao = "Chưa thể đặt hàng: " . $e->getMessage();
        }
    }
}

$savedAddresses = [];
$saved = mysqli_prepare($conn, "SELECT HoTen, DienThoai, DiaChi FROM DiaChiNguoiDung WHERE Email_ND = ? ORDER BY ID_diachi DESC LIMIT 5");
mysqli_stmt_bind_param($saved, "s", $email);
mysqli_stmt_execute($saved);
$savedRes = mysqli_stmt_get_result($saved);
while ($addrRow = mysqli_fetch_assoc($savedRes)) {
    $savedAddresses[] = $addrRow;
}
mysqli_stmt_close($saved);
$savedAddress = $savedAddresses[0] ?? null;

$cartItems = [];
$cart = mysqli_prepare(
    $conn,
    "SELECT g.*,s.anh AS sp_anh,s.gia_100,s.Gia100g,s.soluong,s.TrangThai AS sanpham_trangthai
     FROM giohang g
     LEFT JOIN sanpham s ON s.ID_sanpham=g.ID_sanpham
     WHERE g.Email_ND=?
     ORDER BY g.ID_giohang DESC"
);
mysqli_stmt_bind_param($cart, "s", $email);
mysqli_stmt_execute($cart);
$rsCart = mysqli_stmt_get_result($cart);
while ($row = mysqli_fetch_assoc($rsCart)) {
    $cartItems[] = $row;
}
mysqli_stmt_close($cart);

$tongTien = 0;
$tieuDe = "Giỏ hàng - Cửa hàng Snack";
require_once __DIR__ . "/components/header.php";
?>

<style>
.success-page {
    padding: 40px 15px 56px;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}
.success-card {
    width: 100%;
    max-width: 600px;
    padding: 36px;
    background: #ffffff;
    border: 1px solid #f0e7df;
    border-radius: 24px;
    box-shadow: 0 15px 45px rgba(70, 40, 20, .07);
    text-align: center;
}
.success-icon {
    width: 76px;
    height: 76px;
    margin: 0 auto 20px;
    background: #e6f8ee;
    color: #17a568;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    box-shadow: 0 0 0 9px #f3fbf6;
}
.success-card h1 { color: #251f1b; font-size: 27px; margin: 0 0 10px; }
.success-subtitle { color: #796e67; font-size: 14px; line-height: 1.7; margin: 0 0 24px; }
.success-order-code {
    padding: 18px 20px;
    background: #fff5ef;
    border: 1px solid #ffe4d6;
    border-radius: 14px;
    text-align: left;
    margin-bottom: 22px;
}
.success-order-code small { color: #9b8175; font-size: 11px; font-weight: 700; letter-spacing: 1.4px; }
.success-order-info { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-top: 6px; }
.success-order-info strong { color: #ec5936; font-size: 28px; }
</style>

<?php if ($datHangThanhCong) { ?>
    <main class="success-page">
        <div class="success-card">
            <div class="success-icon"><i class="fa-solid fa-check"></i></div>
            <h1>Đặt hàng thành công!</h1>
            <p class="success-subtitle">
                Cảm ơn bạn đã tin tưởng và mua sắm tại BTEC Snack Shop.
                Đơn hàng của bạn đã được ghi nhận và đang chờ xử lý.
            </p>

            <div class="success-order-code">
                <small>MÃ ĐƠN HÀNG</small>
                <div class="success-order-info">
                    <strong>#<?php echo (int)$maDonHang; ?></strong>
                    <span class="status-badge badge-done"><i class="fa-solid fa-check"></i> Đã đặt hàng</span>
                </div>
            </div>

            <div style="display:flex; flex-wrap:wrap; gap:10px; justify-content:center;">
                <a href="donhang_cuatoi.php?id=<?php echo (int)$maDonHang; ?>" class="btn-ui btn-secondary">
                    <i class="fa-solid fa-receipt"></i> Xem chi tiết đơn hàng
                </a>
                <a href="index.php" class="btn-ui btn-primary">
                    <i class="fa-solid fa-bag-shopping"></i> Tiếp tục mua sắm
                </a>
            </div>
        </div>
    </main>
<?php } else { ?>
    <main class="subpage">
        <div class="page-head">
            <div>
                <h1>Giỏ hàng của bạn</h1>
                <p>Kiểm tra sản phẩm và nhập thông tin nhận hàng để hoàn tất đơn</p>
            </div>
            <div class="page-head-actions">
                <a class="btn-ui btn-outline" href="index.php"><i class="fa-solid fa-arrow-left"></i> Tiếp tục mua sắm</a>
                <a class="btn-ui btn-secondary" href="donhang_cuatoi.php"><i class="fa-solid fa-receipt"></i> Đơn hàng của tôi</a>
            </div>
        </div>

        <?php if ($thongbao !== "") { ?>
            <div class="alert-ui alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span><?php echo e($thongbao); ?></span>
            </div>
        <?php } ?>

        <?php if (empty($cartItems)) { ?>
            <div class="ui-card empty-state">
                <i class="fa-solid fa-basket-shopping"></i>
                <h3>Giỏ hàng của bạn đang trống</h3>
                <p>Hãy chọn vài món ăn vặt hấp dẫn để thêm vào giỏ nhé!</p>
                <a class="btn-ui btn-primary" href="index.php">Khám phá cửa hàng</a>
            </div>
        <?php } else { ?>
            <div class="cart-layout">
                <section>
                    <?php foreach ($cartItems as $it) {
                        $price = (float)(($it["gia_100"] ?: $it["Gia100g"]) ?: 0);
                        $line = $price * (int)$it["soluong_gh"];
                        $tongTien += $line;
                        $thumb = trim((string)($it["sp_anh"] ?: $it["anhsp_gh"] ?: ""));
                        $isActive = (int)$it["sanpham_trangthai"] === 1;
                    ?>
                        <article class="cart-item-card">
                            <?php if ($thumb !== "") { ?>
                                <img class="cart-item-thumb" src="<?php echo e($thumb); ?>" alt="<?php echo e($it["Tensp_gh"]); ?>">
                            <?php } else { ?>
                                <div class="cart-item-thumb" style="display:flex;align-items:center;justify-content:center;color:#d6b9a6;">
                                    <i class="fa-solid fa-cookie-bite"></i>
                                </div>
                            <?php } ?>

                            <div class="cart-item-meta">
                                <h3><?php echo e($it["Tensp_gh"]); ?></h3>
                                <div class="unit-label">Đơn vị: <?php echo e($it["cannang_gh"]); ?> &middot; Đơn giá: <?php echo tien($price); ?></div>
                                <?php if (!$isActive) { ?>
                                    <div style="margin-top:6px;"><span class="status-badge badge-cancel">Sản phẩm đã ngừng bán</span></div>
                                <?php } ?>
                                <div class="cart-item-price"><?php echo tien($line); ?></div>
                            </div>

                            <div class="cart-item-controls">
                                <form method="post" class="cart-qty-inline">
                                    <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                                    <input type="hidden" name="id_giohang" value="<?php echo (int)$it["ID_giohang"]; ?>">
                                    <input type="number" name="soluong" min="1" max="<?php echo max(1, (int)$it["soluong"]); ?>" value="<?php echo (int)$it["soluong_gh"]; ?>" required aria-label="Số lượng">
                                    <button type="submit" name="cap_nhat_gio" value="1" class="btn-ui btn-secondary btn-sm" <?php echo !$isActive ? "disabled" : ""; ?>>Cập nhật</button>
                                </form>

                                <form method="post" onsubmit="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">
                                    <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">
                                    <input type="hidden" name="id_giohang" value="<?php echo (int)$it["ID_giohang"]; ?>">
                                    <button type="submit" name="xoa_giohang" value="1" class="btn-ui btn-danger btn-sm">
                                        <i class="fa-solid fa-trash-can"></i> Xóa
                                    </button>
                                </form>
                            </div>
                        </article>
                    <?php } ?>
                </section>

                <aside class="ui-card cart-summary-card">
                    <h2 class="ui-card-title"><i class="fa-solid fa-truck-fast"></i> Thông tin nhận hàng</h2>

                    <div class="summary-total-row">
                        <span>Tổng thanh toán (COD)</span>
                        <strong><?php echo tien($tongTien); ?></strong>
                    </div>

                    <?php if (count($savedAddresses) > 1) { ?>
                        <div style="margin-bottom:14px;">
                            <div style="font-size:12px;font-weight:700;color:#6f6158;margin-bottom:8px;">Chọn nhanh địa chỉ đã lưu:</div>
                            <div class="address-picker">
                                <?php foreach ($savedAddresses as $addrItem) { ?>
                                    <button
                                        type="button"
                                        class="address-chip"
                                        onclick="chonDiaChi(this)"
                                        data-name="<?php echo e($addrItem["HoTen"]); ?>"
                                        data-phone="<?php echo e($addrItem["DienThoai"]); ?>"
                                        data-address="<?php echo e($addrItem["DiaChi"]); ?>"
                                    >
                                        <strong><?php echo e($addrItem["HoTen"]); ?> · <?php echo e($addrItem["DienThoai"]); ?></strong>
                                        <span><?php echo e($addrItem["DiaChi"]); ?></span>
                                    </button>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>

                    <form method="post">
                        <input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">

                        <div class="ui-field">
                            <label for="checkout-name">Họ và tên</label>
                            <input id="checkout-name" class="ui-input" name="hoten" maxlength="100" required value="<?php echo e($_POST["hoten"] ?? ($savedAddress["HoTen"] ?? $_SESSION["HoTen"] ?? "")); ?>">
                        </div>

                        <div class="ui-field">
                            <label for="checkout-phone">Số điện thoại</label>
                            <input id="checkout-phone" class="ui-input" name="sdt" type="tel" maxlength="20" required value="<?php echo e($_POST["sdt"] ?? ($savedAddress["DienThoai"] ?? "")); ?>">
                        </div>

                        <div class="ui-field">
                            <label for="checkout-address">Địa chỉ nhận hàng</label>
                            <input id="checkout-address" class="ui-input" name="diachi" maxlength="255" required value="<?php echo e($_POST["diachi"] ?? ($savedAddress["DiaChi"] ?? "")); ?>">
                        </div>

                        <button name="dat_hang" value="1" class="btn-ui btn-primary" style="width:100%;">
                            <i class="fa-solid fa-bag-shopping"></i> Xác nhận đặt hàng
                        </button>
                    </form>
                </aside>
            </div>
        <?php } ?>
    </main>

    <script>
    function chonDiaChi(btn) {
        document.getElementById("checkout-name").value = btn.dataset.name || "";
        document.getElementById("checkout-phone").value = btn.dataset.phone || "";
        document.getElementById("checkout-address").value = btn.dataset.address || "";
    }
    </script>
<?php } ?>

<?php require_once __DIR__ . "/components/footer.php"; ?>
