<?php
    if(isset($_SESSION['user'])) {
        $user = $_SESSION['user'];
        $id = $user['id'];
    }

    if (isset($_POST['order'])) {
        $fullname = trim($_POST['fullname']);
        $phone = trim($_POST['phone']);
        $email = trim($_POST['email']);
        $address = trim($_POST['address']);

        if ($fullname != "" && $address != "") {
            $sql_order = "
                INSERT INTO orders (user_id, fullname, phone, email, address, order_date, total)
                VALUES ('$id', '$fullname', '$phone', '$email', '$address', NOW(), 0)
            ";
            $order_id = $f->Insert($sql_order);

            $total = 0;
            for ($i = 0; $i < count($_SESSION['cart']); $i++) {
                $id = $_SESSION['cart'][$i];
                $qty = $_SESSION['amount'][$i];
                $sql = "SELECT * FROM product WHERE id = $id";
                $p = $f->getOne($sql);
                if ($p) {
                    $price = ($p['is_on_sale'] == 1) ? $p['sale_price'] : $p['price'];
                    $subtotal = $price * $qty;
                    $total += $subtotal;
                    $sql_detail = "
                        INSERT INTO order_detail (order_id, product_id, quantity)
                        VALUES ($order_id, $id, $qty)
                    ";
                    $f->setQuery($sql_detail);
                }
            }

            $sql_update_total = "UPDATE orders SET total = $total WHERE id = $order_id";
            $f->setQuery($sql_update_total);

            unset($_SESSION['cart']);
            unset($_SESSION['amount']);

            echo "<script>alert('Đặt hàng thành công!'); window.location='index.php?page=home';</script>";
            exit;
        } else {
            echo "<script>alert('Vui lòng điền đầy đủ thông tin.');</script>";
        }
    }
?>


<style>
    .right-content {
        margin-top: 80px;
    }
</style>

<div class="page-heading header-text"> 
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3>THANH TOÁN ĐƠN HÀNG</h3>
                <span class="breadcrumb"><a href="<?= PATH ?>page=home">Trang chủ</a> > <a href="<?= PATH ?>page=cart">Giỏ hàng</a> > Thanh toán</span>
            </div>
        </div>
    </div>
</div>

<div class="contact-page section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 align-self-center">
                <div class="left-text">
                    <div class="section-heading">
                        <h6>Thông tin đặt hàng</h6>
                        <h2>Xác nhận thông tin</h2>
                    </div>
                    <form action="<?= PATH ?>page=checkout" method="POST" class="form">
                        <label>Họ tên:</label>
                            <input type="text" name="fullname">
                        <label>Số điện thoại:</label>
                            <input type="text" name="phone">
                        <label>Email:</label>
                            <input type="email" name="email">
                        <label>Địa chỉ:</label>
                            <input type="text" name="address">
                        <button type="submit" name="order" class="btn btn-success mt-3">Gửi đơn hàng</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="right-content">
                    <div class="row align-items-start">
                        <h6>Giỏ hàng của bạn</h6>
                    </div>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Tên sản phẩm</th>
                                <th>Đơn giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $total = 0;
                                if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
                                    for ($i = 0; $i < count($_SESSION['cart']); $i++) {
                                        $id = $_SESSION['cart'][$i];
                                        $qty = $_SESSION['amount'][$i];
                                        $sql = "SELECT * FROM product WHERE id = $id";
                                        $p = $f->getOne($sql);
                                        if (!$p) continue;
                                        $price = ($p['is_on_sale'] == 1) ? $p['sale_price'] : $p['price'];
                                        $subtotal = $price * $qty;
                                        $total += $subtotal;
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($p['product_name']) ?></td>
                                <td>
                                    <span class="price-final">
                                        <?= number_format($price, 0, ',', '.') ?> ₫
                                    </span>
                                </td>
                                <td><?= $qty ?></td>
                                <td><?= number_format($subtotal) ?>₫</td>
                            </tr>
                            <?php
                                }
                            }
                            ?>
                            <tr>
                                <td colspan="3"><b>Tổng cộng</b></td>
                                <td><b><?= number_format($total) ?>₫</b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
