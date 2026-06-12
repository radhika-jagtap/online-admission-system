<?php

include 'db.php';

$id = $_GET['id'];

/* Delete fees */

mysqli_query($conn,"DELETE FROM fees WHERE student_id='$id'");

/* Delete admission */

mysqli_query($conn,"DELETE FROM admission WHERE student_id='$id'");

/* Delete student */

mysqli_query($conn,"DELETE FROM student WHERE student_id='$id'");

header("Location: admin.php");

?>