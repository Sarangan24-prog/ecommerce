<?php
include 'db.php';

// require login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<p>Your cart is empty. <a href='index.php'>Shop now</a></p>";
    exit;
}

// calculate total
$total = 0;
foreach ($_SESSION['cart'] as $pid => $qty) {
    $query = $conn->query("SELECT price FROM products WHERE id=$pid");
    $product = $query->fetch_assoc();
    $total += $product['price'] * $qty;
}
?>
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - My Ecommerce</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="checkout-wrapper">
    <div class="checkout-card">
        <h2>Checkout</h2>
        <p class="checkout-total">
            Total payable: <strong>Rs. <?php echo number_format($total, 2); ?></strong>
        </p>

        <form method="POST" action="place_order.php">
            <h3 class="checkout-heading">Choose payment method</h3>

            <div class="payment-options">

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="Card" required>
                    <div class="payment-content">
                        <div class="payment-title">Credit / Debit Card</div>
                        <div class="payment-desc">Visa / MasterCard (demo only)</div>
                    </div>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="COD" required>
                    <div class="payment-content">
                        <div class="payment-title">Cash on Delivery (COD)</div>
                        <div class="payment-desc">Pay when the order is delivered</div>
                    </div>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="Bank Transfer" required>
                    <div class="payment-content">
                        <div class="payment-title">Bank Transfer</div>
                        <div class="payment-desc">We’ll show account details on confirmation</div>
                    </div>
                </label>

            </div>

            <button type="submit" class="btn-primary btn-full">
                Confirm & Place Order
            </button>

            <p class="checkout-note">
                This is a demo payment screen – no real money will be charged.
            </p>
        </form>
    </div>
</div>

</body>
</html>
