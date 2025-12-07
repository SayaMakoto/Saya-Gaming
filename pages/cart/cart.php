<?php
if (!isset($_SESSION["user"])) {
    echo "<script>alert('Vui lòng đăng nhập để xem giỏ hàng'); window.location='index.php?page=login';</script>";
    exit;
}

if (!isset($_SESSION["cart"]) || $_SESSION["number_of_item"] == 0) {
    echo "<script>alert('Chưa có sản phẩm trong giỏ hàng'); window.location='index.php?page=home';</script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["quantity"])) {
    foreach ($_POST["quantity"] as $id => $qty) {
        $k = array_search($id, $_SESSION["cart"]);
        if ($k !== false) {
            $_SESSION["amount"][$k] = max(1, (int)$qty);
        }
    }
    echo "<script>alert('Cập nhật giỏ hàng thành công!'); window.location='index.php?page=cart';</script>";
    exit;
}

$total = 0;
?>
<div class="page-heading header-text">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3>Giỏ Hàng Của Bạn</h3>
                <span class="breadcrumb">
                    <a href="<?= PATH ?>page=home">Trang Chủ</a> > Giỏ Hàng
                </span>
            </div>
        </div>
    </div>
</div>
<div class="container mt-5 mb-5">
    <form method="post">
        <table class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Đơn giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                    <th>Hành động</th>
                    <th>ID</th>
                </tr>
            </thead>
            <tbody>
                <?php
                for ($i = 0; $i < count($_SESSION['cart']); $i++) {
                    $id = $_SESSION['cart'][$i];
                    $qty = $_SESSION['amount'][$i];

                    $sql = "SELECT * FROM product WHERE id = $id AND status = 1 AND trash = 0";
                    $product = $f->getOne($sql);

                    if (!$product) continue;

                    $price = ($product['is_on_sale'] == 1) ? $product['sale_price'] : $product['price'];
                    $subtotal = $price * $qty;
                    $total += $subtotal;
                ?>
                <tr>
                    <td><img src="asset/images/<?= $product['image'] ?>" width="60" height="80"></td>
                    <td><?= htmlspecialchars($product['product_name']) ?></td>
                    <td><?= number_format($price, 0, ',', '.') ?>₫</td>
                    <td>
                        <input type="number" name="quantity[<?= $id ?>]" value="<?= $qty ?>" min="1" class="form-control text-center" style="width:70px;margin:auto;">
                    </td>
                    <td><?= number_format($subtotal, 0, ',', '.') ?>₫</td>
                    <td>
                        <a href="index.php?page=deleteFromCart&id=<?= $id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?');">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                    <td><?= $product['id']?></td>
                </tr>
                <?php } ?>
                <tr>
                    <td colspan="4" class="text-end fw-bold">Tổng cộng</td>
                    <td colspan="3" class="fw-bold"><?= number_format($total, 0, ',', '.') ?>₫</td>
                </tr>
            </tbody>
        </table>

        <div class="text-end">
            <button type="submit" class="btn btn-success">Cập nhật</button>
            <a href="index.php?page=deleteCart" class="btn btn-warning" onclick="return confirm('Bạn có chắc muốn hủy toàn bộ giỏ hàng không?');">Hủy giỏ hàng</a>
            <a href="index.php?page=checkout" class="btn btn-primary">Thanh toán</a>
        </div>
    </form>
</div>
