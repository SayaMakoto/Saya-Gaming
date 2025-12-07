<?php
    //4 sản phẩm mới nhất
    $sql_new = 
      "SELECT p.*, c.category_name
      FROM product p
      JOIN category c ON p.cat_id = c.id
      WHERE p.status = 1 AND p.trash = 0
      ORDER BY p.ID DESC
      LIMIT 4
    ";
    $new = $f->getAll($sql_new);

    //4 sản phẩm khuyến mãi
    $sql_ios = 
      "SELECT p.*, c.category_name
      FROM product p
      JOIN category c ON p.cat_id = c.id
      WHERE p.status = 1 AND p.trash = 0 AND is_on_sale = 1
      LIMIT 4
    ";
    $ios = $f->getAll($sql_ios);

    //4 sản phẩm được xem nhiều nhất
    $sql_views = 
      "SELECT p.*, c.category_name
      FROM product p
      JOIN category c ON p.cat_id = c.id
      WHERE p.status = 1 AND p.trash = 0
      ORDER BY views DESC
      LIMIT 4
    ";
    $views = $f->getAll($sql_views);
?>
<style>
  .section.trending .item {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .section.trending .item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  }

  .section.trending .thumb {
    position: relative;
    overflow: hidden;
  }

  .section.trending .thumb img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    display: block;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
  }

  .section.trending .price {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #007bff;
    color: #fff;
    font-size: 14px;
    font-weight: bold;
    padding: 5px 10px;
    border-radius: 8px;
  }

  .section.trending .down-content {
    padding: 12px 15px;
  }

  .section.trending .down-content .category {
    font-size: 13px;
    color: #888;
    margin-bottom: 5px;
    display: block;
  }

  .section.trending .down-content h4 {
    font-size: 16px;
    font-weight: 600;
    margin: 0;
    color: #222;
  }

  .section-heading h6 {
  font-weight: 600;
  color: #ff6600;
  }

  .item {
    border-radius: 15px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
  }

  .item:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
  }

  .thumb img {
    width: 100%;
    height: 250px;
    object-fit: cover;
  }

  .sale-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #ff3c00;
    color: #fff;
    font-weight: bold;
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 13px;
  }

  .down-content h4 {
    margin: 10px 0 5px;
    font-size: 16px;
  }

  .price {
    font-weight: bold;
    color: #007bff;
  }
</style>
<div class="main-banner">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 align-self-center">
        <div class="caption header-text">
          <h6>CHÀO MỪNG ĐÃ ĐẾN VỚI SAYA</h6>
          <h2>WEBSITE GAME UY TÍN!</h2>
          <p>Saya là nền tảng game trực tuyến, nơi bạn dễ dàng khám phá, mua và trải nghiệm những tựa game hot nhất hiện nay. Liên hệ tại email: thuongmaya2006@gmail.com</p>
          <div class="search-input">
            <form id="search" action="index.php" method="get">
              <input type="hidden" name="page" value="search">
              <input type="text" placeholder="Tìm kiếm sản phẩm..." id="searchText" name="keyword" required/>
              <button type="submit">Search</button>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-4 offset-lg-2">
        <div class="right-image">
          <img src="asset/images/banner-image.jpg" alt="">
            <span class="price">$22</span>
            <span class="offer">-40%</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ***** Preloader Start ***** -->
<div id="js-preloader" class="js-preloader">
  <div class="preloader-inner">
    <span class="dot"></span>
    <div class="dots">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>
</div>

