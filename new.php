<div class="page-box">
    <h1 style="text-align:center; color:#0066cc;">Thông tin sản phẩm đang được quan tâm:</h1>

    <?php foreach ($dsMoi as $sp) { ?>
        <div class="item-box">
            <a href="components/chitiet.php?nid=<?php echo (int)$sp["ID_sanpham"]; ?>">
                <img class="sp-img" src="<?php echo e($sp["anh"]); ?>" alt="">
            </a>
            <a class="sp-name" href="components/chitiet.php?nid=<?php echo (int)$sp["ID_sanpham"]; ?>"><?php echo e($sp["tensp"]); ?></a>
        </div>
    <?php } ?>

    <?php foreach ($dsNhom as $nhom) { ?>
        <div>
            <span class="category-title"><?php echo e($nhom["tenhang"]); ?></span>
            <?php if ($nhom["tin1"]) { ?>
                <div class="single-news">
                    <a href="components/chitiet.php?nid=<?php echo (int)$nhom["tin1"]["ID_sanpham"]; ?>">
                        <img src="<?php echo e($nhom["tin1"]["anh"]); ?>" height="150" width="200" alt="">
                    </a>
                    <div>
                        <a class="sp-name" href="components/chitiet.php?nid=<?php echo (int)$nhom["tin1"]["ID_sanpham"]; ?>"><?php echo e($nhom["tin1"]["tensp"]); ?></a>
                        <div class="sp-desc"><?php echo e($nhom["tin1"]["motasanpham"]); ?></div>
                    </div>
                </div>
            <?php } ?>
            <?php foreach ($nhom["tin5"] as $sp) { ?>
                <div class="mini-item">
                    <a href="components/chitiet.php?nid=<?php echo (int)$sp["ID_sanpham"]; ?>">
                        <img src="<?php echo e($sp["anh"]); ?>" height="70" width="80" alt="">
                    </a>
                    <a class="sp-name" href="components/chitiet.php?nid=<?php echo (int)$sp["ID_sanpham"]; ?>"><?php echo e($sp["tensp"]); ?></a>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</div>
