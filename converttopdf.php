
<?php

require_once __DIR__ . '/fpdf/fpdf.php';

// PDF document class
class PDF extends FPDF {

    // Document footer
    function Footer() {
        $this->SetY(-20);
        $this->SetFont('Arial', 'I', 10);
        $this->SetTextColor(128);
        $this->Cell(0, 10, $this->PageNo(), 0, 0, 'C');
    }

    // Convert text into PDF content
    function pdfconverter($txt) {
        $this->SetFont('Times', '', 12);
        $this->MultiCell(0, 5, $txt);
        $this->Ln();

        $this->SetFont('Times', 'I', 12);
        $this->Cell(0, 5, '(end of content)');
    }

    // Generate PDF
    function showpdf($txt) {
        $this->AddPage();
        $this->pdfconverter($txt);
    }
}

// Check whether the request is valid
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Please upload a text file first.');
}

// Check whether a file has been uploaded
if (!isset($_FILES['file'])) {
    exit('No file selected.');
}

$file = $_FILES['file'];

// Check for upload errors
if ($file['error'] !== UPLOAD_ERR_OK) {
    exit('File upload failed. Please try again.');
}

// Get uploaded file information
$fileName = $file['name'];
$fileTempName = $file['tmp_name'];
$fileSize = $file['size'];

$fileExt = strtolower(
    pathinfo($fileName, PATHINFO_EXTENSION)
);

// Check file extension
if ($fileExt !== 'txt') {
    exit('Please select a file with extension .txt');
}

// Check file size
if ($fileSize >= 10000000) {
    exit('File size exceeds the allowed limit of 10 MB.');
}

// Verify uploaded file
if (!is_uploaded_file($fileTempName)) {
    exit('Invalid uploaded file.');
}

// Read text directly from temporary file
$txt = file_get_contents($fileTempName);

if ($txt === false) {
    exit('Unable to read the uploaded file.');
}

if (trim($txt) === '') {
    exit('The uploaded text file is empty.');
}

// Create PDF object
$pdf = new PDF();

// Set document properties
$pdf->SetTitle('Converted Text Document');
$pdf->SetAuthor('Roshan Khatiwada');
$pdf->SetAutoPageBreak(true, 25);

// Generate PDF
$pdf->showpdf($txt);

// Display generated PDF
$pdf->Output();
