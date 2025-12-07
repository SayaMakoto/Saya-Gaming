<?php
  $slug = $_GET['slug'];

  $sql = "SELECT * FROM product WHERE slug = '$slug' AND status = 1 AND trash = 0";
  $product = $f->getOne($sql);
  $sql_cat = 
    "SELECT category_name 
    FROM category c
    JOIN product p ON p.cat_id = c.id
    WHERE p.slug = '$slug'
  ";
  $cat = $f->getOne($sql_cat);
  if ($product) {
    $update_view = "UPDATE product SET views = views + 1 WHERE id = " . $product['id'];
    $f->setQuery($update_view);
  }
  $product['views'] += 1;


  if(!$product) {
    echo "<div class='container my-5'><h3>Sản phẩm không tồn tại!</h3></div>";
    exit;
  }
?>
<style>
  .views {
    display: inline-block;
    font-size: 14px;
    color: #777;
    margin-left: 10px;
  }
  .views i {
    color: #f39c12;
    margin-right: 5px;
  }
  .price-box {
    margin: 10px 0 20px 0;
  }
  .price-normal {
    font-size: 32px;
    font-weight: 700;
    color: #005bea;
  }
  .price-sale {
    font-size: 34px;
    font-weight: 800;
    color: #e63946;
    margin-right: 15px;
  }
  .price-old {
    font-size: 18px;
    text-decoration: line-through;
    color: #888;
    margin-right: 10px;
  }
  .sale-tag {
    background: #e63946;
    color: #fff;
    font-size: 16px;
    padding: 5px 8px;
    border-radius: 6px;
    font-weight: bold;
  }
</style>
<div class="page-heading header-text">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <h3><?= $product['product_name'] ?></h3>
        <span class="breadcrumb">
          <a href="<?= PATH ?>page=home">Trang Chủ</a> > 
          <a href="<?= PATH ?>page=product">Sản Phẩm</a> > 
          <?= $product['product_name'] ?>
        </span>
      </div>
    </div>
  </div>
</div>
<div class="single-product section">
  <div class="container">
    <div class="row">
      <div class="col-lg-6">
        <div class="left-image">
          <img src="asset/images/<?= $product['image'] ?>" alt="<?= $product['product_name'] ?>"
          onerror="this.onerror=null;this.src='asset/images/no-image.png';">
        </div>
      </div>  
      <div class="col-lg-6 align-self-center">
        <h4><?= $product['product_name'] ?></h4>
        <?php if ($product['is_on_sale'] == 1): ?>
          <div class="price-box">
            <span class="price-sale"><?= number_format($product['sale_price'], 0, ',', '.') ?> ₫</span>
            <span class="price-old"><?= number_format($product['price'], 0, ',', '.') ?> ₫</span>
          </div>
        <?php else: ?>
          <div class="price-box">
            <span class="price-normal"><?= number_format($product['price'], 0, ',', '.') ?> ₫</span>
          </div>
        <?php endif; ?>
        <form id="qty" action="index.php?page=addToCart&id=<?= $product['id']?>" method="post">
          <input type="hidden" name="id" value="<?= $product['id'] ?>">
          <input type="number" name="quantity" class="form-control mb-2" value="1" min="1">
          <button type="submit"><i class="fa fa-shopping-bag"></i> THÊM VÀO GIỎ</button>
        </form>

        <ul>
          <li><span>Game ID:</span> <?= $product['id'] ?></li>
          <li><span>Thể Loại:</span> <a href="#"><?= $cat['category_name'] ?></a></li>
          <li><span>Lượt Xem:</span> <?= $product['views']?></li>
        </ul>
      </div>
      <div class="col-lg-12">
        <div class="sep"></div>
      </div>
    </div>
  </div>
</div>
<div class="more-info">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <div class="tabs-content">
          <div class="row">
            <div class="nav-wrapper">
              <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab">Mô Tả Sản Phẩm</button>
                </li>
              </ul>
            </div>              
            <div class="tab-content">
              <div class="tab-pane fade show active" id="description" role="tabpanel">
                <p> <?= $product['description'] ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
