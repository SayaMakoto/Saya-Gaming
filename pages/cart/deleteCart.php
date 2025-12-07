<?php
    unset($_SESSION['cart']);
    unset($_SESSION['amount']);
    unset($_SESSION['number_of_item']);

    echo "<script>alert('Đã hủy toàn bộ giỏ hàng'); window.location='index.php?page=home';</script>";
    exit;
?>