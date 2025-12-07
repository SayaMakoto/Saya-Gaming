<?php
    $sql = "SELECT * FROM orders ORDER BY user_id";
    $result = $f->getAll($sql);
?>
<div class="col-lg-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Quản lý Hóa Đơn</h4>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>User ID</th>
              <th>Họ và Tên</th>
              <th>Ngày Đặt Hàng</th>
              <th>Tổng Tiền Hóa Đơn</th>
              <th>Tình Trạng</th>
              <th>Xem Chi Tiết</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($result as $value): ?>
              <tr>
                <td><?=$value['id']?></td>
                <td><?=$value['user_id']?></td>
                <td><?=$value['fullname']?></td>
                <td><?=$value['order_date']?></td>
                <td><?= number_format($value['total'], 0, ',', '.') ?> đ</td>
                <td>
                    <?php if ($value['delivery'] == 0) { ?>
                        <span class="badge bg-info">Chờ Xác Nhận</span>
                    <?php } else if ($value['delivery'] == 1) { ?>
                        <span class="badge bg-primary">Đã Xác Nhận</span>
                    <?php } else if ($value['delivery'] == 2) { ?>
                        <span class="badge bg-primary">Đang Giao Hàng</span>
                    <?php } else if ($value['delivery'] == 3) { ?>
                        <span class="badge bg-success">Đã Giao Hàng</span>
                    <?php } else if ($value['delivery'] == 4) { ?>
                        <span class="badge bg-warning">Hủy Hàng</span>
                    <?php } else if ($value['delivery'] == 5) { ?>
                        <span class="badge bg-danger">Trả Hàng</span>
                    <?php } else { ?>
                        <span class="badge bg-danger">Giao Không Thành Công</span>
                    <?php } ?>
                </td>
                <td>
                  <a href="<?=PATH_ADMIN?>page=order_detail&id=<?= $value['id'] ?>" style="text-decoration: none;">Nhấn vào đây</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>