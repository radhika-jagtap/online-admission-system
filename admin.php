<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
header("Location: admin_login.php");
exit();
}

/* ===============================
SEARCH + FILTER
=================================*/

$search = $_GET['search'] ?? '';
$course_filter = $_GET['course'] ?? '';
$status_filter = $_GET['status'] ?? '';

$where = "WHERE 1";

if($search!=''){
$where .= " AND (student.first_name LIKE '%$search%' 
OR student.last_name LIKE '%$search%' 
OR student.email LIKE '%$search%')";
}

if($course_filter!=''){
$where .= " AND course.course_id='$course_filter'";
}

if($status_filter!=''){
$where .= " AND admission.status='$status_filter'";
}

/* ===============================
TOTAL CARDS
=================================*/

$total_students = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM student"));

$total_admissions = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM admission"));

$total_paid = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(DISTINCT student_id) as total FROM fees"));

$total_courses = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM course"));

/* ✅ FIXED (SAFE SUM QUERY) */
$total_fees_query = mysqli_query($conn,"SELECT SUM(paid_fees) as total FROM fees");
$total_fees = ['total' => 0];
if($total_fees_query){
    $total_fees = mysqli_fetch_assoc($total_fees_query);
}

/* ===============================
COURSE STATS
=================================*/

$course_stats = mysqli_query($conn,"
SELECT 
course.course_name,
COUNT(DISTINCT admission.student_id) as total
FROM admission
LEFT JOIN course ON admission.course_id = course.course_id
GROUP BY course.course_name
ORDER BY total DESC
");

$course_list = mysqli_query($conn,"SELECT * FROM course");

/* ===============================
STUDENT LIST (FIXED)
=================================*/

$query = mysqli_query($conn,"
SELECT 
student.student_id,
student.first_name,
student.middle_name,
student.last_name,
student.email,
student.category,
student.photo,
student.signature,
student.tenth_marksheet,
student.twelfth_marksheet,
student.id_proof,
student.income_certificate,
student.caste_certificate,

admission.admission_id,
admission.course_id,
admission.status,

course.course_name

FROM student
INNER JOIN admission ON student.student_id = admission.student_id
LEFT JOIN course ON admission.course_id = course.course_id
$where
GROUP BY student.student_id
ORDER BY student.student_id DESC
LIMIT 50
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
font-family:Arial;
background:#f4f6f9;
padding:20px;
}

.header{
background:#1e3c72;
color:white;
padding:15px;
border-radius:8px;
margin-bottom:20px;
}

.logout{
float:right;
color:white;
text-decoration:none;
background:red;
padding:6px 12px;
border-radius:5px;
}

.cards{
display:flex;
gap:20px;
flex-wrap:wrap;
margin-bottom:25px;
}

.card{
flex:1;
min-width:200px;
background:white;
padding:20px;
border-radius:8px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
text-align:center;
}

.filter{
background:white;
padding:15px;
margin-bottom:20px;
border-radius:8px;
}

.filter input,select{
padding:6px;
margin-right:10px;
}

table{
width:100%;
border-collapse:collapse;
background:white;
}

th,td{
padding:10px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#2a5298;
color:white;
}

img{
border-radius:5px;
}

button{
padding:5px 10px;
background:#28a745;
color:white;
border:none;
cursor:pointer;
}

.delete{
background:red;
}

.pending{color:orange;font-weight:bold;}
.approved{color:green;font-weight:bold;}
.rejected{color:red;font-weight:bold;}

.paid{color:green;font-weight:bold;}
.notpaid{color:red;font-weight:bold;}

.chart-box{
background:white;
padding:20px;
margin-bottom:20px;
border-radius:8px;
}

</style>

</head>

<body>

<div class="header">
<h2>Admin Dashboard</h2>
<a href="admin_logout.php" class="logout">Logout</a>
</div>

<!-- DASHBOARD CARDS -->

<div class="cards">

<div class="card">
<h4>Total Students</h4>
<h2><?= $total_students['total']; ?></h2>
</div>

<div class="card">
<h4>Total Admissions</h4>
<h2><?= $total_admissions['total']; ?></h2>
</div>

<div class="card">
<h4>Total Paid Students</h4>
<h2><?= $total_paid['total']; ?></h2>
</div>

<div class="card">
<h4>Total Courses</h4>
<h2><?= $total_courses['total']; ?></h2>
</div>

<div class="card">
<h4>Total Fees Collected</h4>
<h2>₹<?= $total_fees['total'] ?? 0; ?></h2>
</div>

</div>

<!-- CHART -->

<div class="chart-box">
<h3>Course Wise Admissions Chart</h3>
<canvas id="courseChart"></canvas>
</div>

<!-- SEARCH FILTER -->

<div class="filter">

<h3>Search & Filter</h3>

<form>

<input type="text" name="search" placeholder="Search Student"
value="<?= $search ?>">

<select name="course">

<option value="">All Courses</option>

<?php while($c=mysqli_fetch_assoc($course_list)){ ?>

<option value="<?= $c['course_id']; ?>">
<?= $c['course_name']; ?>
</option>

<?php } ?>

</select>

<select name="status">

<option value="">All Status</option>
<option value="Pending">Pending</option>
<option value="Approved">Approved</option>
<option value="Rejected">Rejected</option>

</select>

<button type="submit">Filter</button>

</form>

</div>

<!-- COURSE WISE STATS -->

<div class="filter">

<h3>Course Wise Admissions</h3>

<ul>

<?php while($c = mysqli_fetch_assoc($course_stats)){ ?>

<li>
<?= $c['course_name']; ?> :
<b><?= $c['total']; ?> Students</b>
</li>

<?php } ?>

</ul>

</div>

<!-- STUDENT TABLE -->

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Category</th>
<th>Course</th>
<th>Photo</th>
<th>Signature</th>
<th>10th Marksheet</th>
<th>12th Marksheet</th>
<th>ID Proof</th>
<th>Income Certificate</th>
<th>Caste Certificate</th>
<th>Status</th>
<th>Payment</th>
<th>PDF</th>
<th>Receipt</th>
<th>Delete</th>
<th>Change Status</th>
<th>Total Fees</th>
<th>Paid Fees</th>
<th>Remaining Fees</th>
<th>Installment No</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($query)) {

$payment_done=false;

if(!empty($row['course_id'])){

$p=mysqli_query($conn,"
SELECT * FROM fees 
WHERE student_id='{$row['student_id']}'
AND course_id='{$row['course_id']}'
");

$payment_done=mysqli_num_rows($p)>0;

}

$status=$row['status'] ?? 'Pending';

/* ===== FEES CALCULATION ===== */
$total_fees_course = 0;
$total_paid_amount = 0;
$installment_no = 0;

if(!empty($row['course_id'])){

$cf = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT course_fees FROM course WHERE course_id='{$row['course_id']}'"
));
$total_fees_course = $cf['course_fees'] ?? 0;

$fp = mysqli_query($conn,
"SELECT SUM(paid_fees) as paid, COUNT(*) as installments 
FROM fees 
WHERE student_id='{$row['student_id']}' 
AND course_id='{$row['course_id']}'"
);

$fdata = mysqli_fetch_assoc($fp);
$total_paid_amount = $fdata['paid'] ?? 0;
$installment_no = $fdata['installments'] ?? 0;
}

