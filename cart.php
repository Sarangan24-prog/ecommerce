<?php
include 'db.php';

// require login to view cart
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$cartItems = [];
$total = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));

    // get product details for ids in cart
    $sql = "SELECT * FROM products WHERE id IN ($ids)";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        $pid = $row['id'];
        $qty = $_SESSION['cart'][$pid];
        $row['qty'] = $qty;
        $row['subtotal'] = $qty * $row['price'];
        $total += $row['subtotal'];
        $cartItems[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart - My Ecommerce</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="container">
    <h3>Your Cart</h3>

    <?php if (empty($cartItems)): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
        <table class="cart-table">
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price (Rs.)</th>
                <th>Subtotal (Rs.)</th>
            </tr>
            <?php foreach ($cartItems as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo $item['qty']; ?></td>
                    <td><?php echo number_format($item['price'], 2); ?></td>
                    <td><?php echo number_format($item['subtotal'], 2); ?></td>
                     

                </tr>
                 
            <?php endforeach; ?>
            <tr>
                <td colspan="3" style="text-align:right;"><strong>Total:</strong></td>
                <td><strong><?php echo number_format($total, 2); ?></strong></td>
            </tr>
        </table>
        <br>
        <a href="checkout.php" class="btn-primary">Proceed to Checkout</a>
    <?php endif; ?>
</div>

</body>
</html>
