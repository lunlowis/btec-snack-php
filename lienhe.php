<?php
require_once __DIR__ . "/config/connect.php";

$tieuDe = "Liên hệ - Cửa hàng Snack";
require_once __DIR__ . "/components/header.php";
?>

<main class="subpage-narrow">
    <section class="contact-hero">
        <div class="detail-category-pill"><i class="fa-solid fa-headset"></i> HỖ TRỢ KHÁCH HÀNG</div>
        <h1>Liên hệ với BTEC Snack Shop</h1>
        <p>
            Nếu bạn có thắc mắc về sản phẩm, tình trạng đơn hàng hoặc muốn đặt số lượng lớn cho sự kiện,
            đội ngũ của chúng tôi luôn sẵn sàng hỗ trợ nhanh chóng.
        </p>
    </section>

    <section class="contact-cards-grid">
        <div class="contact-info-card">
            <div class="contact-icon-box"><i class="fa-solid fa-store"></i></div>
            <h3>Cửa hàng</h3>
            <p>BTEC Snack Shop — Chuyên đồ ăn vặt, trái cây sấy, đồ khô và thức uống giải khát.</p>
        </div>

        <div class="contact-info-card">
            <div class="contact-icon-box"><i class="fa-solid fa-location-dot"></i></div>
            <h3>Địa chỉ</h3>
            <p>Cơ sở BTEC FPT — Khu vực hỗ trợ giao hàng nhanh nội thành.</p>
        </div>

        <div class="contact-info-card">
            <div class="contact-icon-box"><i class="fa-solid fa-phone-volume"></i></div>
            <h3>Điện thoại &amp; Zalo</h3>
            <p>0934 240 366<br>Hỗ trợ từ 08:00 – 21:00 mỗi ngày</p>
        </div>

        <div class="contact-info-card">
            <div class="contact-icon-box"><i class="fa-solid fa-envelope"></i></div>
            <h3>Email hỗ trợ</h3>
            <p>support@btecsnack.local<br>Phản hồi trong vòng 24 giờ</p>
        </div>
    </section>

    <div class="ui-card" style="margin-top:24px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px;">
        <div>
            <strong style="display:block; font-size:16px; color:#261f1b;">Cần kiểm tra đơn hàng đã đặt?</strong>
            <span style="color:#786c64; font-size:14px;">Xem trạng thái giao hàng và lịch sử xử lý ngay trong tài khoản của bạn.</span>
        </div>
        <div class="page-head-actions">
            <a class="btn-ui btn-secondary" href="<?php echo e(appUrl("donhang_cuatoi.php")); ?>">
                <i class="fa-solid fa-receipt"></i> Đơn hàng của tôi
            </a>
            <a class="btn-ui btn-primary" href="<?php echo e(appUrl("index.php")); ?>">
                <i class="fa-solid fa-bag-shopping"></i> Mua sắm ngay
            </a>
        </div>
    </div>
</main>

<?php require_once __DIR__ . "/components/footer.php"; ?>
