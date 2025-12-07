<?php
    $sql_ios = "SELECT id, product_name, slug, image, price, is_on_sale, sale_price
                FROM product
                WHERE status = 1 AND trash = 0 AND is_on_sale = 1";
    $ios = $f->getAll($sql_ios);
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
    .item .price {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #ff4d4d;
    color: #fff;
    padding: 6px 12px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: bold;
    line-height: 1.2;
    text-align: right;
    display: inline-block;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    /* Giá gốc */
    .item .price em {
        display: block;
        font-size: 12px;
        color: #fff;
        text-decoration: line-through;
        opacity: 0.85;
        margin-bottom: 2px;
    }
</style>

<div class="page-heading header-text">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3>Sản Phẩm Giảm Giá</h3>
                <span class="breadcrumb">
                    <a href="<?= PATH ?>page=home">Trang Chủ</a> > 
                    <a href="<?= PATH ?>page=product">Sản Phẩm</a> > Sản Phẩm Giảm Giá
                </span>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <?php foreach($ios as $value): ?>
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
                            <?php if ($value['sale_price'] && $value['sale_price'] < $value['price']): ?>
                                <em><?= number_format($value['price'], 0, ',', '.') ?> đ</em>
                                <?= number_format($value['sale_price'], 0, ',', '.') ?> đ
                                <?php else: ?>
                                <?= number_format($value['price'], 0, ',', '.') ?> đ
                            <?php endif; ?>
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
</div>


