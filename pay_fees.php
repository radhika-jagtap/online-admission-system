<?php
session_start();
include 'db.php';

if(!isset($_SESSION['student_id'])){
    die("Please login first.");
}

$student_id = $_SESSION['student_id'];

/* ===============================
   GET APPROVED ADMISSION DETAILS
=================================*/

$query = mysqli_query($conn,"
SELECT admission.course_id, course.course_name, course.course_fees
FROM admission
JOIN course ON admission.course_id = course.course_id
WHERE admission.student_id='$student_id'
AND admission.status='Approved'
");

if(mysqli_num_rows($query) == 0){
    die("Your admission is not approved yet.");
}

$data = mysqli_fetch_assoc($query);

$course_id = $data['course_id'];
$course_name = $data['course_name'];
$course_fees = (float)$data['course_fees'];

$payment_date = date("Y-m-d");

/* ===============================
   CHECK PREVIOUS PAYMENTS
=================================*/

$check = mysqli_query($conn,"
SELECT 
SUM(amount_paid) as total_paid,
MAX(installment_no) as last_installment
FROM fees
WHERE student_id='$student_id'
AND course_id='$course_id'
");

$payment_data = mysqli_fetch_assoc($check);

$total_paid = (float)($payment_data['total_paid'] ?? 0);
$last_installment = (int)($payment_data['last_installment'] ?? 0);

/* remaining fees */
$remaining_amount = $course_fees - $total_paid;

/* ===============================
   INSERT PAYMENT
=================================*/

if(isset($_POST['pay'])){

    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $amount_paid = (float)$_POST['amount_paid'];   // FIXED NAME

    /* validation */
    if($amount_paid <= 0){
        echo "<script>alert('Enter valid amount');</script>";
    }
    elseif($amount_paid > $remaining_amount){
        echo "<script>alert('Amount exceeds remaining fees');</script>";
    }
    else{

        /* installment number */
        $installment_no = $last_installment + 1;

        /* calculate new remaining */
        $new_remaining = $remaining_amount - $amount_paid;

        if($new_remaining < 0){
            $new_remaining = 0;
        }

        $insert = "INSERT INTO fees
        (student_id, course_id, total_fees, amount_paid, remaining_amount, installment_no, payment_date, payment_method)
        VALUES
        ('$student_id','$course_id','$course_fees','$amount_paid','$new_remaining','$installment_no','$payment_date','$payment_method')";

        if(mysqli_query($conn,$insert)){
            echo "<script>
                    alert('Fees Paid Successfully');
                    window.location.href='student_dashboard.php';
                  </script>";
            exit();
        } 
        else {
            echo "Database Error: ".mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pay Fees</title>

<style>

body{
font-family: Arial;
background:#f4f6f9;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.box{
background:#fff;
padding:30px;
width:400px;
border-radius:10px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

h2{
text-align:center;
margin-bottom:20px;
}

select,button,input{
width:100%;
padding:10px;
margin-bottom:15px;
}

button{
background:#2a5298;
color:white;
border:none;
cursor:pointer;
}

button:hover{
background:#1e3c72;
}

</style>
</head>

<body>

<div class="box">

<h2>Pay Course Fees</h2>

<form method="POST">

<label>Course Name</label>
<input type="text" value="<?php echo $course_name; ?>" readonly>

<label>Total Fees</label>
<input type="text" value="<?php echo $course_fees; ?>" readonly>

<label>Remaining Fees</label>
<input type="text" value="<?php echo $remaining_amount; ?>" readonly>

<label>Installment Amount</label>
<input 
    type="number" 
    name="amount_paid"   <!-- FIXED -->
    min="1"
    max="<?php echo $remaining_amount; ?>"
    placeholder="Enter amount (max ₹<?php echo $remaining_amount; ?>)"
    required
>

<label>Payment Date</label>
<input type="text" value="<?php echo $payment_date; ?>" readonly>

<label>Payment Method</label>

<select name="payment_method" required>

<option value="">Select Method</option>
<option value="UPI">UPI</option>
<option value="Credit Card">Credit Card</option>
<option value="Debit Card">Debit Card</option>
<option value="Net Banking">Net Banking</option>
<option value="Cash">Cash</option>

</select>

<button type="submit" name="pay">Pay Now</button>

</form>

</div>

</body>
</html>