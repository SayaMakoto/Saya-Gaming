<?php
    session_start();
    session_unset();
    session_destroy();
    echo "
        <script>
            alert('Đăng xuất thành công! Chuyển hướng về trang login');
            window.location='index.php?page=login';
        </script>
    ";
    exit;
