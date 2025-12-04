 <div class="navbar">
    <h2>My Ecommerce</h2>
    <div>
        <a href="index.php">Home</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <span style="margin-right:10px;">
                Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </span>
            <a href="cart.php">Cart</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Signup</a>
            <a href="cart.php">Cart</a>
        <?php endif; ?>
    </div>
</div>
