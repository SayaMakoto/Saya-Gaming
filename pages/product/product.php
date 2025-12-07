<?php
    $p = new Paginator();
    if(!isset($_GET['currentPage'])) {
        $page = 1;
    } else {
        $page = $_GET['currentPage'];
    }

    $limit = 12;
    $sql_paginator = "SELECT * FROM product WHERE trash = 0";
    $Tong_SP = $f->getAll($sql_paginator);

    $config = array(
        'base_url' => 'http://localhost/dothanhthuong/index.php?page=product',
        'total_rows' => count($Tong_SP),
        'per_page' => $limit,
        'cur_page' => $page
    );

    $p->init($config);
    $offset = ($page - 1) * $limit;
    $sql = "SELECT id, product_name, slug, image, price, sale_price
            FROM product 
            WHERE status = 1 AND trash = 0
            LIMIT $limit OFFSET $offset";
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
                <h3>Sản Phẩm</h3>
                <span class="breadcrumb">
                    <a href="<?= PATH ?>page=home">Trang Chủ</a> > Sản Phẩm
                </span>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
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
        <?= $p->createLinks(); ?>
    </div>
</div>


