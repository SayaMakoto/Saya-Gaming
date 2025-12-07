<?php
    if (isset($_GET['status_id'])) {
        $id = $_GET['status_id'];

        $sql_status = "SELECT status FROM user WHERE id = $id";
        $row = $f->getOne($sql_status);

        if ($row) {
            $newStatus = $row['status'] == 1 ? 0 : 1;
            $updateSql = "UPDATE user SET status = $newStatus WHERE id = $id";
            $f->setQuery($updateSql);

            echo "<script>alert('Cập nhật trạng thái thành công!'); window.location='index.php?page=user_list';</script>";
            exit;
        }
    }

    if (isset($_GET['role_id'])) {
        $id = $_GET['role_id'];

        $sql_role = "SELECT role FROM user WHERE id = $id";
        $row = $f->getOne($sql_role);

        if ($row) {
            $newRole = ($row['role'] == 'admin') ? 'user' : 'admin';
            $updateSql = "UPDATE user SET role = '$newRole' WHERE id = $id";
            $f->setQuery($updateSql);

            echo "<script>alert('Cập nhật vai trò thành công!'); window.location='index.php?page=user_list';</script>";
            exit;
        }
    }

    $sql = "SELECT * FROM user WHERE trash = 0";
    $result = $f->getAll($sql);
?>

<div class="col-lg-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Quản lý Người Dùng</h4>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>Avatar</th>
              <th>Tên Đăng Nhập</th>
              <th>Họ và Tên</th>
              <th>Email</th>
              <th>Trạng Thái</th>
              <th>Vai Trò</th>
              <th>Xem Chi Tiết</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($result as $value): ?>
              <tr>
                <td><?=$value['id']?></td>
                <td class="py-1"><img src="../asset/images/<?=$value['avatar']?>" alt="avatar"/></td>
                <td><?=$value['username']?></td>
                <td><?=$value['name']?></td>
                <td><?=$value['email']?></td>
                <td>
                  <?php if ($value['status'] == 1) { ?>
                    <a href="<?=PATH_ADMIN?>page=user_list&status_id=<?= $value['id'] ?>"
                      onclick="return confirm('Bạn muốn khóa tài khoản người dùng này?');">
                      <i class="mdi mdi-eye" style="font-size:20px; color: green;"></i>
                    </a>
                  <?php } else { ?>
                    <a href="<?=PATH_ADMIN?>page=user_list&status_id=<?= $value['id'] ?>"
                      onclick="return confirm('Bạn muốn kích hoạt tài khoản người dùng này?');">
                      <i class="mdi mdi-eye-off" style="font-size:20px; color: gray;"></i>
                    </a>
                  <?php } ?>
                </td>
                <td>
                  <a href="<?=PATH_ADMIN?>page=user_list&role_id=<?= $value['id'] ?>"
                    onclick="return confirm('Bạn có muốn thay đổi vai trò của người dùng này không?');"
                    style="text-decoration: none;">
                    <?php if ($value['role'] == 'admin'): ?>
                      <span class="badge bg-primary">Admin</span>
                    <?php else: ?>
                      <span class="badge bg-danger">User</span>
                    <?php endif; ?>
                  </a>
                </td>
                <td>
                  <a href="<?=PATH_ADMIN?>page=user_detail&id=<?= $value['id'] ?>" style="text-decoration: none;">Nhấn vào đây</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>