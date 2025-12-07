<?php
    $catslug = $_GET['Catslug'];
    $f->setQuery("UPDATE category SET trash = 0 WHERE slug = '$catslug'");
    echo "<script>alert('Khôi phục danh mục thành công!'); window.location='index.php?page=cat_trash';</script>";
    exit;
?>