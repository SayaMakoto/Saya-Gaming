<?php
    $slug1 = $_GET['slug'];
    $sql = "SELECT * FROM product WHERE slug = '$slug1'";
    $prod = $f->getOne($sql);
    if (!$prod) {
        echo "<script>alert('Sản phẩm không tồn tại hoặc đã bị xóa!'); window.location='index.php?page=product_list';</script>";
        exit;
    }
    $category = $f->getAll("SELECT * FROM category WHERE trash = 0 AND parent != 0");
    $flag = true;
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $product_name = $_POST['product_name'];
        $slug = $_POST['slug'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        $is_on_sale = $_POST['is_on_sale'];
        $sale_price = $_POST['sale_price'];
        $cat_id = $_POST['cat_id'];
        function test_input($data) {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }
        //Product_name
        if (empty($_POST["product_name"])) {
            echo "
                <script>
                    alert('Tên Sản Phẩm không được phép rỗng');
                    window.location='index.php?page=product_edit&slug=$slug1';
                </script>
            ";
            $flag = false;
            exit;
        } else {
            $product_name = test_input($_POST["product_name"]);
            if (!preg_match("/^[\p{L}\p{M}0-9\s\-'().]+$/u", $product_name)) {
                echo "  
                    <script>
                        alert('Tên Sản Phẩm chỉ cho phép ký tự chữ (bao gồm có dấu) và khoảng trắng'); 
                        window.location='index.php?page=product_edit&slug=$slug1';
                    </script>
                ";
                $flag = false;
                exit;
            }
        }
        //Price
        if (empty($_POST["price"])) {
            echo "
                <script>
                    alert('Giá Sản Phẩm không được phép rỗng');
                    window.location='index.php?page=product_edit&slug=$slug1';
                </script>
            ";
            $flag = false;
            exit;
        } else {
            $price = test_input($_POST["price"]);
            if (!is_numeric($price) || $price < 0) {
                echo "
                    <script>
                        alert('Giá Sản Phẩm chỉ cho phép số dương');
                        window.location='index.php?page=product_edit&slug=$slug1';
                    </script>
                ";
                $flag = false;
                exit;
            }
        }
        //Description
        $description = test_input($_POST["description"]);
        if (empty($_POST["description"])) {
            echo "
            <script>
                alert('Mô Tả Sản Phẩm không được phép rỗng');
                window.location='index.php?page=product_edit&slug=$slug1';
            </script>";
            $flag = false;
            exit;
        }
        //is_on_sale & sale_price
        $is_on_sale = test_input($_POST["is_on_sale"]);
        if ($is_on_sale == 1) {
        if ($sale_price === '' || $sale_price < 0) {
            echo "
                <script>
                    alert('Phải nhập Giá Giảm hợp lệ (>= 0) khi chọn Sản phẩm giảm giá');
                    window.location='index.php?page=product_edit&slug=$slug1';
                </script>
            ";
            $flag = false;
            exit;
        } else if ($sale_price >= $price) {
            echo "
                <script>
                    alert('Giá Giảm phải nhỏ hơn Giá Gốc');
                    window.location='index.php?page=product_edit&slug=$slug1';
                </script>
            ";
            $flag = false;
            exit;
        }
    }
    if ($is_on_sale == 0 && $sale_price > 0) {
        echo "
            <script>
                alert('Không được nhập Giá Giảm khi Sản phẩm không giảm giá');
                window.location='index.php?page=product_edit&slug=$slug1';
            </script>
        ";
        $flag = false;
        exit;
    }

        $i = $prod['image'];
        if (!empty($_FILES['image']['name'])) {
            require("../lib/file.php");
            $file = $_FILES['image'];
            $u = new Upload();
            $message = $u->doUpload($file);
            $i = $file['name'];
        }
        $check_prod_name = $f->getOne("SELECT * FROM product WHERE product_name = '$product_name' AND slug != '$slug'");
        $check_slug = $f->getOne("SELECT * FROM product WHERE slug = '$slug' AND slug != '$slug'");
        if (!$check_prod_name && !$check_slug && $flag) {
            $updateData = [
                'product_name' => $product_name,
                'slug' => $slug,
                'price' => $price,
                'description' => $description,
                'is_on_sale' => $is_on_sale,
                'sale_price' => $sale_price,
                'cat_id' => $cat_id,
                'image' => $i
            ];
            $f->editRecord("product", $slug1, $updateData);
            echo "<script>alert('Cập nhật sản phẩm thành công!'); window.location='index.php?page=product_list';</script>";
            exit;
        } else if($check_prod_name) {
            echo "
                <script>
                    alert('Tên sản phẩm $product_name đã tồn tại!');
                    window.location='index.php?page=product_edit&slug=$slug1';
                </script>
            ";
            exit;
        } else {
            echo "
                <script>
                    alert('Slug $slug đã tồn tại!');
                    window.location='index.php?page=product_edit&slug=$slug1';
                </script>
            ";
            exit;
        }
    }
