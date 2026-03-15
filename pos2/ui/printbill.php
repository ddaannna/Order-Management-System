<?php

// call the fpdf library
require('fpdf/fpdf.php');

include_once 'connectdb.php';

$id=$_GET["id"];

$select = $pdo ->prepare("SELECT * FROM tbl_invoice WHERE invoice_id=$id");

$select->execute();

$row=$select->fetch(PDO::FETCH_OBJ);

//a4 width :219
// default margin :10mm each side
// writable horizontal :219-(10*2)-199mm


//create pdf object
$pdf =new FPDF('P','mm',array(80,200));


//string orientation (P or L) - portrait or landscape
// sting unit (pt,mm,cm and in)-measure unit
// mixed format(A3,A4,A5,letter and legal)-format pages


// add new page
$pdf->AddPage();

$pdf->setFont('Arial','B',8);
$pdf -> Cell(60,8,'RECIEPT' ,1,1,'C');

$pdf->setFont('Arial','B',8);
$pdf -> Cell(60,5,'Company Number: 09914505128' ,0,1,'C');

$pdf->setFont('Arial','B',8);
$pdf -> Cell(60,5,'Company Name: Wa pako Kabalo' ,0,1,'C');

//line(x1,y1,x2,y2)
$pdf -> Line(7,28,72,28);
$pdf->Ln(1);






$pdf->SetFont('Arial','BI',8);
$pdf->Cell(20,4,'Bill No:',0,0,'');

$pdf->SetFont('Courier','BI',8);
$pdf->Cell(20,4,$row->invoice_id,0,1,'');

$pdf->SetFont('Arial','BI',8);
$pdf->Cell(20,4,'Date:',0,0,'');

$pdf->SetFont('Courier','BI',8);
$pdf->Cell(20,4,$row->order_date,0,1,'');



$pdf->SetX(7);
$pdf->SetFont('Courier','B',8);
$pdf->Cell(34,5,'PRODUCT',1,0,'C');
$pdf->Cell(7,5,'QTY',1,0,'C');
$pdf->Cell(12,5,'PRC',1,0,'C');
$pdf->Cell(12,5,'TOTAL',1,1,'C');

$select = $pdo ->prepare("SELECT * FROM tbl_invoice_details WHERE invoice_id=$id");

$select->execute();


while($product=$select->fetch(PDO::FETCH_OBJ)){

    $pdf->SetX(7);
    $pdf->SetFont('Helvetica','B',8);
    $pdf->Cell(34,5,$product->product_name ,1,0,'L');
    $pdf->Cell(7,5,$product->qty ,1,0,'C');
    $pdf->Cell(12,5,$product->rate ,1,0,'C');
    $pdf->Cell(12,5,$product->rate*$product->qty ,1,1,'C');
    

}

$pdf->SetX(7);
$pdf->SetFont('Courier','B',8);
$pdf->Cell(20,5,'',1,0,'L'); //190
$pdf->Cell(25,5,'SUBTOTAL',1,0,'C');
$pdf->Cell(20,5,$row->subtotal,1,1,'C');


$pdf->SetX(7);
$pdf->SetFont('Courier','B',8);
$pdf->Cell(20,5,'',1,0,'L'); //190
$pdf->Cell(25,5,'DISCOUNT %',1,0,'C');
$pdf->Cell(20,5,$row->discount,1,1,'C');

$pdf->SetX(7);
$pdf->SetFont('Courier','B',8);
$pdf->Cell(20,5,'',1,0,'L'); //190
$pdf->Cell(25,5,'SALES TAX %',1,0,'C');
$pdf->Cell(20,5,$row->sgst,1,1,'C');


$pdf->SetX(7);
$pdf->SetFont('Courier','B',8);
$pdf->Cell(20,5,'',1,0,'L'); //190
$pdf->Cell(25,5,'GST %',1,0,'C');
$pdf->Cell(20,5,$row->cgst,1,1,'C');



$pdf->SetX(7);
$pdf->SetFont('Courier','B',8);
$pdf->Cell(20,5,'',1,0,'L'); //190
$pdf->Cell(25,5,'Total:',1,0,'C');
$pdf->Cell(20,5,$row->total,1,1,'C');




$pdf->SetX(7);
$pdf->SetFont('Courier','B',8);
$pdf->Cell(20,5,'',1,0,'L'); //190
$pdf->Cell(25,5,'Balance:',1,0,'C');
$pdf->Cell(20,5,$row->due,1,1,'C');



$pdf->SetX(7);
$pdf->SetFont('Courier','B',8);
$pdf->Cell(20,5,'',1,0,'L'); //190
$pdf->Cell(25,5,'PAID',1,0,'C');
$pdf->Cell(20,5,$row->paid,1,1,'C');


$pdf -> CELL(20,5,'',0,1, '');

$pdf->SetX(7);
$pdf->SetFont('Courier','B',8);
$pdf->Cell(25,5,'IMPORTANT NOTICE',0,1,''); 


$pdf->SetX(7);
$pdf->SetFont('Arial','B',5);
$pdf->Cell(75,5,'No product will be refunded or replaced if no Bill',0,2,'');


$pdf->SetX(7);
$pdf->SetFont('Arial','B',5);
$pdf->Cell(75,5,'You can Refund within 2 days',0,2,'');






$pdf->Output();




$pdf->Output();


?>