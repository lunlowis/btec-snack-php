
<?php
// ==========================================
// CHUYÊN TRANG SẢN PHẨM ĐƯỢC QUAN TÂM
// ==========================================

require_once __DIR__ . "/config/connect.php";

$tieuDe = "Sản phẩm được quan tâm";

// Lấy 5 sản phẩm có lượt xem cao nhất
$dsHot = array();

$sql = "SELECT
            s.*,
            m.tenhang,
            COALESCE(l.LuotXem, 0) AS luot_xem
        FROM sanpham s
        LEFT JOIN mathang m
            ON s.ID_mathang = m.ID_mathang
        LEFT JOIN luotxem_sanpham l
            ON s.ID_sanpham = l.ID_sanpham
        WHERE s.TrangThai = 1
        ORDER BY luot_xem DESC, s.ID_sanpham DESC
        LIMIT 5";

$kq = mysqli_query($conn, $sql);

if ($kq) {
    while ($dong = mysqli_fetch_assoc($kq)) {
        $dsHot[] = $dong;
    }
}

// Chuẩn bị sản phẩm nổi bật
$sanPhamNoiBat = count($dsHot) > 0 ? $dsHot[0] : null;

require_once __DIR__ . "/components/header.php";
?>

<style>
/* =================================
   CHUYÊN TRANG SNACK MAGAZINE
================================= */

.hot-page {
    max-width: 1240px;
    margin: 35px auto 55px;
    padding: 0 22px;
    color: #202735;
}

/* Tiêu đề */

.hot-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #202735;
    padding-bottom: 22px;
    margin-bottom: 28px;
}

.hot-header-left {
    border-left: 5px solid #ef5142;
    padding-left: 17px;
}

.hot-label-top {
    color: #ef5142;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 7px;
}

.hot-header h1 {
    font-size: 32px;
    font-weight: 850;
    letter-spacing: -1px;
    margin: 0;
}

.hot-header p {
    color: #828997;
    font-size: 14px;
    margin: 8px 0 0;
}

.hot-header-right {
    color: #9299a5;
    font-size: 12px;
    text-align: right;
}

/* Thanh giới thiệu */

.hot-intro {
    background: #fff5f2;
    border-radius: 12px;
    padding: 17px 22px;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 13px;
}

.hot-intro-icon {
    width: 43px;
    height: 43px;
    background: #ffe2dc;
    color: #ed5142;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 19px;
    flex-shrink: 0;
}

.hot-intro strong {
    display: block;
    font-size: 14px;
    margin-bottom: 4px;
}

.hot-intro span {
    color: #858b97;
    font-size: 12px;
}

/* Bố cục chính */

.hot-main {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(300px, 1fr);
    gap: 25px;
    align-items: start;
}

/* Sản phẩm nổi bật */

.hot-feature {
    background: #fff;
    border: 1px solid #eceef2;
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 5px 22px rgba(30, 40, 60, .045);
}

.hot-feature-image-wrap {
    position: relative;
    background: #f2f3f5;
    overflow: hidden;
}

.hot-feature-image {
    display: block;
    width: 100%;
    height: 365px;
    object-fit: cover;
    transition: transform .5s ease;
}

.hot-feature:hover .hot-feature-image {
    transform: scale(1.035);
}

.hot-feature-badge {
    position: absolute;
    top: 18px;
    left: 18px;
    background: #ef5142;
    color: white;
    padding: 9px 14px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .5px;
}

.hot-feature-content {
    padding: 25px;
}

.hot-category {
    color: #ef5142;
    font-size: 12px;
    font-weight: 750;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hot-feature-content h2 {
    font-size: 27px;
    line-height: 1.35;
    margin: 12px 0;
    font-weight: 800;
}

.hot-feature-content h2 a {
    color: #202735;
    text-decoration: none;
}

.hot-feature-content h2 a:hover {
    color: #ef5142;
}

.hot-description {
    color: #7b8493;
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 20px;
}

.hot-feature-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    border-top: 1px solid #eff0f3;
    padding-top: 17px;
}

.hot-views {
    color: #ef5142;
    font-size: 13px;
    font-weight: 750;
}

.hot-detail-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #202735;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    padding: 11px 16px;
    font-size: 12px;
    font-weight: 700;
    transition: .2s;
}

.hot-detail-link:hover {
    background: #ef5142;
    color: white;
}

/* Bảng xếp hạng */