?>
<style>
    #add-category {
        margin-bottom: 300px;
    }
    textarea {
        width: 100%;
        resize: vertical;
        padding: 10px;
        border-radius: 6px;
    }
</style>

<div class="main-panel">        
    <div class="content-wrapper" id="add-category">
        <div class="row"> 
            <div class="col-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Sửa Sản Phẩm</h4>
                        <p class="card-description">
                            Sửa sản phẩm <b><?= htmlspecialchars($prod['product_name']) ?></b>
                        </p>
                        <form class="forms-sample" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="prodname">Tên Sản Phẩm</label>
                                <input type="text" class="form-control" placeholder="Ten san pham" name="product_name" value="<?= htmlspecialchars($prod['product_name'])?>" id="prodname">
                            </div>
                            <div class="form-group">
                                <label for="slug">Slug</label>
                                <input type="text" class="form-control" placeholder="Slug" name="slug" value="<?= $prod['slug'] ?>" id="slug">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputName1">Hình hiện tại:</label><br>
                                <img src="../asset/images/<?= $prod['image'] ?>" width="200"> <br> <br>
                                <label for="exampleInputName1">Đổi Hình Ảnh(Nếu có)</label>
                                <input type="file" class="form-control" name="image">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputName1">Giá Sản Phẩm</label>
                                <input type="number" class="form-control" placeholder="Gia san pham" name="price" value="<?= $prod['price'] ?>">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputName1">Mô Tả</label>
                                <textarea name="description" rows="5"><?= $prod['description'] ?></textarea>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputName1">Sản Phẩm Giảm Giá</label>
                                <select name="is_on_sale" class="form-control">
                                    <option value="1" <?= ($prod['is_on_sale'] == 1) ? 'selected' : '' ?>>Có</option>
                                    <option value="0" <?= ($prod['is_on_sale'] == 0) ? 'selected' : '' ?>>Không</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputName1">Giá Giảm Sản Phẩm</label>
                                <input type="number" class="form-control" placeholder="Gia giam san pham" name="sale_price" value="<?= $prod['sale_price'] ?>">
                            </div>
                            <div class="form-group parent-select">
                                <label for="exampleSelectGender">Danh mục</label>
                                <select class="form-control" id="exampleSelectGender" name="cat_id">
                                    <?php foreach ($category as $value): ?>
                                        <option value="<?= $value['id'] ?>" <?= ($prod['cat_id'] == $value['id']) ? 'selected' : '' ?>>
                                            <?= $value['category_name'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                            </div>
                            <button type="submit" class="btn btn-primary me-2">Submit</button>
                            <a href="index.php?page=product_list" class="btn btn-light">Hủy</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function generateSlug(str) {
        return str
            .toLowerCase()
            .normalize("NFD") // split accented characters into base + accent
            .replace(/[\u0300-\u036f]/g, "") // remove accents
            .replace(/đ/g, "d") // Replace Vietnamese "đ"
            .replace(/Đ/g, "D") // Replace Vietnamese "Đ"
            .replace(/[^a-z0-9\s-]/g, "") // remove invalid chars
            .trim()
            .replace(/\s+/g, "-") // replace spaces with -
            .replace(/-+/g, "-"); // remove duplicate -
    }

    const prodnameInput = document.getElementById('prodname');
    const slugInput = document.getElementById('slug');

    prodnameInput.addEventListener('input', function() {
        slugInput.value = generateSlug(this.value);
    });
</script>