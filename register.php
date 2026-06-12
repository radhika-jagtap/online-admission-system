<?php
include 'db.php';

if(isset($_POST['register'])){

    $name   = mysqli_real_escape_string($conn,$_POST['name']);
    $email  = mysqli_real_escape_string($conn,$_POST['email']);
    $mobile = mysqli_real_escape_string($conn,$_POST['mobile']);
    $raw_password = $_POST['password'];

    /* =========================
       PASSWORD VALIDATION
    ========================= */

    // Minimum 8 characters, 1 uppercase, 1 lowercase, 1 number, 1 special char
    if(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/', $raw_password)){
        echo "<script>
                alert('Password must be minimum 8 characters and include uppercase, lowercase, number and special character');
                window.location='register.html';
              </script>";
        exit();
    }

    /* =========================
       CHECK DUPLICATE EMAIL
    ========================= */
    $check_email = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check_email) > 0){
        echo "<script>alert('Email already exists'); window.location='register.html';</script>";
        exit();
    }

    /* =========================
       CHECK DUPLICATE MOBILE
    ========================= */
    $check_mobile = mysqli_query($conn,"SELECT * FROM users WHERE mobile='$mobile'");
    if(mysqli_num_rows($check_mobile) > 0){
        echo "<script>alert('Mobile number already exists'); window.location='register.html';</script>";
        exit();
    }

    /* =========================
       CHECK UNIQUE PASSWORD
    ========================= */

    $all_users = mysqli_query($conn,"SELECT password FROM users");
    while($row = mysqli_fetch_assoc($all_users)){
        if(password_verify($raw_password, $row['password'])){
            echo "<script>
                    alert('This password is already used by another user. Please choose a different password.');
                    window.location='register.html';
                  </script>";
            exit();
        }
    }

    /* =========================
       HASH PASSWORD
    ========================= */
    $password = password_hash($raw_password, PASSWORD_DEFAULT);

    /* =========================
       INSERT INTO USERS
    ========================= */
    $insert_user = mysqli_query($conn,"
        INSERT INTO users(name,email,mobile,password)
        VALUES('$name','$email','$mobile','$password')
    ");

    if($insert_user){

        $user_id = mysqli_insert_id($conn);

        mysqli_query($conn,"
            INSERT INTO student(user_id)
            VALUES('$user_id')
        ");

        echo "<script>
                alert('Registration Successful');
                window.location='login.html';
              </script>";
        exit();
    }
}
?>