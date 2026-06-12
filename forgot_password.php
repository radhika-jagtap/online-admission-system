<?php
session_start();
include 'db.php';

if(isset($_POST['reset'])){

$email = mysqli_real_escape_string($conn,$_POST['email']);
$new_password = $_POST['new_password'];
$confirm_password = $_POST['confirm_password'];

$pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/";

if($new_password != $confirm_password){
echo "<script>alert('Passwords do not match');</script>";
}
elseif(!preg_match($pattern, $new_password)){
echo "<script>
alert('Password must contain:\\n- Minimum 8 characters\\n- Uppercase letter\\n- Lowercase letter\\n- Number\\n- Special character');
</script>";
}
else{

$check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($check) > 0){

$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

mysqli_query($conn,"UPDATE users SET password='$hashed_password' WHERE email='$email'");

echo "<script>
alert('Password updated successfully');
window.location='login.html';
</script>";
exit();

}else{
echo "<script>alert('Email not found');</script>";
}

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Forgot Password</title>

<link rel="stylesheet" href="loginrg.css">

</head>

<body class="form-body">

<div class="form-box">

<h2>Reset Password</h2>

<form method="POST">

<input type="email" name="email" placeholder="Enter Registered Email" required>

<!-- NEW PASSWORD -->
<div class="password-box">

<input type="password"
id="new_password"
name="new_password"
placeholder="New Password"
pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[@$!%*?&]).{8,}"
required>

<span class="toggle-password" onclick="togglePassword('new_password')">👁</span>

</div>

<!-- CONFIRM PASSWORD -->
<div class="password-box">

<input type="password"
id="confirm_password"
name="confirm_password"
placeholder="Confirm Password"
required>

<span class="toggle-password" onclick="togglePassword('confirm_password')">👁</span>

</div>

<button type="submit" name="reset">Reset Password</button>

</form>

</div>

<script>

function togglePassword(fieldId){

var pass = document.getElementById(fieldId);

if(pass.type === "password"){
pass.type = "text";
}else{
pass.type = "password";
}

}

</script>

</body>
</html>