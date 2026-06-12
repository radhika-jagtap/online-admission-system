<?php
session_start();
include 'db.php';

// ✅ If already logged in → decide based on admission
if(isset($_SESSION['student_id'])){

    $student_id = $_SESSION['student_id'];

    $check = mysqli_query($conn, "SELECT status FROM admission WHERE student_id='$student_id' LIMIT 1");

    if(mysqli_num_rows($check) > 0){
        // ✅ Admission exists → dashboard
        header("Location: student_dashboard.php");
        exit();
    } else {
        // ❗ No admission → student form
        header("Location: student.html");
        exit();
    }
}


// ================= LOGIN PROCESS =================
if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // 🔐 Password Regex
    $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/";

    if(!preg_match($pattern, $password)){
        header("Location: login.html?error=invalid_password_format");
        exit();
    }

    // 🔍 Check user
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($result) > 0){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['user_id'];
            $user_id = $user['user_id'];

            // 🔍 Get student_id
            $student_query = mysqli_query($conn, "SELECT student_id FROM student WHERE user_id='$user_id'");

            if(mysqli_num_rows($student_query) > 0){

                $student_data = mysqli_fetch_assoc($student_query);
                $_SESSION['student_id'] = $student_data['student_id'];
                $student_id = $student_data['student_id'];

                // 🔍 Check admission
                $admission_check = mysqli_query($conn, "SELECT status FROM admission WHERE student_id='$student_id' LIMIT 1");

                if(mysqli_num_rows($admission_check) > 0){

                    // ✅ Admission exists → dashboard
                    header("Location: student_dashboard.php");
                    exit();

                } else {
                    // ❗ First time → fill form
                    header("Location: student.html");
                    exit();
                }

            } else {
                header("Location: login.html?error=no_student_profile");
                exit();
            }

        } else {
            header("Location: login.html?error=wrong_password");
            exit();
        }

    } else {
        header("Location: login.html?error=user_not_found");
        exit();
    }
}
?>