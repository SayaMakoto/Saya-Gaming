<?php
    $_SESSION = [];
    session_unset();
    session_destroy();
    echo "
        <script>
            alert('Đăng xuất thành công!');
            window.location.href = 'index.php?page=home';
        </script>
    ";
    exit();
?>
