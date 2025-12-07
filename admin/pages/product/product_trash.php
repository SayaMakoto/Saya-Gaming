<?php
    $p = new Paginator();
    if(!isset($_GET['currentPage'])) {
        $page = 1;
    } else {
        $page = $_GET['currentPage'];
    }

    $limit = 10;
    $sql_paginator = "SELECT * FROM product WHERE trash = 1";
    $Tong_SP = $f->getAll($sql_paginator);

    $config = array(
        'base_url' => 'http://localhost/dothanhthuong/admin/index.php?page=product_trash',
        'total_rows' => count($Tong_SP),
        'per_page' => $limit,
        'cur_page' => $page
    );

    $p->init($config);
    $offset = ($page - 1) * $limit;
    $sql = 
        "SELECT p.*, category_name
        FROM product p
        JOIN category c ON p.cat_id = c.id
        WHERE p.trash = 1
        LIMIT $limit OFFSET $offset
    ";
    $trash = $f->getAll($sql);
?>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Thùng Rác</h4>
                        <p class="card-description">
                            Các sản phẩm bị xóa tạm thời
                        </p>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                            <th>ID</th>
                                            <th>Tên sản phẩm</th>  
                                            <th>Danh mục</th>
                                            <th>Khôi Phục</th>
                                            <th>Xóa</th>
                                        </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        foreach ($trash as $value):
                                    ?>
                                    <tr>
                                        <td><?= $value['id'] ?></td>
                                        <td><?= htmlspecialchars($value['product_name']) ?></td>
                                        <td><?= htmlspecialchars($value['category_name']) ?></td>
                                        <td>
                                            <a href="<?=PATH_ADMIN?>page=product_restore&slug=<?=$value['slug']?>" class="btn btn-primary btn-rounded btn-icon" onclick="return confirm('Bạn muốn khôi phục sản phẩm này?');">
                                                <i class="mdi mdi-backup-restore"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="<?=PATH_ADMIN?>page=product_delete&slug=<?=$value['slug']?>" class="btn btn-primary btn-rounded btn-icon" onclick="return confirm('Bạn muốn xóa vĩnh viễn sản phẩm này?');">
                                                <i class="mdi mdi-delete"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="dataTables_paginate paging_simple_numbers" id="order-listing_paginate">
                        <?= $p->createLinks(); ?>
                        <a href="index.php?page=product_list" class="btn btn-light">Quay lại</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>