<?php
    $p = new Paginator();
    if(!isset($_GET['currentPage'])) {
        $page = 1;
    } else {
        $page = $_GET['currentPage'];
    }

    $limit = 10;
    $sql_paginator = "SELECT * FROM category WHERE trash = 0";
    $Tong_cat = $f->getAll($sql_paginator);

    $config = array(
        'base_url' => 'http://localhost/dothanhthuong/admin/index.php?page=cat_list',
        'total_rows' => count($Tong_cat),
        'per_page' => $limit,
        'cur_page' => $page
    );

    if (isset($_GET['status_slug'])) {
        $slug = $_GET['status_slug'];

        $sql_status = "SELECT status FROM category WHERE slug = '$slug'";
        $row = $f->getOne($sql_status);

        if ($row) {
            $newStatus = $row['status'] == 1 ? 0 : 1;
            $updateSql = "UPDATE category SET status = $newStatus WHERE slug = '$slug'";
            $f->setQuery($updateSql);

            echo "<script>alert('Cập nhật thành công!'); window.location='index.php?page=cat_list';</script>";
            exit;
        }
    }

    $p->init($config);
    $offset = ($page - 1) * $limit;
    $sql = "SELECT * FROM category WHERE trash = 0 ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $result = $f->getAll($sql);
?>
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">QUẢN LÝ DANH MỤC</h4>
                        <p class="card-description">
                            Thêm Danh Mục? <a href="<?=PATH_ADMIN?>page=cat_add" style="text-decoration: none;">Nhấn vào đây</a>
                        </p>
                        <p class="card-description">
                            Xem lại danh mục đã xóa tạm thời? <a href="<?=PATH_ADMIN?>page=cat_trash" style="text-decoration: none;">Nhấn vào đây</a>
                        </p>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                            <th>ID</th>
                                            <th>Tên danh mục</th>  
                                            <th>Trạng thái</th>
                                            <th>Danh mục cha</th>
                                            <th>Sửa</th>
                                            <th>Xóa</th>
                                        </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        foreach ($result as $value):
                                    ?>
                                    <tr>
                                        <td><?= $value['id'] ?></td>
                                        <td><?= htmlspecialchars($value['category_name']) ?></td>
                                        <td>
                                            <?php if ($value['status'] == 1) { ?>
                                                <a href="<?=PATH_ADMIN?>page=cat_list&status_slug=<?= $value['slug'] ?>"
                                                onclick="return confirm('Bạn muốn thay đổi trạng thái danh mục này thành ẩn?');">
                                                    <i class="mdi mdi-eye" style="font-size:20px; color: green;"></i>
                                                </a>
                                            <?php } else { ?>
                                                <a href="<?=PATH_ADMIN?>page=cat_list&status_slug=<?= $value['slug'] ?>"
                                                onclick="return confirm('Bạn muốn thay đổi trạng thái danh mục này thành hiện?');">
                                                    <i class="mdi mdi-eye-off" style="font-size:20px; color: gray;"></i>
                                                </a>
                                            <?php } ?>
                                        </td>

                                        <td>
                                            <?php
                                                if($value['parent'] == 0) {
                                                    echo "Danh mục cha";
                                                } else {
                                                    foreach($Tong_cat as $c) {
                                                        if($value['parent'] == $c['id']) {
                                                            echo $c['category_name'];
                                                        }
                                                    }
                                                }
                                            ?>
                                        </td>
                                        <td>
                                            <a href="<?=PATH_ADMIN?>page=cat_edit&Catslug=<?=$value['slug']?>" class="btn btn-primary btn-rounded btn-icon" onclick="return confirm('Bạn muốn sửa danh mục này?');">
                                                <i class="mdi mdi-grease-pencil"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="<?=PATH_ADMIN?>page=cat_trashDel&Catslug=<?=$value['slug']?>" class="btn btn-primary btn-rounded btn-icon" onclick="return confirm('Bạn muốn xóa danh mục này?');">
                                                <i class="mdi mdi-delete"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-7">
                            <div class="dataTables_paginate paging_simple_numbers" id="order-listing_paginate">
                                <?= $p->createLinks(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>