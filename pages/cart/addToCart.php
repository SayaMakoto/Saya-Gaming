<?php
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
        $_SESSION['amount'] = array();
        $_SESSION['number_of_item'] = 0;
    }

    $id = isset($_POST['id']) ? $_POST['id'] : 0;
    $quantity = isset($_POST['quantity']) ? max(1, $_POST['quantity']) : 1;

    if ($id > 0) {
        $k = array_search($id, $_SESSION['cart']);
        if ($k === false) {
            $_SESSION['cart'][] = $id;
            $_SESSION['amount'][] = $quantity;
            $_SESSION['number_of_item']++;
        } else {
            $_SESSION['amount'][$k] += $quantity;
        }
    }

    echo "<script>window.location.href='index.php?page=cart';</script>";
    exit;
?>