<!-- ***** Preloader End ***** -->
<div class="features">
  <div class="container">
    <div class="row">
      <div class="col-lg-3 col-md-6">
        <a href="<?=PATH?>page=cart">
          <div class="item">
            <div class="image">
              <img src="asset/images/featured-01.png" alt="" style="max-width: 44px;">
            </div>
            <h4>Giỏ Hàng Của Bạn</h4>
          </div>
        </a>
      </div>
      <div class="col-lg-3 col-md-6">
        <a href="<?= PATH ?>page=account">
          <div class="item">
            <div class="image">
              <img src="asset/images/featured-02.png" alt="" style="max-width: 44px;">
            </div>
            <h4>Thông Tin Tài Khoản</h4>
          </div>
        </a>
      </div>
      <div class="col-lg-3 col-md-6">
        <a href="<?= PATH ?>page=contact">
          <div class="item">
            <div class="image">
              <img src="asset/images/featured-03.png" alt="" style="max-width: 44px;">
            </div>
            <h4>Liên Hệ Với Chúng Tôi</h4>
          </div>
        </a>
      </div>
      <div class="col-lg-3 col-md-6">
        <a href="https://abdlah-hlmy.github.io/lugx-gaming/">
          <div class="item">
            <div class="image">
              <img src="asset/images/featured-04.png" alt="" style="max-width: 44px;">
            </div>
            <h4>Template Gốc</h4>
          </div>
        </a>
      </div>
    </div>
  </div>
</div>
<!-- ***** 4 sản phẩm mới nhất ***** -->
<div class="section trending">
  <div class="container">
    <div class="row mb-4">
      <div class="col-lg-6">
        <div class="section-heading">
          <h6>TRENDING GAMES</h6>
          <h2>Game Mới Nhất</h2>
        </div>
      </div>
      <div class="col-lg-6 text-end">
        <div class="main-button">
          <a href="<?= PATH ?>page=product">TẤT CẢ</a>
        </div>
      </div>
    </div>
    <div class="row">
      <?php foreach($new as $value): ?>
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
              <span class="category"><?= $value['category_name'] ?></span>
              <h4><?= $value['product_name'] ?></h4>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<!-- ***** 4 sản phẩm khuyến mãi ***** -->
<div class="section trending">
  <div class="container">
    <div class="row">
      <div class="col-lg-6">
        <div class="section-heading">
          <h6>ON SALE</h6>
          <h2>SẢN PHẨM GIẢM GIÁ</h2>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="main-button">
          <a href="<?= PATH ?>page=sale">TẤT CẢ</a>
        </div>
      </div>
    </div>

    <div class="row">
      <?php foreach($ios as $value): ?>
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="item">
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
            <span class="category"><?= $value['category_name'] ?></span>
            <h4><?= $value['product_name'] ?></h4>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<!-- ***** 4 sản phẩm được xem nhiều nhất ***** -->
<div class="section trending">
  <div class="container">
    <div class="row">
      <div class="col-lg-6">
        <div class="section-heading">
          <h6>TOP VIEWS</h6>
          <h2>SẢN PHẨM XEM NHIỀU NHẤT</h2>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="main-button">
          <a href="<?= PATH ?>page=product">TẤT CẢ</a>
        </div>
      </div>
    </div>

    <div class="row">
      <?php foreach($views as $value): ?>
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="item">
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
            <span class="category"><?= $value['category_name'] ?></span>
            <h4><?= $value['product_name'] ?></h4>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<div class="section cta">
  <div class="container">
    <div class="row">
      <div class="col-lg-5">
        <div class="shop">
          <div class="row">
            <div class="col-lg-12">
              <div class="section-heading">
                <h6>CỬA HÀNG CỦA CHÚNG TÔI</h6>
                <h2>Cung cấp nhiều tựa game hấp dẫn và <em>giá rẻ</em> dành cho bạn!</h2>
              </div>
              <div class="main-button">
                <a href="<?= PATH ?>page=product">Cửa Hàng</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-5 offset-lg-2 align-self-end">
        <div class="subscribe">
          <div class="row">
            <div class="col-lg-12">
              <div class="section-heading">
                <h6>HỖ TRỢ TẬN TÌNH</h6>
                <h2>Gặp khó khăn khi cài đặt game không thành công? <em>Liên hệ</em> với chúng tôi ngay!</h2>
              </div>
              <div class="main-button">
                <a href="<?= PATH ?>page=contact">Liên Hệ</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>