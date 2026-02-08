<?php
include "db.php";

if(isset($_POST['save'])){

    $name = $_POST['name'];
    $room = $_POST['room'];
    $phone = $_POST['phone'];

    mysqli_query($conn,
    "INSERT INTO students(name,room,phone)
     VALUES('$name','$room','$phone')");

    echo "Student Added";
}
?>

<form method="POST">

<input type="text" name="name" placeholder="Name" required><br><br>

<input type="text" name="room" placeholder="Room" required><br><br>

<input type="text" name="phone" placeholder="Phone" required><br><br>

<button name="save">Save</button>

</form>
