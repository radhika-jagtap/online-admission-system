<?php
session_start();
include 'db.php';

if(!isset($_SESSION['student_id'])){
    header("Location: login.html");
    exit();
}

$student_id = $_SESSION['student_id'];

/* ===============================
   CURRENT DATE ADDED
=================================*/
$current_date = date('d-m-Y');

$student_name = "";
$application_no = $student_id;
$admission_year = "-";
$course_name = "Not Selected";
$course_fees = 0;
$status = "Pending";
$course_id = 0; 

/* ===============================
   STUDENT NAME
=================================*/
$student_query = mysqli_query($conn,"
SELECT first_name,middle_name,last_name 
FROM student 
WHERE student_id='$student_id'
");

if(mysqli_num_rows($student_query) > 0){
    $s = mysqli_fetch_assoc($student_query);
    $student_name = $s['first_name']." ".$s['middle_name']." ".$s['last_name'];
}

/* ===============================
   LATEST ADMISSION
=================================*/
$admission_query = mysqli_query($conn,"
SELECT admission.*, course.course_name, course.course_fees
FROM admission
LEFT JOIN course ON admission.course_id = course.course_id
WHERE admission.student_id='$student_id'
ORDER BY admission.admission_id DESC
LIMIT 1
");

if(mysqli_num_rows($admission_query) > 0){
    $admission = mysqli_fetch_assoc($admission_query);

    // ======= FIX: Normalize status =======
    $status = isset($admission['status']) ? ucfirst(strtolower($admission['status'])) : 'Pending';

    $course_name = $admission['course_name'] ?? 'Not Selected';
    $course_fees = (int)($admission['course_fees'] ?? 0);
    $course_id = (int)($admission['course_id'] ?? 0);

    if(!empty($admission['admission_date'])){
        $start_year = date('Y', strtotime($admission['admission_date']));
        $end_year = $start_year + 1;
        $admission_year = $start_year . "-" . $end_year;
    }
}

/* ===============================
   FEES DATA
=================================*/
$total_paid = 0;
$installments = 0;
$payment_method = "-";

$fees_query = mysqli_query($conn,"
SELECT 
SUM(paid_fees) as paid, 
COUNT(*) as total_installment, 
MAX(payment_method) as method
FROM fees
WHERE student_id='$student_id'" . ($course_id ? " AND course_id='$course_id'" : "")
);

if($fees_query){
    $f = mysqli_fetch_assoc($fees_query);
    $total_paid = $f['paid'] ?? 0;
    $installments = $f['total_installment'] ?? 0;
    $payment_method = $f['method'] ?? "-";
}

$remaining_fees = $course_fees - $total_paid;
if($remaining_fees < 0) $remaining_fees = 0;

$payment_done = $remaining_fees == 0;

/* ===============================
   PAYMENT LOGIC
=================================*/
if(isset($_POST['pay'])){

    $payment_method = $_POST['payment_method'];
    $paid_fees = (int)$_POST['paid_fees'];

    if($paid_fees <= 0){
        echo "<script>alert('Enter valid amount');</script>";
    }
    elseif($paid_fees > $remaining_fees){
        echo "<script>alert('Amount exceeds remaining fees');</script>";
    }
    else {

        $installment_no = $installments + 1;

        // TOTAL CALCULATION
        $new_total_paid = $total_paid + $paid_fees;

        // REMAINING FEES
        $new_remaining = $course_fees - $new_total_paid;

        if($new_remaining < 0){
            $new_remaining = 0;
        }

        /* ===============================
           FIXED INSERT QUERY
           SAVE ONLY CURRENT INSTALLMENT
        =================================*/

        mysqli_query($conn,"
        INSERT INTO fees
        (student_id, course_id, total_fees, paid_fees, remaining_fees, installment_no, payment_date, payment_method)
        VALUES
        ('$student_id',
         '$course_id',
         '$course_fees',
         '$paid_fees',
         '$new_remaining',
         '$installment_no',
         NOW(),
         '$payment_method')
        ");

        echo "<script>
        alert('Installment Paid Successfully');
        window.location='student_dashboard.php';
        </script>";

        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

<style>
body{margin:0;font-family:Arial;background:#eef2f3;}
.navbar{background:#1e3c72;padding:18px 30px;display:flex;justify-content:space-between;color:white;font-size:24px;}
.logout-btn{background:red;padding:8px 18px;color:white;text-decoration:none;border-radius:6px;}
.box{background:white;width:900px;margin:40px auto;padding:30px;border-radius:15px;box-shadow:0 10px 30px rgba(0,0,0,0.2);} 
.status{padding:12px;border-radius:6px;margin-bottom:15px;text-align:center;font-weight:bold;}
.approved{background:#d4edda;color:#155724;}
.rejected{background:#f8d7da;color:#721c24;}
.pending{background:#fff3cd;color:#856404;}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:15px;margin-top:20px;}
.card{background:#f9f9f9;padding:15px;border-radius:8px;}
.btn{display:block;margin-top:10px;text-align:center;background:#2a5298;padding:10px;color:white;text-decoration:none;border-radius:6px;}
.green{background:#28a745;}
</style>

</head>
<body>

<div class="navbar">
<div>Student Dashboard</div>
<a href="student_logout.php" class="logout-btn">Logout</a>
</div>

<div class="box">

<!-- ✅ CURRENT DATE & STUDENT NAME ADDED -->
<h2>Welcome <?php echo $student_name; ?> | Date: <?php echo $current_date; ?></h2>

<?php if($status=='Approved'){ ?>
<div class="status approved">Admission Approved</div>
<div style="padding:12px; background:#cce5ff; color:#004085; border-radius:6px; text-align:center; margin-bottom:15px; font-weight:bold;">
🎉 Congratulations! Your admission is successfully done. 🎉
</div>
<?php } elseif($status=='Rejected'){ ?>
<div class="status rejected">Admission Rejected</div>
<?php } else { ?>
<div class="status pending">Admission Pending</div>
<?php } ?>

<div class="grid">
<div class="card"><b>Application No:</b><br><?php echo $application_no; ?></div>
<div class="card"><b>Admission Year:</b><br><?php echo $admission_year; ?></div>
<div class="card"><b>Course:</b><br><?php echo $course_name; ?></div>
<div class="card"><b>Total Fees:</b><br>₹<?php echo $course_fees; ?></div>
<div class="card"><b>Paid Fees:</b><br>₹<?php echo $total_paid; ?></div>
<div class="card"><b>Remaining Fees:</b><br>₹<?php echo $remaining_fees; ?></div>
<div class="card"><b>Installments:</b><br><?php echo $installments; ?></div>
<div class="card"><b>Payment Method:</b><br><?php echo $payment_method; ?></div>
</div>

<p><strong>Payment Status:</strong> <?php echo $payment_done ? "Paid ✅" : "Not Paid ❌"; ?></p>

<!-- ✅ PAYMENT FORM -->
<?php if($status=='Approved' && $remaining_fees > 0){ ?>
<form method="POST">

<label>Enter Installment Amount</label>
<input 
    type="number" 
    name="paid_fees"
    min="1"
    max="<?php echo $remaining_fees; ?>"
    placeholder="Max ₹<?php echo $remaining_fees; ?>"
    required
>

<label>Select Payment Method</label>
<select name="payment_method" required>
<option value="">-- Select --</option>
<option>UPI</option>
<option>Credit Card</option>
<option>Debit Card</option>
<option>Net Banking</option>
<option>Cash</option>
</select>

<button type="submit" name="pay" class="btn">Pay Now</button>

</form>
<?php } ?>

<!-- RECEIPT -->
<?php if($total_paid > 0){ ?>
<a href="receipt.php?id=<?php echo $student_id; ?>" class="btn green">Download Fees Receipt</a>
<?php } ?>

<a href="student_pdf.php?id=<?php echo $student_id; ?>" class="btn green">Download Application Form</a>

</div>

</body>
</html>