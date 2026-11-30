
<div class="right">
    <h2 class="section-title">Khám phá đồ ăn vặt <span style="color:#ff6b35;">hot nhất</span></h2>
    <?php if (count($dsSanPham) == 0) { ?>
        <p class="empty-products">Chưa tìm thấy sản phẩm phù hợp. Bạn thử chọn danh mục khác nhé!</p>
    <?php } ?>

    <?php foreach ($dsSanPham as $sp) { ?>
        <div class="item-datalist"
             data-id="<?php echo (int)$sp["ID_sanpham"]; ?>"
             data-name="<?php echo e($sp["tensp"]); ?>"
             data-price="<?php echo (float)(($sp["gia_100"] ?: $sp["Gia100g"]) ?: 0); ?>"
             data-stock="<?php echo (int)$sp["soluong"]; ?>">

            <a href="components/chitiet.php?nid=<?php echo (int)$sp["ID_sanpham"]; ?>">
                <?php $duongDanAnh = trim($sp["anh"]); ?>
                <img class="product-img"
                     src="<?php echo e($duongDanAnh); ?>"
                     alt="<?php echo e($sp["tensp"]); ?>">
            </a>

            <b><?php echo e($sp["tensp"]); ?></b>
            <div class="product-price"><?php echo tien(($sp["gia_100"] ?: $sp["Gia100g"]) ?: 0); ?></div>
            <p><?php echo e(moTaNgan($sp["motasanpham"], 115)); ?></p>
        </div>
    <?php } ?>
</div>

<script>
var daLogin = "<?php echo daDangNhap() ? "1" : "0"; ?>";
var csrf = "<?php echo e(csrfToken()); ?>";
var selectedId = "";
var selectedName = "";
var selectedPrice = 0;
var selectedStock = 0;

document.querySelectorAll(".item-datalist").forEach(function (item) {
    item.addEventListener("click", function (event) {
        if (event.target.closest("a")) return;
        document.querySelectorAll(".item-datalist").forEach(function (p) { p.classList.remove("selected"); });
        this.classList.add("selected");
        selectedId = this.dataset.id;
        selectedName = this.dataset.name;
        selectedPrice = Number(this.dataset.price || 0);
        selectedStock = Number(this.dataset.stock || 0);
        document.getElementById("lblTenSanPhamDaChon").innerText = selectedName;
        document.getElementById("pnlThongBaoSanPham").style.display = "block";
        tinhTongTien();
    });
});
document.getElementById("txtSoLuong").addEventListener("input", tinhTongTien);
function tinhTongTien() {
    var qty = Math.max(1, parseInt(document.getElementById("txtSoLuong").value || "1", 10));
    document.getElementById("lblTongTien").innerText = (selectedPrice * qty).toLocaleString("vi-VN") + " VND";
}
document.getElementById("btnMua").addEventListener("click", function () {
    if (!selectedId) { alert("Vui lòng chọn sản phẩm."); return; }
    var qty = parseInt(document.getElementById("txtSoLuong").value || "1", 10);
    if (!Number.isInteger(qty) || qty < 1) { alert("Số lượng không hợp lệ."); return; }
    if (qty > selectedStock) { alert("Số lượng vượt quá tồn kho."); return; }
    if (daLogin !== "1") {
        window.location.href = "dangnhap.php?returnUrl=" + encodeURIComponent("index.php");
        return;
    }
    var form = document.createElement("form");
    form.method = "post";
    form.action = "giohang.php";
    [["them_gio", "1"], ["nid", selectedId], ["qty", String(qty)], ["csrf_token", csrf]].forEach(function (entry) {
        var input = document.createElement("input");
        input.type = "hidden";
        input.name = entry[0];
        input.value = entry[1];
        form.appendChild(input);
    });
    document.body.appendChild(form);
    form.submit();
});
</script>
