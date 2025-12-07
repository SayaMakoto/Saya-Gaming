<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item">
      <a class="nav-link" href="<?=PATH_ADMIN?>page=home">
        <i class="mdi mdi-grid-large menu-icon"></i>
        <span class="menu-title">DashBoard</span>
      </a>
    </li>
    <li class="nav-item nav-category">Trang Quản Lý</li>
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#tables" aria-expanded="false" aria-controls="tables">
        <i class="menu-icon mdi mdi-table"></i>
        <span class="menu-title">Quản lý</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="tables">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="<?=PATH_ADMIN?>page=cat_list">Danh mục</a></li>
        </ul>
      </div>
      <div class="collapse" id="tables">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="<?=PATH_ADMIN?>page=product_list">Sản phẩm</a></li>
        </ul>
      </div>
      <div class="collapse" id="tables">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="<?=PATH_ADMIN?>page=user_list">Người dùng</a></li>
        </ul>
      </div>
      <div class="collapse" id="tables">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"> <a class="nav-link" href="<?= PATH_ADMIN ?>page=order_list">Hóa đơn</a></li>
        </ul>
      </div>
    </li>
    <li class="nav-item nav-category">Tài liệu</li>
    <li class="nav-item">
      <a class="nav-link" href="https://www.w3schools.com/" target="_blank">
        <i class="menu-icon mdi mdi-file-document"></i>
        <span class="menu-title">W3Schools</span>
      </a>
    </li>
  </ul>
</nav>