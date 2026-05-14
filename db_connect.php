<?php
date_default_timezone_set('Asia/Kolkata');
// 🛡️ Advanced Security Headers
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Content-Security-Policy: upgrade-insecure-requests;");

// Error reporting off
error_reporting(0);
ini_set('display_errors', 0);

// Database Credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "agency_db";

// 1. Create Connection
$conn = new mysqli($servername, $username, $password, $dbname);

// 2. Check connection (Silent fail for security)
if ($conn->connect_error) {
    die("System is undergoing maintenance. Please try later.");
}

$conn->set_charset("utf8mb4");

$conn->query("SET time_zone = '+05:30'");

?>