<?php
    $product_name = $slug = $price = $description = $is_on_sale = $sale_price = $cat_id = "";
    $flag = true;
    $category = $f->getAll("SELECT * FROM category WHERE trash = 0 AND parent != 0");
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
                    window.location='index.php?page=product_add';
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
                        window.location='index.php?page=product_add';
                    </script>
                ";
                $flag = false;
                exit;
            }
        }
        //Slug
        if (empty($_POST["slug"])) {
            echo "
                <script>
                    alert('Slug không được phép rỗng');
                    window.location='index.php?page=product_add';
                </script>
            ";
            $flag = false;
            exit;
        }
        //Price
        if (empty($_POST["price"])) {
            echo "
                <script>
                    alert('Giá Sản Phẩm không được phép rỗng');
                    window.location='index.php?page=product_add';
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
                        window.location='index.php?page=product_add';
                    </script>
                ";
                $flag = false;
                exit;
            }
        }
        //Description
        if (empty($_POST["description"])) {
            echo "
            <script>
                alert('Mô Tả Sản Phẩm không được phép rỗng');
                window.location='index.php?page=product_add';
            </script>";
            $flag = false;
            exit;
        }
        //is_on_sale & sale_price
        if ($is_on_sale == 1) {
            if (empty($sale_price)) {
                echo "
                    <script>
                        alert('Phải nhập Giá Giảm khi chọn Sản phẩm giảm giá');
                        window.location='index.php?page=product_add';
                    </script>
                ";
                $flag = false;
                exit;
            } else if ($sale_price >= $price) {
                echo "
                    <script>
                        alert('Giá Giảm phải nhỏ hơn Giá Gốc');
                        window.location='index.php?page=product_add';
                    </script>
                ";
                $flag = false;
                exit;
            }
        }
        if ($is_on_sale == 0 && !empty($sale_price)) {
            echo "
                <script>
                    alert('Không được nhập Giá Giảm khi Sản phẩm không giảm giá');
                    window.location='index.php?page=product_add';
                </script>
            ";
            $flag = false;
            exit;
        }
        //image
        if ($_FILES['image']['size'] == 0) {
            echo "
                <script>
                    alert('Vui lòng chọn ảnh sản phẩm');
                    window.location='index.php?page=product_add';
                </script>
            ";
            $flag = false;
        }

        if($flag == true) {
            $check_product_name = $f->CheckExist("product", "product_name", $product_name);
            $check_slug = $f->CheckExist("product", "slug", $slug);
            if($check_product_name == true && $check_slug == true) {
                require("../lib/file.php");
                $file = $_FILES['image'];
                $i = $file['name'];
                $u = new Upload();
                $massage = $u->doUpload($file);
                echo "<script>alert('$massage');</script>";

                $product = [
                    'product_name' => $product_name,
                    'slug' => $slug,
                    'price' => $price,
                    'description' => $description,
                    'is_on_sale' => $is_on_sale,
                    'sale_price' => $sale_price,
                    'cat_id' => $cat_id,
                    'image' => $i
                ];
                $f->addRecord("product", $product);
                echo "<script>alert('Thêm Sản Phẩm Thành Công'); window.location='index.php?page=product_list';</script>";
                exit;
            } else if($check_product_name == false) {
                echo "<script>alert('Đã tồn tại Tên Sản Phẩm trong bảng product'); window.location='index.php?page=product_add';</script>";
                exit;
            } else {
                echo "<script>alert('Đã tồn tại Slug trong bảng product'); window.location='index.php?page=product_add';</script>";
                exit;
            }
        }
    }
?>
<style>
    #add-category {
        margin-bottom: 300px;
    }
</style>

<div class="main-panel">        
    <div class="content-wrapper" id="add-category">
        <div class="row"> 
            <div class="col-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Thêm Sản Phẩm</h4>
                        <p class="card-description">
                            Thêm Sản Phẩm vào bảng Product
                        </p>
                        <form class="forms-sample" method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="prodname">Tên Sản Phẩm</label>
                                <input type="text" class="form-control" placeholder="Ten san pham" name="product_name" id="prodname">
                            </div>
                            <div class="form-group">
                                <label for="slug">Slug</label>
                                <input type="text" class="form-control" placeholder="Slug" name="slug" id="slug">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputName1">Hình Ảnh</label>
                                <input type="file" class="form-control" name="image">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputName1">Giá Sản Phẩm</label>
                                <input type="number" class="form-control" placeholder="Gia san pham" name="price">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputName1">Mô Tả</label>
                                <input type="text" class="form-control" placeholder="Mo ta san pham" name="description">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputName1">Sản Phẩm Giảm Giá</label>
                                <select name="is_on_sale" class="form-control">
                                    <option value="1">Có</option>
                                    <option value="0">Không</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputName1">Giá Giảm Sản Phẩm</label>
                                <input type="number" class="form-control" placeholder="Gia giam san pham" name="sale_price">
                            </div>
                            <div class="form-group parent-select">
                                <label for="exampleSelectGender">Danh mục</label>
                                <select class="form-control" id="exampleSelectGender" name="cat_id">
                                    <?php foreach ($category as $value): ?>
                                        <option value="<?= $value['id'] ?>"><?= $value['category_name'] ?></option>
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