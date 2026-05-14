<?php
session_start();

// Security check: Agar file ka naam nahi aaya toh error do
if (!isset($_GET['f'])) {
    die("<h2>❌ Error: No file specified.</h2>");
}

// File ka exact rasta nikalo
$filename = basename($_GET['f']); 
$filepath = __DIR__ . '/uploads/invoices/' . $filename;

// Agar file server par maujood hai, toh usko PDF format mein browser ko dikhao
if (file_exists($filepath)) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="' . $filename . '"');
    header('Content-Transfer-Encoding: binary');
    header('Accept-Ranges: bytes');
    @readfile($filepath);
} else {
    echo "<h2>❌ Error: PDF File not found on server!</h2>";
}
?>