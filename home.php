<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seavia Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="navbar">
    SEAVIA Cruise Line |
    <a href="#">Home</a>
    <a href="#">Book Cruise</a>
    <a href="#">My Bookings</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>DISCOVER THE SEA, TRAVEL IN COMFORT</h2>
    <p style="text-align:center;">
        Welcome, <b><?php echo $_SESSION['user']; ?></b> 🌊  
    </p>
</div>

</body>
</html>
