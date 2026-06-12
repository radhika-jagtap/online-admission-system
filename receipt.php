<?php

require('fpdf.php');
include 'db.php';

$id = $_GET['id'];

/* Fetch fees data (ALL INSTALLMENTS) */
$query = mysqli_query($conn,"
SELECT 
student.first_name,
student.last_name,
course.course_name,
fees.paid_fees,
fees.remaining_fees,
fees.total_fees,
fees.installment_no,
fees.payment_date,
fees.payment_method
FROM fees
JOIN student ON fees.student_id = student.student_id
JOIN course ON fees.course_id = course.course_id
WHERE student.student_id='$id'
ORDER BY fees.installment_no ASC
");

if(mysqli_num_rows($query) == 0){
    die("No fees record found for this student.");
}

/* Receipt Number */
$receipt_no = "WC".date("Y").rand(1000,9999);

/* Date */
$date = date("d-m-Y");

/* PDF */
$pdf = new FPDF();
$pdf->AddPage();

/* College Logo */
$pdf->Image('images/logo.jpeg',10,10,30);

/* College Name */
$pdf->SetFont('Arial','B',18);
$pdf->Cell(190,10,'Waghire College,Saswad',0,1,'C');

/* Address */
$pdf->SetFont('Arial','',11);
$pdf->Cell(190,6,'Saswad, Pune - 411017, Maharashtra',0,1,'C');

/* Contact */
$pdf->Cell(190,6,'Phone: +91 9876543210 | Email: info@waghirecollege.edu',0,1,'C');

$pdf->Ln(5);

/* Receipt Title */
$pdf->SetFont('Arial','B',14);
$pdf->Cell(190,10,'FEES PAYMENT RECEIPT',1,1,'C');

$pdf->Ln(5);

/* Receipt Info */
$pdf->SetFont('Arial','',11);
$pdf->Cell(95,8,'Receipt No: '.$receipt_no,0,0);
$pdf->Cell(95,8,'Date: '.$date,0,1);

$pdf->Ln(5);

/* Table Header */
$pdf->SetFont('Arial','B',12);
$pdf->Cell(30,10,'Inst No',1);
$pdf->Cell(40,10,'Student Name',1);
$pdf->Cell(40,10,'Course',1);
$pdf->Cell(30,10,'Method',1);
$pdf->Cell(50,10,'Amount Paid',1);
$pdf->Ln();

/* Table Data */
$pdf->SetFont('Arial','',12);

$total_paid = 0;
$total_fees = 0;
$remaining_fees = 0;
$last_payment_date = ''; // store last payment date

while($data = mysqli_fetch_assoc($query)){

    $pdf->Cell(30,10,$data['installment_no'],1);
    $pdf->Cell(40,10,$data['first_name'].' '.$data['last_name'],1);
    $pdf->Cell(40,10,$data['course_name'],1);
    $pdf->Cell(30,10,$data['payment_method'],1);
    $pdf->Cell(50,10,'Rs '.$data['paid_fees'],1);

    $pdf->Ln();

    $total_paid += $data['paid_fees'];
    $total_fees = $data['total_fees'];
    $remaining_fees = $data['remaining_fees'];
    $last_payment_date = $data['payment_date']; // update last payment date
}

$pdf->Ln(10);

/* Payment Date (last) */
$pdf->Cell(100,8,'Last Payment Date: '.$last_payment_date,0,1);

$pdf->Ln(5);

/* ===== NEW SUMMARY (ADDED) ===== */
$pdf->SetFont('Arial','B',12);

$pdf->Cell(95,10,'Total Fees',1);
$pdf->Cell(95,10,'Rs '.$total_fees,1);
$pdf->Ln();

$pdf->Cell(95,10,'Total Paid',1);
$pdf->Cell(95,10,'Rs '.$total_paid,1);
$pdf->Ln();

$pdf->Cell(95,10,'Remaining Fees',1);
$pdf->Cell(95,10,'Rs '.$remaining_fees,1);

$pdf->Ln(15);

/* Signature */
$pdf->Cell(130);
$pdf->Image('images/ssign.jpeg',150,$pdf->GetY(),40);

$pdf->Ln(20);
$pdf->Cell(130);
$pdf->Cell(60,8,'Authorized Signature',0,1,'C');

$pdf->Ln(10);

/* Footer */
$pdf->SetFont('Arial','I',10);
$pdf->Cell(190,8,'This is a computer generated receipt. No stamp required.',0,1,'C');

$pdf->Ln(5);
$pdf->Cell(190,8,'Thank you for your payment.',0,1,'C');

$pdf->Output();

?>