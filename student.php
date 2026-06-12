<?php
session_start();
include 'db.php';

/* =========================
   LOGIN CHECK
========================= */
if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit();
}
$user_id = $_SESSION['user_id'];

/* =========================
   FORM SUBMIT
========================= */
if(isset($_POST['submit'])){

    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $category = $_POST['category'];
    $aadhaar_no = $_POST['aadhaar_no'];
    $blood_group = $_POST['blood_group'];
    $nationality = $_POST['nationality'];

    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $alternate_mobile = $_POST['alternate_mobile'];

    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];

    $tenth_board = $_POST['tenth_board'];
    $tenth_percentage = $_POST['tenth_percentage'];
    $tenth_year = $_POST['tenth_year'];

    $twelfth_board = $_POST['twelfth_board'];
    $twelfth_percentage = $_POST['twelfth_percentage'];
    $twelfth_year = $_POST['twelfth_year'];

    // Upload folder
    if (!file_exists("uploads")) {
        mkdir("uploads", 0777, true);
    }

    function uploadFile($file){
        if(isset($_FILES[$file]) && $_FILES[$file]['error']==0){
            $filename = time()."_".basename($_FILES[$file]['name']);
            move_uploaded_file($_FILES[$file]['tmp_name'], "uploads/".$filename);
            return $filename;
        }
        return NULL;//IMPORTANT for optional files
    }

    $photo = uploadFile('photo');
    $signature = uploadFile('signature');
    $tenth_marksheet = uploadFile('tenth_marksheet');
    $twelfth_marksheet = uploadFile('twelfth_marksheet');
    $id_proof = uploadFile('id_proof');
    $caste_certificate = uploadFile('caste_certificate');
    $income_certificate = uploadFile('income_certificate');

    $father_name = $_POST['father_name'];
    $mother_name = $_POST['mother_name'];
    $guardian_mobile = $_POST['guardian_mobile'];
    $annual_income = $_POST['annual_income'];



    $sql = "INSERT INTO student 
    (user_id,first_name,middle_name,last_name,dob,gender,category,aadhaar_no,blood_group,nationality,
     email,mobile,alternate_mobile,address,city,state,pincode,
     tenth_board,tenth_percentage,tenth_year,
     twelfth_board,twelfth_percentage,twelfth_year,
     photo,signature,tenth_marksheet,twelfth_marksheet,id_proof,caste_certificate,income_certificate,
     father_name,mother_name,guardian_mobile,annual_income)
    
    VALUES
    ('$user_id','$first_name','$middle_name','$last_name','$dob','$gender','$category','$aadhaar_no','$blood_group','$nationality',
     '$email','$mobile','$alternate_mobile','$address','$city','$state','$pincode',
     '$tenth_board','$tenth_percentage','$tenth_year',
     '$twelfth_board','$twelfth_percentage','$twelfth_year',
     '$photo','$signature','$tenth_marksheet','$twelfth_marksheet','$id_proof','$caste_certificate','$income_certificate',
     '$father_name','$mother_name','$guardian_mobile','$annual_income')";


   if(mysqli_query($conn,$sql)){

        $_SESSION['student_id'] = mysqli_insert_id($conn);

        echo "<script>alert('Student Form Submitted Successfully');</script>";
        echo "<script>window.location.href='course.php';</script>";
        exit();

    } else {
        echo "Database Error: ".mysqli_error($conn);
    }
}
?>

