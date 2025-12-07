<?php
    if (!isset($_GET['id'])) {
        header("Location: index.php?page=cart");
        exit;
    }

    $id = (int)$_GET['id'];
    if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
        $k = array_search($id, $_SESSION['cart']);
        if ($k !== false) {
            unset($_SESSION['cart'][$k]);
            unset($_SESSION['amount'][$k]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            $_SESSION['amount'] = array_values($_SESSION['amount']);
            $_SESSION['number_of_item'] = count($_SESSION['cart']);
        }
    }

    header("Location: index.php?page=cart");
    exit;
?>