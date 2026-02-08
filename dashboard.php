<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.html");
    exit();
}
?>

<h2>Welcome <?php echo $_SESSION['username']; ?> 👋</h2>

<h3>Admin Dashboard</h3>

<a href="logout.php">Logout</a>
