<?php
session_start();
include 'db.php';

/* ===============================
   SECURITY CHECK
=================================*/

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

/* ===============================
   VALIDATION
=================================*/

if(isset($_POST['admission_id']) && isset($_POST['status'])){

    $admission_id = mysqli_real_escape_string($conn, $_POST['admission_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    /* ===============================
       UPDATE ADMISSION STATUS
    =================================*/

    $sql = "UPDATE admission 
            SET status='$status' 
            WHERE admission_id='$admission_id'";

    if(mysqli_query($conn, $sql)){
        header("Location: admin.php");
        exit();
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }

} else {
    echo "Invalid Request";
}
?>