<?php

session_start();

$conn = mysqli_connect("localhost","root","","onlineadmission123");

if(!$conn){
    die("Connection Failed");
}

if(isset($_POST['submit']))
{

$course_id = $_POST['course_id'];

$_SESSION['selected_course_id'] = $course_id;

echo "<script>
alert('Course Selected Successfully');
window.location='admission.php';
</script>";

}

?>