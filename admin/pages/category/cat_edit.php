<?php
    $catslug = $_GET['Catslug'];
    $sql = "SELECT * FROM category WHERE slug = '$catslug'";
    $cat = $f->getOne($sql);
    if (!$cat) {
        echo "<script>alert('Danh mục không tồn tại hoặc đã bị xóa!'); window.location='index.php?page=cat_list';</script>";
        exit;
    }
    $category = $f->getAll("SELECT * FROM category");
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $catname = $_POST['catname'];
        $slug = $_POST['slug'];
        $parent = $_POST['parent'];
        $check = $f->getOne("SELECT * FROM category WHERE category_name = '$catname' AND slug != '$catslug'");
        if (!$check) {
            $updateData = [
                'category_name' => $catname,
                'slug' => $slug,
                'parent' => $parent
            ];
            $f->editRecord("category", $catslug, $updateData);

            echo "<script>alert('Cập nhật danh mục thành công!'); window.location='index.php?page=cat_list';</script>";
            exit;
        } else {
            echo "<script>alert('Tên danh mục $catname đã tồn tại!'); window.location='index.php?page=cat_edit&Catslug=$catslug';</script>";
            exit;
        }
    }
?>

<style>
    #edit-category {
        margin-bottom: 300px;
    }
</style>

<div class="main-panel">        
    <div class="content-wrapper" id="edit-category">
        <div class="row"> 
            <div class="col-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Sửa Danh Mục</h4>
                        <p class="card-description">
                            Sửa danh mục <b><?= htmlspecialchars($cat['category_name']) ?></b>
                        </p>
                        <form class="forms-sample" method="POST">
                            <div class="form-group">
                                <label for="catname">Tên Danh Mục</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="catname" 
                                       name="catname" 
                                       value="<?= htmlspecialchars($cat['category_name']) ?>" 
                                       placeholder="Tên danh mục" required>
                            </div>
                            <div class="form-group">
                                <label for="slug">Slug</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="slug" 
                                       name="slug" 
                                       value="<?= htmlspecialchars($cat['slug']) ?>" 
                                       placeholder="Slug" required>
                            </div>
                            <div class="form-group parent-select">
                                <label for="parent">Danh mục cha</label>
                                <select class="form-control" id="parent" name="parent">
                                    <option value="0" <?= ($cat['parent'] == 0) ? 'selected' : '' ?>>Danh Mục Cha</option>
                                    <?php foreach ($category as $value): ?>
                                        <?php if ($value['id'] != $cat['id']): ?>
                                            <option value="<?= $value['id'] ?>" 
                                                <?= ($cat['parent'] == $value['id']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($value['category_name']) ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary me-2">Cập nhật</button>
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