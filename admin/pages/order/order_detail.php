<?php
    $id = $_GET['id'];

    $sql_order = "SELECT * FROM orders WHERE id = $id";
    $order = $f->getOne($sql_order);

    $sql_prod = 
        "SELECT od.*, p.*
        FROM order_detail od
        JOIN product p ON od.product_id = p.id
        WHERE od.order_id = $id
    ";
    $prod_detail = $f->getAll($sql_prod);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $delivery = $_POST['delivery'];
        $updateData = [
            'delivery' => $delivery
        ];
        $f->editRecord_id("orders", $id, $updateData);
        echo "<script>alert('Cập nhật trạng thái đơn hàng thành công!'); 
            window.location='index.php?page=order_detail&id=$id';
            </script>";
        exit;
    }
?>

<div class="container mt-4">
    <h3 class="text-primary mb-4">Chi tiết đặt hàng</h3>
    <div class="row">
        <!-- Cột trái: thông tin đơn -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <p><strong>Mã hóa đơn:</strong> <?= $order['id'] ?></p>
                    <p><strong>Tên khách hàng:</strong> <?= htmlspecialchars($order['fullname']) ?></p>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="delivery" class="form-label"><strong>Tình trạng đơn hàng:</strong></label>
                            <select name="delivery" id="delivery" class="form-select">
                                <option value="0" <?= ($order['delivery'] == 0) ? 'selected' : '' ?>>Chờ xác nhận</option>
                                <option value="1" <?= ($order['delivery'] == 1) ? 'selected' : '' ?>>Đã xác nhận</option>
                                <option value="2" <?= ($order['delivery'] == 2) ? 'selected' : '' ?>>Đang giao hàng</option>
                                <option value="3" <?= ($order['delivery'] == 3) ? 'selected' : '' ?>>Đã giao</option>
                                <option value="4" <?= ($order['delivery'] == 4) ? 'selected' : '' ?>>Hủy hàng</option>
                                <option value="5" <?= ($order['delivery'] == 5) ? 'selected' : '' ?>>Trả hàng</option>
                                <option value="6" <?= ($order['delivery'] == 6) ? 'selected' : '' ?>>Giao không thành công</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Cập nhật</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Cột phải: chi tiết sản phẩm -->
        <div class="col-md-8">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $total = 0;
                        foreach($prod_detail as $item): 
                            $price = ($item['is_on_sale'] == 1) ? $item['sale_price'] : $item['price'];
                            $subtotal = $price * $item['quantity'];
                            $total += $subtotal;
                    ?>
                    <tr>
                        <td style="width: 100px;">
                            <img src="../asset/images/<?= htmlspecialchars($item['image']) ?>" 
                                 class="img-fluid rounded" style="max-height: 80px;">
                        </td>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <?php
                            $price = ($item['is_on_sale'] == 1) ? $item['sale_price'] : $item['price'];
                            $subtotal = $price * $item['quantity'];
                        ?>
                        <td>
                            <?php if ($item['is_on_sale'] == 1): ?>
                                <?= number_format($item['sale_price']) ?>
                            <?php else: ?>
                                <span class="fw-bold"><?= number_format($item['price']) ?> ₫</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($subtotal) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="fw-bold table-light">
                        <td colspan="4" class="text-end">Tổng cộng</td>
                        <td><?= number_format($total) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            <a href="index.php?page=order_list" class="btn btn-secondary">
                <i class="mdi mdi-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>
</div>
