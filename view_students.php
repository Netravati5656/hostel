<?php
include "db.php";

$res = mysqli_query($conn,"SELECT * FROM students");
?>

<h2>Students</h2>

<table border="1">

<tr>
<th>ID</th>
<th>Name</th>
<th>Room</th>
<th>Phone</th>
</tr>

<?php while($r=mysqli_fetch_assoc($res)){ ?>

<tr>
<td><?= $r['id'] ?></td>
<td><?= $r['name'] ?></td>
<td><?= $r['room'] ?></td>
<td><?= $r['phone'] ?></td>
</tr>

<?php } ?>

</table>
