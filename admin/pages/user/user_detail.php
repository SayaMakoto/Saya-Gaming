<?php
    if(isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "SELECT * FROM user WHERE id=$id";
        $user = $f->getOne($sql);
    }
?>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h4>Chi tiết người dùng</h4>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3 text-center">
                <img src="../asset/images/<?= $user['avatar'] ?>" alt="Avatar" class="img-thumbnail rounded-circle" width="150">
            </div>
            <div class="col-md-9">
                <h5><?= htmlspecialchars($user['name'] ?: $user['username']) ?></h5>
                <p><i class="mdi mdi-email"></i> <?= htmlspecialchars($user['email']) ?></p>
                <p><i class="mdi mdi-phone"></i> <?= htmlspecialchars($user['phone']) ?></p>
                <p><i class="mdi mdi-map-marker"></i> <?= htmlspecialchars($user['address']) ?></p>
            </div>
        </div>
        <hr>
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <td><?= $user['id'] ?></td>
            </tr>
            <tr>
                <th>Tên đăng nhập</th>
                <td><?= htmlspecialchars($user['username']) ?></td>
            </tr>
            <tr>
                <th>Họ và tên</th>
                <td><?= htmlspecialchars($user['name']) ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($user['email']) ?></td>
            </tr>
            <tr>
                <th>Điện thoại</th>
                <td><?= htmlspecialchars($user['phone']) ?></td>
            </tr>
            <tr>
                <th>Địa chỉ</th>
                <td><?= htmlspecialchars($user['address']) ?></td>
            </tr>
            <tr>
                <th>Vai trò</th>
                <td><?= $user['role'] ?></td>
            </tr>
            <tr>
                <th>Trạng thái</th>
                <td><?= $user['status']==1?'Hoạt động':'Bị khóa' ?></td>
            </tr>
            <tr>
                <th>Ngày tạo</th>
                <td><?= $user['created_at'] ?></td>
            </tr>
        </table>
        <div class="mt-4">
            <a href="index.php?page=user_list" class="btn btn-secondary">
                <i class="mdi mdi-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>
</div>