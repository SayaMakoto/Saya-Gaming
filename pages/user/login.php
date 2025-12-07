<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM user WHERE email = '$email'";
    $user = $f->getOne($sql);

    if ($user) {
        if (password_verify($password, $user['password'])) {
            if (isset($_POST['remember'])) {
                setcookie("user", $email, time() + 3600 * 24 * 30);
                setcookie("password", $password, time() + 3600 * 24 * 30);
            } else {
                setcookie("user", '', time() - 3600);
                setcookie("password", '', time() - 3600);
            }
            $_SESSION["user"] = $user;
            if ($user['role'] === 'admin') {
                echo "
                    <script>
                        if (confirm('Bạn đang đăng nhập với quyền admin. Nhấn OK để vào trang admin, hoặc Cancel để ở lại trang user.')) {
                            window.location = 'admin/index.php';
                        } else {
                            window.location = 'index.php?page=home';
                        }
                    </script>
                ";
            } else {
                echo "<script>alert('Đăng nhập thành công!'); window.location='index.php?page=home';</script>";
            }
            exit;
        } else {
            echo "<script>alert('Sai mật khẩu!');</script>";
        }
    } else {
        echo "<script>alert('Email không tồn tại!');</script>";
    }
}
?>
<style>
    .form {
        max-width: 500px;
        margin: 30px auto;
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 35px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .form h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #2E7D32;
        font-size: 22px;
        font-weight: 700;
    }

    .form label {
        display: block;
        margin: 12px 0 6px;
        font-size: 14px;
        font-weight: 600;
        color: #333;
    }

    .form input[type="email"],
    .form input[type="password"] {
        width: 100%;
        padding: 10px 12px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 6px;
        margin-bottom: 15px;
        transition: all 0.2s ease-in-out;
    }

    .form input:focus {
        border-color: #2E7D32;
        outline: none;
        box-shadow: 0 0 4px rgba(46,125,50,0.4);
    }

    .form button {
        background-color: #2E7D32;
        border: none;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        width: 100%;
        margin-top: 10px;
        font-size: 15px;
        transition: background 0.2s ease;
    }

    .form button:hover {
        background-color: #256526;
    }

    /* Remember me neatly aligned */
    .remember-container {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
        font-size: 14px;
        color: #555;
    }

    .remember-container input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #2E7D32;
        cursor: pointer;
    }

    .remember-container label {
        margin: 0;
        font-weight: normal;
        cursor: pointer;
    }

    /* Centered register note */
    .login-note {
        text-align: center;
        margin-top: 25px;
        font-size: 14px;
        color: #555;
    }

    .login-note a {
        color: #2E7D32;
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s;
    }

    .login-note a:hover {
        text-decoration: underline;
        color: #1b5e20;
    }
</style>


<div class="page-heading header-text">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3>ĐĂNG NHẬP</h3>
                <span class="breadcrumb">
                    <a href="<?= PATH ?>page=home">Trang Chủ</a>  >  Đăng Nhập
                </span>
            </div>
        </div>
    </div>
</div>
<div class="contact-page section">
    <div class="container">
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>?page=login" method="POST" class="form">
            <label>Email:</label>
                <input type="email" name="email" value="<?= isset($_COOKIE['user']) ? $_COOKIE['user'] : '' ?>">
            <label>Mật khẩu:</label>
                <input type="password" name="password" value="<?= isset($_COOKIE['password']) ? $_COOKIE['password'] : '' ?>">
            <button type="submit">Đăng Nhập</button>
            <div class="remember-container">
                <input type="checkbox" name="remember" <?= isset($_COOKIE['user']) ? 'checked' : '' ?>>
                <label>Remember me</label>
            </div>
        </form>
        <div class="login-note">
            Chưa có tài khoản? <a href="<?= PATH ?>page=registration">Đăng ký Thành Viên</a>
        </div>
    </div>
</div>