<?php
include 'db.php'; // session_start() is already inside

// (Optional) Require login for adding to cart
if (!isset($_SESSION['user_id'])) {
    // not logged in → send to login
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;

    if ($productId > 0) {
        // initialize cart if not exist
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // if product already in cart, increase quantity
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] += 1;
        } else {
            $_SESSION['cart'][$productId] = 1;
        }
    }
}

// after adding, go to cart page
header("Location: cart.php");
exit;
