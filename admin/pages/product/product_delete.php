<?php
    $slug = $_GET['slug'];
    $f->delRecord("product", $slug);
    echo "<script>alert('Xóa sản phẩm thành công!'); window.location='index.php?page=product_list';</script>";
?>