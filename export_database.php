<?php
session_start();

// 🛡️ SECURITY: Sirf SuperAdmin hi backup le sakta hai
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_role'] !== 'SuperAdmin') {
    die("Access Denied! You do not have permission to download backups.");
}

require_once 'db_connect.php';

// Saari tables ka naam nikalne ki query
$tables = array();
$result = $conn->query("SHOW TABLES");
while($row = $result->fetch_row()){
    $tables[] = $row[0];
}

$sqlScript = "";

// Har table ke andar jaakar uska structure aur data copy karna
foreach ($tables as $table) {
    
    // 1. Table ka structure (CREATE TABLE) nikaalo
    $result = $conn->query("SHOW CREATE TABLE $table");
    $row = $result->fetch_row();
    $sqlScript .= "\n\n" . $row[1] . ";\n\n";

    // 2. Table ka Data (Rows) nikaalo
    $result = $conn->query("SELECT * FROM $table");
    $columnCount = $result->field_count;

    for ($i = 0; $i < $columnCount; $i++) {
        while ($row = $result->fetch_row()) {
            $sqlScript .= "INSERT INTO $table VALUES(";
            for ($j = 0; $j < $columnCount; $j++) {
                if (isset($row[$j])) {
                    // Data ko safe format mein convert karna
                    $sqlScript .= '"' . $conn->real_escape_string($row[$j]) . '"';
                } else {
                    $sqlScript .= 'NULL';
                }
                if ($j < ($columnCount - 1)) {
                    $sqlScript .= ',';
                }
            }
            $sqlScript .= ");\n";
        }
    }
    $sqlScript .= "\n";
}

// 🚀 BROWSER KO FORCE DOWNLOAD KE LIYE BOLNA
if(!empty($sqlScript)) {
    // File ka naam current date aur time ke hisaab se set hoga
    $backup_file_name = 'avansa_backup_' . date('Y-m-d_H-i-s') . '.sql';
    
    header('Content-Type: application/x-sql');
    header('Content-Disposition: attachment; filename=' . $backup_file_name);
    header('Cache-Control: no-cache, no-store, must-revalidate');
    
    echo $sqlScript;
    exit();
} else {
    echo "Backup failed: Database is empty.";
}
?>