<?php
    $p = new Paginator();
    if(!isset($_GET['currentPage'])) {
        $page = 1;
    } else {
        $page = $_GET['currentPage'];
    }

    $limit = 10;
    $sql_paginator = "SELECT * FROM product WHERE trash = 0";
    $Tong_SP = $f->getAll($sql_paginator);

    $config = array(
        'base_url' => 'http://localhost/dothanhthuong/admin/index.php?page=product_list',
        'total_rows' => count($Tong_SP),
        'per_page' => $limit,
        'cur_page' => $page
    );

    if (isset($_GET['status_slug'])) {
        $slug = $_GET['status_slug'];

        $sql_status = "SELECT status FROM product WHERE slug = '$slug'";
        $row = $f->getOne($sql_status);

        if ($row) {
            $newStatus = $row['status'] == 1 ? 0 : 1;
            $updateSql = "UPDATE product SET status = $newStatus WHERE slug = '$slug'";
            $f->setQuery($updateSql);

            echo "<script>alert('Cập nhật thành công!'); window.location='index.php?page=product_list';</script>";
            exit;
        }
    }

    $p->init($config);
    $offset = ($page - 1) * $limit;
    $sql = 
        "SELECT p.*, category_name
        FROM product p
        JOIN category c ON p.cat_id = c.id
        WHERE p.trash = 0 
        ORDER BY p.id DESC
        LIMIT $limit OFFSET $offset";
    $result = $f->getAll($sql);
?>
<style>
    .content-wrapper {
        padding-right: 0.001rem !important;
        padding-left: 10px !important;
    }

    .card {
        margin: 0;
        border: none;
        width: 100%;
    }

    .table-responsive {
        margin: 0;
        padding: 0;
    }

    .card-body {
        padding-right: 10px !important;
        padding-left: 10px !important;
    }
    .table-responsive {
        overflow-x: hidden !important;
    }


</style>
<div class="main-panel">
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Quản lý Sản Phẩm</h4>
                <p class="card-description">
                    Thêm Sản Phẩm? <a href="<?=PATH_ADMIN?>page=product_add" style="text-decoration: none;">Nhấn vào đây</a>
                </p>
                <p class="card-description">
                    Xem lại sản phẩm đã xóa tạm thời? <a href="<?=PATH_ADMIN?>page=product_trash" style="text-decoration: none;">Nhấn vào đây</a>
                </p>
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            <div id="order-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <table id="order-listing" class="table dataTable no-footer" aria-describedby="order-listing_info">
                                            <thead>
                                                <tr>
                                                    <th style="width: 20px;">ID</th>
                                                    <th style="width: 20px;">Hình Ảnh</th>
                                                    <th style="width: 20px;">Tên Sản Phẩm</th>
                                                    <th style="width: 20px;">Danh Mục</th>
                                                    <th style="width: 20px;">Giá</th>
                                                    <th style="width: 20px;">Giá Khuyến Mãi</th>
                                                    <th style="width: 20px;">Trạng thái</th>
                                                    <th style="width: 20px;">Sửa</th>
                                                    <th style="width: 20px;">Xóa</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    foreach ($result as $value):
                                                ?>
                                                <tr class="odd">
                                                    <td><?= $value['id'] ?></td>
                                                    <td>
                                                        <img src="<?= BASE_URL ?>/asset/images/<?= $value['image'] ?>" 
                                                        alt="<?= $value['product_name'] ?>" 
                                                        onerror="this.onerror=null;this.src='<?= BASE_URL ?>/asset/images/no-image.png';" style="width: 100px; height: 80px; object-fit: cover; border-radius: 6px;">
                                                    </td>
                                                    <td><?= htmlspecialchars($value['product_name']) ?></td>
                                                    <td><?= htmlspecialchars($value['category_name']) ?></td>
                                                    <td><?= number_format($value['price'], 0, ',', '.') ?> đ</td>
                                                    <td>
                                                        <?php if($value['is_on_sale'] == 1) { ?>
                                                            <?= number_format($value['sale_price'], 0, ',', '.') ?> đ
                                                        <?php } else {?>
                                                            <p>-</p>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($value['status'] == 1) { ?>
                                                            <a href="<?=PATH_ADMIN?>page=product_list&status_slug=<?= $value['slug'] ?>"
                                                            onclick="return confirm('Bạn muốn thay đổi trạng thái danh mục này thành ẩn?');">
                                                                <i class="mdi mdi-eye" style="font-size:20px; color: green;"></i>
                                                            </a>
                                                        <?php } else { ?>
                                                            <a href="<?=PATH_ADMIN?>page=product_list&status_slug=<?= $value['slug'] ?>"
                                                            onclick="return confirm('Bạn muốn thay đổi trạng thái danh mục này thành hiện?');">
                                                                <i class="mdi mdi-eye-off" style="font-size:20px; color: gray;"></i>
                                                            </a>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <a href="<?=PATH_ADMIN?>page=product_edit&slug=<?=$value['slug']?>" class="btn btn-primary btn-rounded btn-icon" onclick="return confirm('Bạn muốn sửa sản phẩm này?');">
                                                            <i class="mdi mdi-grease-pencil"></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <a href="<?=PATH_ADMIN?>page=product_trashDel&slug=<?=$value['slug']?>" class="btn btn-primary btn-rounded btn-icon" onclick="return confirm('Bạn muốn xóa sản phẩm này?');">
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
        </div>
    </div>
</div>