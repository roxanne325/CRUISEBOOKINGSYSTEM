<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seavia Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
    <h2>WELCOME BACK</h2>
    <form action="process_login.php" method="POST">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">SIGN IN</button>
    </form>
    <p style="text-align:center;margin-top:10px;">
        Don’t have an account? <a href="register.php">Register Here</a>
    </p>
</div>

</body>
</html>
