<?php
    if (!isset($_SESSION["user"])) {
        echo "<script>alert('Vui lòng đăng nhập để xem thông tin tài khoản'); window.location='index.php?page=login';</script>";
        exit;
    }

    $user = $_SESSION["user"];
    $id = $user['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $birthday = $_POST['birthday'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $username = $_POST['username'];

        $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $user['password'];

        $avatar = $user['avatar'];
        if (!empty($_FILES['avatar']['name'])) {
            require_once("lib/file.php");
            $file = $_FILES['avatar'];
            $u = new Upload();
            $uploadMsg = $u->doUpload($file);
            echo "<script>alert('$uploadMsg');</script>";
            $avatar = $file['name'];
        }

        $params = [
            'name' => $name,
            'gender' => $gender,
            'birthday' => $birthday,
            'phone' => $phone,
            'email' => $email,
            'address' => $address,
            'username' => $username,
            'password' => $password,
            'avatar' => $avatar
        ];

        $f->editRecord_id('user', $id, $params);
        $_SESSION['user'] = array_merge($_SESSION['user'], $params);
        echo "<script>alert('Cập nhật thành công!'); window.location='index.php?page=account';</script>";
    }
?>

<style>
    .form {
        max-width: 700px;
        margin: 20px auto;
        background: white;
        border: 1px solid lightgray;
        border-radius: 6px;
        padding: 25px;
    }
    .form h2 {
        text-align: center;
        margin-bottom: 20px;
        color: green;
        font-size: 22px;
        font-weight: 700;
    }
    .form label {
        display: block;         
        margin: 12px 0 6px;
        font-size: 14px;
        font-weight: 600;
    }
    .form input, .form textarea {
        width: 100%;
        padding: 10px 12px;
        font-size: 14px;
        border: 1px solid lightgray;
        border-radius: 4px;
        margin-bottom: 4px;        
    }
    .form input:focus, .form textarea:focus {
        border-color: darkgreen;
    }
    .form button {
        background-color: green;
        border: none;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 10px;
    }
    .form button:hover {
        background-color: darkgreen;
    }
    .avatar-preview {
        display: flex;
        justify-content: center;
        margin-bottom: 10px;
    }
    .avatar-preview img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
    }
</style>

<div class="page-heading header-text">
    <div class="container">
        <h3>CẬP NHẬT TÀI KHOẢN</h3>
        <span class="breadcrumb">
            <a href="<?= PATH ?>page=home">Trang Chủ</a>  >  Tài Khoản
        </span>
    </div>
</div>

<div class="contact-page section">
    <div class="container">
        <form method="POST" enctype="multipart/form-data" class="form">
            <h2>Thông tin cá nhân</h2>
            
            <div class="avatar-preview">
                <img src="asset/images/<?= $user['avatar'] ?>" alt="Avatar">
            </div>
            <label>Đổi Avatar:</label>
            <input type="file" name="avatar">

            <label>Họ tên:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>">

            <label>Giới tính:</label>
            <label><input type="radio" name="gender" value="Nam" <?= $user['gender']=='Nam'?'checked':'' ?>> Nam</label>
            <label><input type="radio" name="gender" value="Nu" <?= $user['gender']=='Nu'?'checked':'' ?>> Nữ</label>

            <label>Ngày sinh:</label>
            <input type="date" name="birthday" value="<?= $user['birthday'] ?>">

            <label>Số điện thoại:</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">

            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>">

            <label>Địa chỉ:</label>
            <input type="text" name="address" value="<?= htmlspecialchars($user['address']) ?>">

            <label>Tên đăng nhập:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>">

            <label>Mật khẩu (để trống nếu không đổi):</label>
            <input type="password" name="password" placeholder="Nhap mat khau moi">

            <button type="submit">Cập nhật</button>
        </form>
    </div>
</div>
