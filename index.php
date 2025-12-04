<?php
include 'db.php';

echo "connected successfully!<br>";

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>



<!--if($result && $result->num_rows > 0){
    $row = $result->fetch_assoc();
    echo "sample product: " . $row['name'] ." - Rs . " .$row['price'];
}
    else {
        echo "No products found.";
}-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
     
    <div class="container">
        <h3>Products</h3>

        <div class="product-grid">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="product-card">
                        <img src="assets/images/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars ($row['name']); ?>">
                        <h4><?php echo htmlspecialchars ($row['name']); ?></h4>
                        <p>Rs. <?php echo number_format ($row['price'],2); ?></p>
                        
                        <a href="#" class="btn-sm">View Details</a>
                         <form method="POST" action="add_to_cart.php" style="margin-top:8px;">
        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
        <button type="submit" class="btn-sm">Add to Cart</button>
    </form>
                    </div>
                    <?php endwhile; ?>
                    <?php else: ?>
                        <p>No products found.</p>
                        
                        <?php endif; ?>
        </div>
    </div>

    
</body>
</html>