<?php
include 'db.php';

$message ="";
if($_SERVER['REQUEST_METHOD']=='POST'){
    $email=$_POST['email'];
    $pass=$_POST['password'];

    //find user by email
    $stmt = $conn->prepare("SELECT id,name,email,password FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result && $result->num_rows===1){
        $user=$result->fetch_assoc();
    
    //verify password
    if(password_verify($pass,$user['password'])){

        //save user in session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        //redirect to home page
        header("Location: index.php");
        exit();
    }else{
        $message = "Invalid email or password!";
    }

    }else{
    $message = "Invalid email or password!";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - My Ecommerce</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <h2>Welcome back</h2>
        <p class="auth-subtitle">Login to continue shopping.</p>

        <?php if ($message): ?>
            <div class="auth-message" style="background:#ffe6e6;border-color:#e03a3a;color:#a12121;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="example@gmail.com" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Your password" required>
            </div>

            <button type="submit" class="btn-primary">Login</button>

            <p class="auth-footer-text">
                Don’t have an account?
                <a href="register.php">Create one</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>