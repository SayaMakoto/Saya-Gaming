<?php
    $catname = $slug = "";
    $flag = true;
    $category = $f->getAll("SELECT * FROM category WHERE trash = 0 AND parent = 0");
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $catname = $_POST['catname'];
        $slug = $_POST['slug'];
        $parent = $_POST['parent'];
        //Catname
        if (empty($_POST["catname"])) {
            echo "<script>alert('Tên Danh Mục không được phép rỗng'); window.location='index.php?page=cat_add';</script>";
            $flag = false;
        }
        //Slug
        if (empty($_POST["slug"])) {
            echo "<script>alert('Slug không được phép rỗng'); window.location='index.php?page=cat_add';</script>";
            $flag = false;
        }
        if($flag == true) {
            $cat = [
                'category_name' => $catname,
                'slug' => $slug,
                'parent' => $parent
            ];
            $check_catname = $f->CheckExist("category", "category_name", $catname);
            $check_slug = $f->CheckExist("category", "slug", $slug);
            if($check_catname == true && $check_slug == true) {
                $f->addRecord("category", $cat);
                echo "<script>alert('Thêm Danh Mục Thành Công'); window.location='index.php?page=cat_list';</script>";
            } else if($check_catname == false) {
                echo "<script>alert('Đã tồn tại Tên Danh Mục trong bảng category'); window.location='index.php?page=cat_add';</script>";
            } else {
                echo "<script>alert('Đã tồn tại Slug trong bảng category'); window.location='index.php?page=cat_add';</script>";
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
                        <h4 class="card-title">Thêm Danh Mục</h4>
                        <p class="card-description">
                            Thêm danh mục vào bảng category
                        </p>
                        <form class="forms-sample" method="POST">
                            <div class="form-group">
                                <label for="catname">Tên Danh Mục</label>
                                <input type="text" class="form-control" id="catname" placeholder="Ten danh muc" name="catname">
                            </div>
                            <div class="form-group">
                                <label for="slug">Slug</label>
                                <input type="text" class="form-control" id="slug" placeholder="Slug" name="slug">
                            </div>
                            <div class="form-group parent-select">
                                <label for="exampleSelectGender">Danh mục cha</label>
                                <select class="form-control" id="exampleSelectGender" name="parent">
                                    <option value="0">Danh Mục Cha</option>
                                    <?php foreach ($category as $value): ?>
                                        <option value="<?= $value['id'] ?>"><?= $value['category_name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary me-2">Submit</button>
                            <a href="index.php?page=cat_list" class="btn btn-light">Hủy</a>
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

    const catnameInput = document.getElementById('catname');
    const slugInput = document.getElementById('slug');

    catnameInput.addEventListener('input', function() {
        slugInput.value = generateSlug(this.value);
    });
</script>