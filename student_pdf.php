<?php

require('fpdf.php');
include 'db.php';

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT 
student.*,
course.course_name,
admission.status
FROM student
LEFT JOIN admission ON student.student_id = admission.student_id
LEFT JOIN course ON admission.course_id = course.course_id
WHERE student.student_id='$id'
");

$data = mysqli_fetch_assoc($query);

$pdf = new FPDF();
$pdf->AddPage();

/* =========================
COLLEGE HEADER
========================= */

$pdf->Image('images/logo.jpeg',10,10,25);

$pdf->SetFont('Arial','B',18);
$pdf->Cell(190,10,'Waghire College, Saswad',0,1,'C');

$pdf->SetFont('Arial','',11);
$pdf->Cell(190,6,'Saswad, Pune - 412301, Maharashtra',0,1,'C');
$pdf->Cell(190,6,'Phone: +91 9876543210 | Email: info@waghirecollege.edu',0,1,'C');

$pdf->Ln(8);

$pdf->SetFont('Arial','B',14);
$pdf->Cell(190,10,'STUDENT APPLICATION FORM',1,1,'C');

$pdf->Ln(5);

/* =========================
STUDENT PHOTO
========================= */

if(!empty($data['photo'])){
$pdf->Image('uploads/'.$data['photo'],160,55,30,35);
}

/* =========================
PERSONAL DETAILS
========================= */

$pdf->SetFont('Arial','B',13);
$pdf->Cell(190,10,'Personal Details',0,1);

$pdf->SetFont('Arial','',12);

$pdf->Cell(50,8,'Student ID',1);
$pdf->Cell(90,8,$data['student_id'],1);
$pdf->Ln();

$pdf->Cell(50,8,'Full Name',1);
$pdf->Cell(90,8,$data['first_name'].' '.$data['last_name'],1);
$pdf->Ln();

$pdf->Cell(50,8,'Email',1);
$pdf->Cell(90,8,$data['email'],1);
$pdf->Ln();

$pdf->Cell(50,8,'Mobile',1);
$pdf->Cell(90,8,$data['mobile'],1);
$pdf->Ln();

$pdf->Cell(50,8,'Gender',1);
$pdf->Cell(90,8,$data['gender'],1);
$pdf->Ln();

$pdf->Cell(50,8,'Category',1);
$pdf->Cell(90,8,$data['category'],1);
$pdf->Ln();

$pdf->Ln(5);

/* =========================
COURSE DETAILS
========================= */

$pdf->SetFont('Arial','B',13);
$pdf->Cell(190,10,'Course Details',0,1);

$pdf->SetFont('Arial','',12);

$pdf->Cell(50,8,'Course Name',1);
$pdf->Cell(140,8,$data['course_name'],1);
$pdf->Ln();

$pdf->Cell(50,8,'Admission Status',1);
$pdf->Cell(140,8,$data['status'],1);
$pdf->Ln();

$pdf->Ln(5);

/* =========================
ADDRESS
========================= */

$pdf->SetFont('Arial','B',13);
$pdf->Cell(190,10,'Address',0,1);

$pdf->SetFont('Arial','',12);
$pdf->MultiCell(190,8,$data['address'],1);

$pdf->Ln(5);

/* =========================
DOCUMENTS TABLE
========================= */

$pdf->SetFont('Arial','B',13);
$pdf->Cell(190,10,'Documents Submitted',0,1);

$pdf->SetFont('Arial','B',12);

$pdf->Cell(120,10,'Document Name',1);
$pdf->Cell(70,10,'Status',1);
$pdf->Ln();

$pdf->SetFont('Arial','',12);

/* 10th Marksheet */
$pdf->Cell(120,8,'10th Marksheet',1);
$pdf->Cell(70,8,$data['tenth_marksheet'] ? 'Submitted' : 'Not Submitted',1);
$pdf->Ln();

/* 12th Marksheet */
$pdf->Cell(120,8,'12th Marksheet',1);
$pdf->Cell(70,8,$data['twelfth_marksheet'] ? 'Submitted' : 'Not Submitted',1);
$pdf->Ln();

/* ID Proof */
$pdf->Cell(120,8,'ID Proof',1);
$pdf->Cell(70,8,$data['id_proof'] ? 'Submitted' : 'Not Submitted',1);
$pdf->Ln();

/* Income Certificate */
$pdf->Cell(120,8,'Income Certificate',1);
$pdf->Cell(70,8,$data['income_certificate'] ? 'Submitted' : 'Not Submitted',1);
$pdf->Ln();

/* Caste Certificate */
$pdf->Cell(120,8,'Caste Certificate',1);
$pdf->Cell(70,8,$data['caste_certificate'] ? 'Submitted' : 'Not Submitted',1);
$pdf->Ln();

$pdf->Ln(15);

/* =========================
SIGNATURE
========================= */

if(!empty($data['signature'])){
$pdf->Image('uploads/'.$data['signature'],140,$pdf->GetY(),40);
}

$pdf->Ln(20);

$pdf->Cell(140);
$pdf->Cell(50,8,'Applicant Signature',0,1,'C');

$pdf->Ln(10);

/* =========================
FOOTER
========================= */

$pdf->SetFont('Arial','I',10);
$pdf->Cell(190,8,'This is a system generated application form.',0,1,'C');

$pdf->Output();

?>