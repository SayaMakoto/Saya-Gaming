<?php
    $slug = $_GET['slug'];
    $f->setQuery("UPDATE product SET trash = 0 WHERE slug = '$slug'");
    echo "<script>alert('Khôi phục sản phẩm thành công!'); window.location='index.php?page=product_trash';</script>";
?>