<?php
// Central config
define('APP_NAME', 'AVANSA DIGITAL');
define('BASE_URL', 'https://avansa-digital.gt.tc'); // change if needed
define('CERT_DIR', __DIR__ . '/certificates/');
define('QR_DIR', __DIR__ . '/tmp_qr/');
define('SECRET_KEY', '3UA4q*ln1*@#$%KEsdU');

// Ensure directories exist
if (!is_dir(CERT_DIR)) mkdir(CERT_DIR, 0755, true);
if (!is_dir(QR_DIR)) mkdir(QR_DIR, 0755, true);

// Error logging (safe for production)
ini_set("log_errors", 1);
ini_set("error_log", __DIR__ . "/error.log");
error_reporting(E_ALL & ~E_NOTICE);