<?php
    $name = $gender = $birthday = $phone = $email = $address = $username = $password = "";
    $nameErr = $genderErr = $birthdayErr = $phoneErr = $emailErr = $addressErr = $usernameErr = $passwordErr = "";
    $flag = true;
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $birthday = $_POST['birthday'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        function test_input($data) {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }

        //Name
        if (empty($_POST["name"])) {
            $nameErr = "Name is required";
            $flag = false;
        } else {
            $name = test_input($_POST["name"]);
            // check if name only contains letters and whitespace
            if (!preg_match("/^[\p{L}\p{M}' -]+$/u", $name)) {
                $nameErr = "Chỉ cho phép ký tự chữ (bao gồm có dấu) và khoảng trắng";
                $flag = false;
            }
        }

        //Gender
        if ($_POST["gender"] == "") {
            $genderErr = "Gender is required";
            $flag = false;
        } else {
            $gender = test_input($_POST["gender"]);
        }
        
        //Birthday
        if (empty($_POST["birthday"])) {
            $birthdayErr = "birthday is required";
            $flag = false;
        } else {
            $birthday = test_input($_POST["birthday"]);
        }

        //Phone
        if (empty($_POST["phone"])) {
            $phoneErr = "Phone is required";
            $flag = false;
        } else {
            $phone = test_input($_POST["phone"]);
            $phone_pattern = "/^\d+$/";
            if (!preg_match($phone_pattern, $phone)) {
                $phoneErr = "Chỉ cho phép ký tự số";
                $flag = false;
            }

        }

        //Email
        if (empty($_POST["email"])) {
            $emailErr = "Email is required";
            $flag = false;
        } else {
            $email = test_input($_POST["email"]);
            // check if e-mail address is well-formed
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $emailErr = "Lỗi định dạng email";
                $flag = false;
            }
        }

        //Address
        if (empty($_POST["address"])) {
            $addressErr = "address is required";
            $flag = false;
        } else {
            $address = test_input($_POST["address"]);
        }

        //Username
        if (empty($_POST["username"])) {
            $usernameErr = "username is required";
            $flag = false;
        } else {
            $username = test_input($_POST["username"]);
        }

        //Password
        if (empty($_POST["password"])) {
            $passwordErr = "Password is required";
            $flag = false;
        } else {
            $password = test_input($_POST["password"]);
        }


        if($flag) {
            $i = "temp.png";
            if($_FILES['image']['size'] == 0) {
                echo $_FILES['image']['error'];
            } else {
                require("lib/file.php");
                $file = $_FILES['image'];
                $i = $file['name'];
                $u = new Upload();
                $massage = $u->doUpload($file);
                echo "<script>alert('$massage');</script>";
            }
            //Chỉ Mã Hóa khi tất cả đều hợp lệ
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $params = [
                'name' => $name,
                'gender' => $gender,
                'birthday' => $birthday,
                'phone' => $phone,
                'email' => $email,
                'address' => $address,
                'username' => $username,
                'password' => $password,
                'avatar' => $i
            ];
            $checkEmail = $f->getOne("SELECT * FROM user WHERE email = '$email'");
            $checkUserName = $f->getOne("SELECT * FROM user WHERE username = '$username'");
            $checkPhone = $f->getOne("SELECT * FROM user WHERE phone = '$phone'");
            if($checkEmail) {
                echo "<script>alert('Email này đã được sử dụng. Vui lòng chọn Email khác.');</script>";
            } else if($checkUserName) {
                echo "<script>alert('Tên Đăng Nhập này đã được sử dụng. Vui lòng chọn Tên Đăng Nhập khác.');</script>";
            } else if($checkPhone) {
                echo "<script>alert('Số Điện Thoại này đã được sử dụng. Vui lòng chọn Số Điện Thoại khác.');</script>";
            } else {
                $f->addRecord('user', $params);
                echo "<script>alert('Đăng ký Thành Công!'); window.location.href = 'index.php?page=login';</script>";
            }
        }
    }
?>
<div class="page-heading header-text">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3>ĐĂNG KÝ THÀNH VIÊN</h3>
                <span class="breadcrumb">
                    <a href="<?= PATH ?>page=home">Trang Chủ</a>  >  <a href="<?= PATH ?>page=login">Đăng Nhập</a>  >  Đăng Ký
                </span>
            </div>
        </div>
    </div>
</div>
<div class="contact-page section">
    <div class="container">
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?page=registration" method="POST" class="form" enctype="multipart/form-data">
            <label>Họ tên</label>
                <input type="text" placeholder="Ho ten" name="name" value="<?= $name ?>">
                <span class="error"><?= $nameErr ?></span>
            <label>Giới tính</label>
                <div class="gender-group">
                    <label><input type="radio" name="gender" value="Nam" <?= (isset($gender) && $gender == "Nam") ? "checked" : "" ?>> Nam</label>
                    <label><input type="radio" name="gender" value="Nu" <?= (isset($gender) && $gender == "Nu") ? "checked" : "" ?>> Nữ</label>
                </div>
                <span class="error"><?= $genderErr ?></span>
                <span class="error"><?= $genderErr ?></span>
            <label>Ngày sinh</label>
                <input type="date" name="birthday" value="<?= $birthday ?>">
                <span class="error"><?= $birthdayErr ?></span>
            <label>Điện thoại</label>
                <input type="number" name="phone" placeholder="So dien thoai" value="<?= $phone ?>">
                <span class="error"><?= $phoneErr ?></span>
            <label>Email</label>
                <input type="email" name ="email" placeholder="Email" value="<?= $email ?>">
                <span class="error"><?= $emailErr ?></span>
            <label>Địa chỉ</label>
                <input type="text" name ="address" placeholder="Dia chi" value="<?= $address ?>">
                <span class="error"><?= $addressErr ?></span>
            <label>Tên đăng nhập</label>
                <input type="text" name="username" placeholder="Ten dang nhap" value="<?= $username ?>">
                <span class="error"><?= $usernameErr ?></span>
            <label>Mật khẩu</label>
                <input type="password" name="password" placeholder="Nhap mat khau">
                <span class="error"><?= $passwordErr ?></span>
            <label>Avatar</label>
                <input type="file" name="image">
            <button type="submit" value="submit">Lấy thông tin</button>
        </form>
    </div>
</div>