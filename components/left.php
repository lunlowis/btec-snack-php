<div class="left">
    <h2>Danh mục sản phẩm</h2>
    <!-- Đổi danh mục thì gửi lại trang chủ bằng GET -->
    <form method="get" action="index.php" class="category-form">
        <?php if ($tuKhoa !== "") { ?><input type="hidden" name="timkiem" value="<?php echo e($tuKhoa); ?>"><?php } ?>
        <?php if ($mucGia !== "") { ?><input type="hidden" name="mucgia" value="<?php echo e($mucGia); ?>"><?php } ?>
        <?php if ($sapXep !== "") { ?><input type="hidden" name="sapxep" value="<?php echo e($sapXep); ?>"><?php } ?>
        <select class="center-ddl" name="danhmuc" onchange="this.form.submit()">
            <option value="0">-- Tất cả sản phẩm --</option>
            <?php foreach ($dsMatHang as $mh) { ?>
                <option value="<?php echo (int)$mh["ID_mathang"]; ?>"
                    <?php if ($idDanhMuc == (int)$mh["ID_mathang"]) echo "selected"; ?>>
                    <?php echo e($mh["tenhang"]); ?>
                </option>
            <?php } ?>
        </select>
    </form>

    <h2>Lọc theo giá</h2>
    <form method="get" action="index.php" class="filter-form" id="product-filter-form">
        <?php if ($tuKhoa !== "") { ?><input type="hidden" name="timkiem" value="<?php echo e($tuKhoa); ?>"><?php } ?>
        <?php if ($idDanhMuc > 0) { ?><input type="hidden" name="danhmuc" value="<?php echo $idDanhMuc; ?>"><?php } ?>
        <div class="filter-field">
            <label for="mucgia">Khoảng giá</label>
            <select id="mucgia" name="mucgia">
            <option value="">Tất cả mức giá</option>
            <option value="1" <?php echo ($mucGia === "1" ? "selected" : ""); ?>>Dưới 20.000đ</option>
            <option value="2" <?php echo ($mucGia === "2" ? "selected" : ""); ?>>20.000đ – 50.000đ</option>
            <option value="3" <?php echo ($mucGia === "3" ? "selected" : ""); ?>>Trên 50.000đ</option>
            </select>
        </div>
        <div class="filter-field">
            <label for="sapxep">Sắp xếp sản phẩm</label>
            <select id="sapxep" name="sapxep">
            <option value="moinhat" <?php echo ($sapXep === "moinhat" ? "selected" : ""); ?>>Mới nhất</option>
            <option value="giatang" <?php echo ($sapXep === "giatang" ? "selected" : ""); ?>>Giá thấp đến cao</option>
            <option value="giagiam" <?php echo ($sapXep === "giagiam" ? "selected" : ""); ?>>Giá cao đến thấp</option>
            <option value="az" <?php echo ($sapXep === "az" ? "selected" : ""); ?>>Tên A – Z</option>
            </select>
        </div>
        <div class="filter-actions">
            <button class="filter-submit" type="submit"><i class="fa-solid fa-filter"></i> Áp dụng bộ lọc</button>
            <a class="filter-reset" href="index.php">Xóa bộ lọc</a>
        </div>
    </form>

    <h2>Mua nhanh</h2>
    <div id="pnlThongBaoSanPham" style="display:none;">
        Sản phẩm bạn đã chọn: <b id="lblTenSanPhamDaChon"></b>
    </div>
    <input id="txtSoLuong" class="qty-box" type="number" min="1" value="1" placeholder="Số lượng">

    <h2>Thanh toán</h2>
    <div>
        Tổng tiền của bạn:
        <span id="lblTongTien">0 VND</span>
    </div>
    <br>
    <button id="btnMua" class="buy-button" type="button">Mua ngay</button>
</div>
