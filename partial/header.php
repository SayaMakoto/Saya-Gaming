<?php
  $sql_category = "SELECT id, category_name, slug, parent 
                   FROM category 
                   WHERE status = 1 AND trash = 0 
                   ORDER BY parent ASC, id ASC";
  $categories = $f->getAll($sql_category);
  $parents = [];
  $children = [];
  foreach ($categories as $cat) {
      if ($cat['parent'] == 0) {
          $parents[] = $cat;
      } else {
          $children[$cat['parent']][] = $cat;
      }
  }
?>

<!-- ***** Header Area Start ***** -->
<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- ***** Logo Start ***** -->
                    <a href="<?= PATH ?>page=home" class="logo">
                        <img src="asset/images/logo.png" alt="Logo" style="width: 158px;">
                    </a>
                    <!-- ***** Logo End ***** -->

                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
                        <li><a href="<?= PATH ?>page=home" class="active">Trang chủ</a></li>
                        <li class="dropdown">
                            <a href="<?= PATH ?>page=product" class="nav-link">Sản Phẩm</a>
                            <ul class="dropdown-menu">
                                <?php foreach ($parents as $p): ?>
                                    <li class="has-submenu">
                                        <a href="<?= PATH ?>page=catProduct&slug=<?= $p['slug'] ?>" class="menu-item">
                                            <?= $p['category_name'] ?>
                                        </a>
                                        <?php if (!empty($children[$p['id']])): ?>
                                            <ul class="submenu">
                                                <?php foreach ($children[$p['id']] as $child): ?>
                                                    <li>
                                                        <a href="<?= PATH ?>page=catProduct&slug=<?= $child['slug'] ?>" class="menu-item">
                                                            <?= $child['category_name'] ?>
                                                        </a>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>

                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                        <li><a href="<?= PATH ?>page=contact">Liên hệ</a></li>
                        <?php if (isset($_SESSION["user"])): ?>
                            <li class="dropdown">
                                <a href="#" class="register-btn"><?= htmlspecialchars($_SESSION["user"]["username"]) ?></a>
                                <ul class="dropdown-menu">
                                    <li><a href="<?=PATH?>page=logout" class="menu-item">Log Out</a></li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <li><a href="<?= PATH ?>page=login" class="register-btn">Đăng Nhập</a></li>
                        <?php endif; ?>
                    </ul>
                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                <!-- ***** Menu End ***** -->
                </nav>
            </div>
        </div>
    </div>
</header>
<!-- ***** Header Area End ***** -->