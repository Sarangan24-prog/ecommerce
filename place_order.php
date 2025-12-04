<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$payment_method = $_POST['payment_method'];
$user_id = $_SESSION['user_id'];

$total = 0;

// total calculation
foreach ($_SESSION['cart'] as $pid => $qty) {
    $query = $conn->query("SELECT price FROM products WHERE id=$pid");
    $product = $query->fetch_assoc();
    $total += $product['price'] * $qty;
}

// Set payment status
$payment_status = ($payment_method == "COD") ? "Pending" : "Paid";

// Insert order
$stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, payment_method, payment_status) VALUES (?, ?, ?, ?)");
$stmt->bind_param("idss", $user_id, $total, $payment_method, $payment_status);
$stmt->execute();
$stmt->close();

// Clear cart
unset($_SESSION['cart']);

header("Location: order_success.php");
exit;
?>