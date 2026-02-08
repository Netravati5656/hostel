<?php
$conn = mysqli_connect("localhost", "root", "", "hostel1_db", 3307);

if (!$conn) {
    die("DB Error: " . mysqli_connect_error());
}
?>