$remaining_fees = $total_fees_course - $total_paid_amount;

?>

<tr>

<td><?= $row['student_id']; ?></td>

<td><?= $row['first_name']." ".$row['middle_name']." ".$row['last_name']; ?></td>

<td><?= $row['email']; ?></td>

<td><?= $row['category']; ?></td>

<td><?= $row['course_name'] ?? 'Not Applied'; ?></td>

<td>
<?php if(!empty($row['photo'])){ ?>
<img src="uploads/<?= $row['photo']; ?>" width="50">
<?php } ?>
</td>

<td>
<?php if(!empty($row['signature'])){ ?>
<img src="uploads/<?= $row['signature']; ?>" width="50">
<?php } ?>
</td>

<td>
<?php if(!empty($row['tenth_marksheet'])){ ?>
<a href="uploads/<?= $row['tenth_marksheet']; ?>" target="_blank">View</a>
<?php } ?>
</td>

<td>
<?php if(!empty($row['twelfth_marksheet'])){ ?>
<a href="uploads/<?= $row['twelfth_marksheet']; ?>" target="_blank">View</a>
<?php } ?>
</td>

<td>
<?php if(!empty($row['id_proof'])){ ?>
<a href="uploads/<?= $row['id_proof']; ?>" target="_blank">View</a>
<?php } ?>
</td>

<td>
<?php if(!empty($row['income_certificate'])){ ?>
<a href="uploads/<?= $row['income_certificate']; ?>" target="_blank">View</a>
<?php } ?>
</td>

<td>
<?php if(!empty($row['caste_certificate'])){ ?>
<a href="uploads/<?= $row['caste_certificate']; ?>" target="_blank">View</a>
<?php } ?>
</td>

<td>

<?php
if($status=="Approved") echo "<span class='approved'>Approved</span>";
elseif($status=="Rejected") echo "<span class='rejected'>Rejected</span>";
else echo "<span class='pending'>Pending</span>";
?>

</td>

<td>

<?php
if($payment_done)
echo "<span class='paid'>Paid</span>";
else
echo "<span class='notpaid'>Not Paid</span>";
?>

</td>

<td>
<a href="student_pdf.php?id=<?= $row['student_id']; ?>">
<button>PDF</button>
</a>
</td>

<td>
<a href="receipt.php?id=<?= $row['student_id']; ?>">
<button>Receipt</button>
</a>
</td>

<td>
<a href="delete_student.php?id=<?= $row['student_id']; ?>">
<button class="delete">Delete</button>
</a>
</td>

<td>

<?php if(!empty($row['admission_id'])){ ?>

<form method="post" action="update_status.php">

<input type="hidden" name="admission_id"
value="<?= $row['admission_id']; ?>">

<select name="status">
<option value="Pending" <?= ($status=='Pending')?'selected':'' ?>>Pending</option>
<option value="Approved" <?= ($status=='Approved')?'selected':'' ?>>Approved</option>
<option value="Rejected" <?= ($status=='Rejected')?'selected':'' ?>>Rejected</option>
</select>

<button type="submit">Update</button>

</form>

<?php } ?>

</td>

<td>₹<?= $total_fees_course ?></td>
<td>₹<?= $total_paid_amount ?></td>
<td>₹<?= $remaining_fees ?></td>
<td><?= $installment_no ?></td>

</tr>

<?php } ?>

</table>

<script>

const labels = [
<?php
mysqli_data_seek($course_stats,0);
while($c=mysqli_fetch_assoc($course_stats)){
echo "'".$c['course_name']."',";
}
?>
];

const data = [
<?php
mysqli_data_seek($course_stats,0);
while($c=mysqli_fetch_assoc($course_stats)){
echo $c['total'].",";
}
?>
];

new Chart(document.getElementById('courseChart'),{
type:'bar',
data:{
labels:labels,
datasets:[{
label:'Students',
data:data
}]
}
});

</script>

</body>
</html>
