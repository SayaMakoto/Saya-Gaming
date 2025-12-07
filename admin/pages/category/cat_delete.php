<?php
    $catslug = $_GET['Catslug'];
    $sql = "SELECT * FROM product WHERE slug = '$catslug'";
    $cat = $f->getAll($sql);
    if(count($cat) > 0) {
        echo "<script>alert('Danh mục đã có sản phẩm! Không được xóa!'); window.location='index.php?page=cat_list';</script>";
        exit;
    } else {
        $f->delRecord("category", $catslug);
        echo "<script>alert('Xóa danh mục thành công!'); window.location='index.php?page=cat_list';</script>";
        exit;
    }
?>