.hot-ranking {
    background: #fff;
    border: 1px solid #eceef2;
    border-radius: 17px;
    padding: 23px;
    box-shadow: 0 5px 22px rgba(30, 40, 60, .045);
}

.hot-ranking-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #eceef2;
    padding-bottom: 17px;
    margin-bottom: 5px;
}

.hot-ranking-heading h3 {
    margin: 0;
    font-size: 19px;
    font-weight: 800;
}

.hot-ranking-heading span {
    font-size: 10px;
    color: #ef5142;
    font-weight: 800;
    letter-spacing: 1px;
}

.hot-rank-item {
    display: grid;
    grid-template-columns: 28px 78px minmax(0, 1fr);
    gap: 12px;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid #f0f1f4;
}

.hot-rank-item:last-child {
    border-bottom: none;
}

.hot-rank-number {
    font-size: 20px;
    font-weight: 900;
    color: #aeb4be;
    text-align: center;
}

.hot-rank-item:nth-child(2) .hot-rank-number {
    color: #ef5142;
}

.hot-rank-image {
    width: 78px;
    height: 72px;
    object-fit: cover;
    border-radius: 9px;
    background: #f1f2f4;
}

.hot-rank-info {
    min-width: 0;
}

.hot-rank-info a {
    color: #293344;
    text-decoration: none;
    font-size: 13px;
    font-weight: 750;
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.hot-rank-info a:hover {
    color: #ef5142;
}

.hot-rank-info small {
    display: block;
    color: #969daa;
    font-size: 11px;
    margin-top: 7px;
}

/* Chú thích cuối trang */

.hot-footer-note {
    margin-top: 28px;
    background: #f7f8fa;
    border-radius: 12px;
    padding: 20px 23px;
    display: flex;
    gap: 13px;
    align-items: flex-start;
}

.hot-footer-note i {
    color: #ef5142;
    font-size: 18px;
    margin-top: 2px;
}

.hot-footer-note strong {
    display: block;
    font-size: 13px;
    margin-bottom: 5px;
}

.hot-footer-note p {
    color: #828a98;
    font-size: 12px;
    line-height: 1.7;
    margin: 0;
}

/* Không có dữ liệu */

.hot-empty {
    background: #fff;
    border: 1px solid #eceef2;
    padding: 65px 20px;
    text-align: center;
    border-radius: 16px;
}

.hot-empty i {
    font-size: 38px;
    color: #ef5142;
}

.hot-empty h3 {
    margin: 15px 0 8px;
}

.hot-empty p {
    color: #858d9a;
    font-size: 13px;
}

/* Responsive */

@media (max-width: 850px) {
    .hot-main {
        grid-template-columns: 1fr;
    }

    .hot-feature-image {
        height: 300px;
    }
}

@media (max-width: 550px) {
    .hot-page {
        padding: 0 12px;
        margin-top: 20px;
    }

    .hot-header {
        align-items: flex-start;
    }

    .hot-header h1 {
        font-size: 25px;
    }

    .hot-header-right {
        display: none;
    }

    .hot-feature-image {
        height: 230px;
    }

    .hot-feature-content {
        padding: 18px;
    }

    .hot-feature-content h2 {
        font-size: 21px;
    }

    .hot-ranking {
        padding: 17px;
    }

    .hot-rank-item {
        grid-template-columns: 24px 65px minmax(0, 1fr);
        gap: 9px;
    }

    .hot-rank-image {
        width: 65px;
        height: 62px;
    }
}
</style>

<div class="hot-page">

    <!-- TIÊU ĐỀ CHUYÊN MỤC -->
    <div class="hot-header">
        <div class="hot-header-left">
            <div class="hot-label-top">
                SNACK MAGAZINE
            </div>

            <h1>Sản phẩm được quan tâm</h1>

            <p>Khám phá những món ăn vặt đang được yêu thích tại cửa hàng.</p>
        </div>

        <div class="hot-header-right">
            <i class="fa-solid fa-chart-line"></i>
            BẢNG XẾP HẠNG SẢN PHẨM
        </div>
    </div>

    <!-- GIỚI THIỆU -->
    <div class="hot-intro">
        <div class="hot-intro-icon">
            <i class="fa-solid fa-fire"></i>
        </div>

        <div>
            <strong>Xu hướng ăn vặt hôm nay</strong>
            <span>
                Những sản phẩm được khách hàng quan tâm nhiều nhất
                sẽ xuất hiện tại chuyên mục này.
            </span>
        </div>
    </div>

    <?php if ($sanPhamNoiBat) { ?>

        <div class="hot-main">

            <!-- SẢN PHẨM HOT NHẤT -->
            <section class="hot-feature">

                <div class="hot-feature-image-wrap">

                    <a href="components/chitiet.php?nid=<?php echo (int)$sanPhamNoiBat["ID_sanpham"]; ?>">
                        <img
                            class="hot-feature-image"
                            src="<?php echo e($sanPhamNoiBat["anh"]); ?>"
                            alt="<?php echo e($sanPhamNoiBat["tensp"]); ?>"
                        >
                    </a>

                    <div class="hot-feature-badge">
                        <i class="fa-solid fa-crown"></i>
                        TOP 1 SẢN PHẨM HOT
                    </div>

                </div>

                <div class="hot-feature-content">

                    <div class="hot-category">
                        <?php echo e($sanPhamNoiBat["tenhang"] ?? "Đồ ăn vặt"); ?>
                    </div>

                    <h2>
                        <a href="components/chitiet.php?nid=<?php echo (int)$sanPhamNoiBat["ID_sanpham"]; ?>">
                            <?php echo e($sanPhamNoiBat["tensp"]); ?>
                        </a>
                    </h2>

                    <div class="hot-description">
                        <?php
                        $moTa = trim(strip_tags($sanPhamNoiBat["motasanpham"] ?? ""));

                        if ($moTa !== "") {
                            echo e(mb_strimwidth($moTa, 0, 230, "...", "UTF-8"));
                        } else {
                            echo "Khám phá sản phẩm đang được nhiều khách hàng quan tâm tại cửa hàng.";
                        }
                        ?>
                    </div>

                    <div class="hot-feature-footer">

                        <div class="hot-views">
                            <i class="fa-regular fa-eye"></i>
                            <?php echo number_format((int)$sanPhamNoiBat["luot_xem"]); ?>
                            lượt xem
                        </div>

                        <a
                            class="hot-detail-link"
                            href="components/chitiet.php?nid=<?php echo (int)$sanPhamNoiBat["ID_sanpham"]; ?>"
                        >
                            Khám phá sản phẩm
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </section>

            <!-- BẢNG XẾP HẠNG -->
            <aside class="hot-ranking">

                <div class="hot-ranking-heading">
                    <h3>Bảng xếp hạng</h3>
                    <span>TOP 5</span>
                </div>

                <?php foreach ($dsHot as $i => $sp) { ?>

                    <div class="hot-rank-item">

                        <div class="hot-rank-number">
                            <?php echo $i + 1; ?>
                        </div>

                        <a href="components/chitiet.php?nid=<?php echo (int)$sp["ID_sanpham"]; ?>">
                            <img
                                class="hot-rank-image"
                                src="<?php echo e($sp["anh"]); ?>"
                                alt="<?php echo e($sp["tensp"]); ?>"
                            >
                        </a>

                        <div class="hot-rank-info">

                            <a href="components/chitiet.php?nid=<?php echo (int)$sp["ID_sanpham"]; ?>">
                                <?php echo e($sp["tensp"]); ?>
                            </a>

                            <small>
                                <i class="fa-regular fa-eye"></i>
                                <?php echo number_format((int)$sp["luot_xem"]); ?>
                                lượt xem
                            </small>

                        </div>

                    </div>

                <?php } ?>

            </aside>

        </div>

    <?php } else { ?>

        <div class="hot-empty">
            <i class="fa-solid fa-box-open"></i>
            <h3>Chưa có sản phẩm</h3>
            <p>Hiện tại cửa hàng chưa có sản phẩm để xếp hạng.</p>
        </div>

    <?php } ?>

    <!-- THÔNG TIN CUỐI TRANG -->
    <div class="hot-footer-note">
        <i class="fa-solid fa-circle-info"></i>

        <div>
            <strong>Về bảng xếp hạng sản phẩm</strong>

            <p>
                Thứ hạng được sắp xếp dựa trên tổng lượt xem của
                sản phẩm trên website. Dữ liệu được cập nhật khi
                khách hàng truy cập trang chi tiết sản phẩm.
            </p>
        </div>
    </div>

</div>

<?php require_once __DIR__ . "/components/footer.php"; ?>
