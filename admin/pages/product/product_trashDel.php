<?php
    $slug = $_GET['slug'];

    $sql_product = "SELECT id FROM product WHERE slug = '$slug'";
    $product = $f->getOne($sql_product);
    $product_id = $product['id'];

    $sql_check = "
        SELECT od.product_id 
        FROM order_detail od
        JOIN orders o ON od.order_id = o.id
        WHERE od.product_id = $product_id AND o.delivery IN (0,1,2)
    ";
    $check = $f->getOne($sql_check);

    if ($check) {
        echo "<script>
                alert('Sản phẩm đang nằm trong đơn hàng chưa hoàn tất! Không thể xóa.');
                window.location='index.php?page=product_list';
            </script>";
        exit;
    }

    $f->setQuery("UPDATE product SET trash = 1 WHERE slug = '$slug'");

    echo "<script>
            alert('Đã chuyển sản phẩm vào thùng rác!');
            window.location='index.php?page=product_list';
        </script>";
    exit;
?>
