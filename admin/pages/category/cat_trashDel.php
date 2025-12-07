<?php
    $catslug = $_GET['Catslug'];

    $sql_cat = "SELECT * FROM category WHERE slug = '$catslug'";
    $category = $f->getOne($sql_cat);

    if (!$category) {
        echo "<script>
                alert('Không tìm thấy danh mục!');
                window.location='index.php?page=cat_list';
            </script>";
        exit;
    }

    $catID = $category['id'];
    $isParent = ($category['parent'] == 0);

    $sql_prod = "SELECT * FROM product WHERE cat_id = $catID";
    $product = $f->getOne($sql_prod);
    if ($product) {
        echo "<script>
                alert('Danh mục đã có sản phẩm! Không được xóa!');
                window.location='index.php?page=cat_list';
            </script>";
        exit;
    }

    if ($isParent) {
        $sql_cat_child = "SELECT * FROM category WHERE parent = $catID";
        $cat_child = $f->getAll($sql_cat_child);

        foreach ($cat_child as $child) {
            $child_id = $child['id'];
            $sql_prod_child = "SELECT * FROM product WHERE cat_id = $child_id";
            $prod_child = $f->getAll($sql_prod_child);

            if (count($prod_child) > 0) {
                echo "<script>
                        alert('Danh mục cha có danh mục con chứa sản phẩm! Không được xóa!');
                        window.location='index.php?page=cat_list';
                    </script>";
                exit;
            }
        }
    }
    
    $f->setQuery("UPDATE category SET trash = 1 WHERE slug = '$catslug'");

    echo "<script>
            alert('Đã chuyển danh mục vào thùng rác!');
            window.location='index.php?page=cat_list';
        </script>";
    exit;
?>