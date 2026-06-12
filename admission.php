<?php
session_start();
include 'db.php';

// Student login check
if(!isset($_SESSION['student_id'])){
    die("Please complete student registration first.");
}

$student_id = intval($_SESSION['student_id']);
$admission_date_db = date('Y-m-d');
$default_status = "Pending";

// ✅ Get selected course from session
if(!isset($_SESSION['selected_course_id'])){
    die("Please select course first.");
}

$selected_course_id = intval($_SESSION['selected_course_id']);

// ✅ Fetch Course Name
$course_query = mysqli_query($conn, 
    "SELECT course_name FROM course WHERE course_id='$selected_course_id'"
);

if(mysqli_num_rows($course_query) == 0){
    die("Invalid Course Selected.");
}

$course = mysqli_fetch_assoc($course_query);


// ✅ When form submitted
if(isset($_POST['submit'])){

    $course_id = intval($_POST['course_id']);

    $sql = "INSERT INTO admission 
            (student_id, course_id, admission_date, status)
            VALUES 
            ('$student_id', '$course_id', '$admission_date_db', '$default_status')";

    if(mysqli_query($conn, $sql)){

        // clear course session after use
        unset($_SESSION['selected_course_id']);

        echo "<script>
                alert('Admission submitted successfully');
                window.location.href='student_dashboard.php';
              </script>";
        exit();

    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admission Form</title>
    <link rel="stylesheet" href="admission.css">
</head>
<body>

<div class="form-container">
    <h2>Admission Form</h2>

    <form method="POST">

        <!-- ✅ Selected Course (Auto-filled) -->
        <div class="form-group">
            <label>Selected Course</label>

            <!-- Course Name Display -->
            <input type="text" 
                   value="<?php echo $course['course_name']; ?>" 
                   class="form-control" 
                   readonly>

            <!-- Hidden field for course_id -->
            <input type="hidden" 
                   name="course_id" 
                   value="<?php echo $selected_course_id; ?>">
        </div>

        <!-- Admission Date -->
        <div class="form-group">
            <label>Admission Date</label>
            <input type="text" 
                   value="<?php echo date('d-m-Y'); ?>" 
                   readonly>
        </div>

        <!-- Status -->
        <div class="form-group">
            <label>Status</label>
            <input type="text" 
                   value="<?php echo $default_status; ?>" 
                   readonly>
        </div>

        <input type="submit" 
               name="submit" 
               value="Submit Admission" 
               class="btn">

    </form>
</div>

</body>
</html>