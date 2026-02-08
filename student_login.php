<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE name='$username' AND phone='$password'";

    $res = mysqli_query($conn, $sql);

    if (!$res) {
        die("SQL Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($res) == 1) {

        $row = mysqli_fetch_assoc($res);

        $_SESSION['student'] = $row['name'];

        header("Location: student_dashboard.php");
        exit();

    } else {

        echo "❌ Wrong Login Details";
    }
}
else{
    echo "❌ Form Not Submitted";
}
?>
