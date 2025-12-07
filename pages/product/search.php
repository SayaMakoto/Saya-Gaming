<?php
    $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
    $sql = "SELECT id, product_name, slug, image, price 
            FROM product 
            WHERE product_name LIKE '%$keyword%' AND status = 1 AND trash = 0";
    $result = $f->getAll($sql);
?>
<style>
    .item {
        position: relative;
        border-radius: 15px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .item .thumb {
        position: relative;
        width: 100%;
        aspect-ratio: 1 / 1;
        overflow: hidden;
    }

    .item .thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .item .price {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #007bff;
        color: #fff;
        padding: 5px 12px;
        border-radius: 25px;
        font-size: 14px;
        font-weight: bold;
    }

    .item .down-content {
        padding: 15px;
        text-align: center;
    }

    .item .category {
        font-size: 13px;
        color: #888;
        display: block;
        margin-bottom: 5px;
    }

    .item h4 {
        font-size: 16px;
        font-weight: bold;
        margin: 0;
    }
</style>
<div class="page-heading header-text">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3>Kết quả tìm kiếm</h3>
                <span class="breadcrumb">
                    <a href="<?= PATH ?>page=home">Trang Chủ</a> > Kết quả tìm kiếm
                </span>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <?php if (!empty($result)): ?>
        <div class="row">
        <?php foreach($result as $value): ?>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="item position-relative">
                    <div class="thumb">
                        <a href="<?= PATH ?>page=detail&slug=<?= $value['slug'] ?>">
                            <img src="asset/images/<?= $value['image'] ?>" 
                            alt="<?= $value['product_name'] ?>" 
                            class="img-fluid"
                            onerror="this.onerror=null;this.src='asset/images/no-image.png';">
                        </a>
                        <span class="price">
                            <?= number_format($value['price'], 0, ',', '.') ?> đ
                        </span>
                    </div>
                <div class="down-content">
                    <span class="category">Action</span>
                    <h4><?= $value['product_name'] ?></h4>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <p style="text-align:center;">Không tìm thấy sản phẩm nào phù hợp với từ khóa "<strong><?= htmlspecialchars($keyword) ?></strong>".</p>
    <?php endif; ?>
</div>
