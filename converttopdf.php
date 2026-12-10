<?php
// Keep this file free of whitespace before the opening PHP tag.
function fail_conversion($message, $code = 400)
{
    http_response_code($code);
    header('Content-Type: text/plain; charset=UTF-8');
    header('Cache-Control: no-store');
    exit($message);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    fail_conversion('Please upload a text file first.', 405);
}
$file = $_FILES['file'] ?? null;
if (!is_array($file) || !isset($file['error']) || is_array($file['error'])) {
    fail_conversion('No file received. Check the server upload limit and select a text file.');
}
if ($file['error'] !== UPLOAD_ERR_OK) {
    if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        fail_conversion('The file exceeds the server upload limit.', 413);
    }
    fail_conversion($file['error'] === UPLOAD_ERR_NO_FILE ? 'Please select a text file.' : 'File upload failed. Please try again.');
}
if (!isset($file['name'], $file['tmp_name'], $file['size']) || !is_string($file['name']) || !is_string($file['tmp_name'])) {
    fail_conversion('Invalid file upload.');
}
if (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'txt') {
    fail_conversion('Please select a .txt file.');
}
if ($file['size'] >= 10000000) fail_conversion('File must be smaller than 10 MB.', 413);
if (!is_uploaded_file($file['tmp_name'])) fail_conversion('Invalid uploaded file.');
$txt = file_get_contents($file['tmp_name']);
if ($txt === false) fail_conversion('Unable to read the uploaded file.', 500);
$txt = preg_replace('/^\xEF\xBB\xBF/', '', $txt);
if (trim($txt) === '') fail_conversion('The uploaded text file is empty.');
if (!preg_match('//u', $txt) || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', $txt)) {
    fail_conversion('Use a plain UTF-8 text file without binary data.');
}
// FPDF built-in fonts use Windows-1252, not full Unicode.
if (preg_match('/[^\x00-\x7F]/', $txt)) {
    if (!function_exists('iconv')) fail_conversion('This server needs the iconv extension to convert non-ASCII text.', 500);
    $encoded = @iconv('UTF-8', 'Windows-1252', $txt);
    if ($encoded === false) fail_conversion('This file contains characters not supported by the built-in PDF fonts. Use English or Western European text.');
    $txt = $encoded;
}
$txt = str_replace(["\r\n", "\r", "\t"], ["\n", "\n", '    '], $txt);

$library = __DIR__ . '/fpdf/fpdf.php';
if (!is_file($library)) fail_conversion('FPDF is missing. Place the original fpdf folder beside index.php.', 500);
require_once $library;

class PDF extends FPDF
{
    function Footer()
    {
        $this->SetY(-20);
        $this->SetFont('Arial', 'I', 10);
        $this->SetTextColor(128);
        $this->Cell(0, 10, $this->PageNo(), 0, 0, 'C');
    }
    function pdfconverter($txt)
    {
        $this->SetFont('Times', '', 12);
        $this->MultiCell(0, 5, $txt);
        $this->Ln();
        $this->SetFont('Times', 'I', 12);
        $this->Cell(0, 5, '(end of content)');
    }
    function showpdf($txt)
    {
        $this->AddPage();
        $this->pdfconverter($txt);
    }
}

try {
    $pdf = new PDF('P', 'mm', 'A4');
    $pdf->SetTitle('Converted Text Document');
    $pdf->SetAutoPageBreak(true, 25);
    $pdf->showpdf($txt);
    $base = pathinfo($file['name'], PATHINFO_FILENAME);
    $safe = trim(preg_replace('/[^A-Za-z0-9._-]/', '_', $base), '._-');
    $safe = substr($safe ?: 'converted', 0, 100);
    header('Cache-Control: no-store');
    $pdf->Output('D', $safe . '.pdf');
} catch (Throwable $error) {
    error_log('PDF conversion failed: ' . $error->getMessage());
    fail_conversion('PDF generation failed. Check the FPDF library and server configuration.', 500);
}
