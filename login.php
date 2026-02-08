<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users 
            WHERE username='$username' 
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        // If admin → admin dashboard
        if($row['role'] == "admin"){
            header("Location: dashboard.php");
        }
        // Normal user
        else{
            header("Location: user_dashboard.php");
        }

        exit();

    }else{
        echo "❌ Wrong Login";
    }
}
?>
