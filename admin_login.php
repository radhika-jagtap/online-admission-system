<?php
session_start();
include 'db.php';

$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

$sql = "SELECT * FROM admin WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);

    if ($row['password'] == $password) {   // abhi simple check
        $_SESSION['admin'] = $email;
        header("Location: admin.php");
        exit();
    } else {
        echo "Wrong Password";
    }
} else {
    echo "Admin not found";
}
?>