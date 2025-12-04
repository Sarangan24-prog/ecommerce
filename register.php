<?php
include 'db.php'; // database connection

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // Hash password for security
    $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);

    // Insert user into the database
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashedPassword);

    if ($stmt->execute()) {
        $message = "Registration successful. <a href='login.php'>Click here to login</a>";
    } else {
        $message = "Email already exists!";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>  <!-- Reusable Navbar -->

<div class="auth-wrapper">
    <div class="auth-card">
        <h2>Create your account</h2>
        <p class="auth-subtitle">Join My Ecommerce and start shopping.</p>

        <?php if ($message): ?>
            <div class="auth-message">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Name</label>
                <input type="text" name="name" placeholder="Enter your full name" required>
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="example@gmail.com" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Minimum 6 characters" required>
            </div>

            <button type="submit" class="btn-primary">Sign Up</button>

            <p class="auth-footer-text">
                Already have an account?
                <a href="login.php">Login here</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>


 