<?php
session_start();

$conn = mysqli_connect("localhost","root","","onlineadmission123");

if(!$conn){
    die("Connection Failed");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Select Course</title>
<link rel="stylesheet" href="course.css">
</head>

<body>

<div class="container">
<div class="card">

<h2>Select Course</h2>

<form action="save_course.php" method="POST">

<label>Select Course</label>

<select name="course_id" id="courseSelect" onchange="showDetails()" required>

<option value="">-- Select Course --</option>

<?php

$query = "SELECT * FROM course";
$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result))
{

?>

<option 
value="<?php echo $row['course_id']; ?>"
data-code="<?php echo $row['course_code']; ?>"
data-duration="<?php echo $row['duration']; ?>"
data-fees="<?php echo $row['course_fees']; ?>"
>

<?php echo $row['course_name']; ?>

</option>

<?php
}
?>

</select>

<br><br>

<label>Course Code</label>
<input type="text" id="courseCode" readonly>

<br><br>

<label>Duration</label>
<input type="text" id="courseDuration" readonly>

<br><br>

<label>Course Fees</label>
<input type="text" id="courseFees" readonly>

<br><br>

<button type="submit" name="submit">Next</button>

</form>

</div>
</div>

<script>

function showDetails(){

var select = document.getElementById("courseSelect");
var option = select.options[select.selectedIndex];

document.getElementById("courseCode").value = option.getAttribute("data-code");
document.getElementById("courseDuration").value = option.getAttribute("data-duration");
document.getElementById("courseFees").value = option.getAttribute("data-fees");

}

</script>

</body>
</html>