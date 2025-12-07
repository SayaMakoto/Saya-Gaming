<?php
    $sql = "SELECT * FROM category WHERE trash = 1";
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
                            Các danh mục bị xóa tạm thời
                        </p>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                            <th>ID</th>
                                            <th>Tên danh mục</th>  
                                            <th>Danh mục cha</th>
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
                                        <td><?= htmlspecialchars($value['category_name']) ?></td>
                                        <td>
                                            <?php
                                                if($value['parent'] == 0) {
                                                    echo "Danh mục cha";
                                                } else {
                                                    foreach($trash as $c) {
                                                        if($value['parent'] == $c['id']) {
                                                            echo $c['category_name'];
                                                        }
                                                    }
                                                }
                                            ?>
                                        </td>
                                        <td>
                                            <a href="<?=PATH_ADMIN?>page=cat_restore&Catslug=<?=$value['slug']?>" class="btn btn-primary btn-rounded btn-icon" onclick="return confirm('Bạn muốn khôi phục danh mục này?');">
                                                <i class="mdi mdi-backup-restore"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <a href="<?=PATH_ADMIN?>page=cat_delete&Catslug=<?=$value['slug']?>" class="btn btn-primary btn-rounded btn-icon" onclick="return confirm('Bạn muốn xóa vĩnh viễn danh mục này?');">
                                                <i class="mdi mdi-delete"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <a href="index.php?page=cat_list" class="btn btn-light">Hủy</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>