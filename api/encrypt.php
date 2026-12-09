<?php
/**
 * Oltag-PDF - Protect PDF Encryption API
 * Receives files and password over multipart POST, streams back encrypted binary.
 */

// Error reporting off in production to prevent HTML corruption of PDF binary
error_reporting(0);
ini_set('display_errors', 0);

require_once __DIR__ . '/../vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

if (!isset($_FILES['pdf']) || $_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    exit('No PDF file uploaded or upload error occurred.');
}

$password = $_POST['password'] ?? '';
if ($password === '') {
    http_response_code(400);
    exit('Password is required to encrypt document.');
}

$tempFile = $_FILES['pdf']['tmp_name'];

try {
    // Instantiate FPDI extended from TCPDF
    $pdf = new \setasign\Fpdi\TcpdfFpdi();
    
    // Remove headers/footers
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    
    // Set passwords and permissions
    // permissions: print, modify, copy, annot-forms (we restrict modify and copy)
    $pdf->SetProtection(array('print'), $password, null, 1);
    
    // Load source file
    $pageCount = $pdf->setSourceFile($tempFile);
    
    // Import each page
    for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
        $templateId = $pdf->importPage($pageNo);
        $size = $pdf->getTemplateSize($templateId);
        
        $orientation = ($size['width'] > $size['height']) ? 'L' : 'P';
        
        // Add page matching dimensions
        $pdf->AddPage($orientation, array($size['width'], $size['height']));
        $pdf->useTemplate($templateId);
    }
    
    // Stream PDF back to browser
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="oltag-pdf-protected.pdf"');
    header('Cache-Control: private, max-age=0, must-revalidate');
    header('Pragma: public');
    
    $pdf->Output('oltag-pdf-protected.pdf', 'I');
    exit;

} catch (\Exception $ex) {
    http_response_code(500);
    exit('Server encryption failed: ' . $ex->getMessage());
}
