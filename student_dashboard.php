<?php
session_start();

if (!isset($_SESSION['student'])) {
    header("Location: student_login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
</head>
<body>

<h2>Welcome <?php echo $_SESSION['student']; ?> 🎉</h2>

<p>This is Student Dashboard</p>

<a href="logout.php">Logout</a>

</body>
</html>
