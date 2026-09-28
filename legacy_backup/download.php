

<?php
// File to be downloaded
$name= $_GET['nama'];
$pdfFilePath = 'attachments/'.$name;

// Check if the file exists
if (file_exists($pdfFilePath)) {
    // Set headers for PDF file
    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . basename($pdfFilePath) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($pdfFilePath));
    // Clear output buffer
    ob_clean();
    // Flush output buffer
    flush();
    // Read the file and output it to the browser
    readfile($pdfFilePath);
    exit;
} else {
    // File not found
    echo 'File not found.';
}
?>
