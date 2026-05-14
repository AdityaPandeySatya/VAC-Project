<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $month = $_POST['batch_month'];
    $year = $_POST['batch_year'];
    $link_1st = $_POST['link_1st'];
    $link_15th = $_POST['link_15th'];

    // Pehle purane links delete kar do us mahine ke (taaki duplicate na ho)
    mysqli_query($conn, "DELETE FROM batch_configs WHERE batch_month='$month' AND batch_year='$year'");

    // 1st Batch ka link insert karo (Agar khali nahi hai)
    if (!empty($link_1st)) {
        mysqli_query($conn, "INSERT INTO batch_configs (batch_type, batch_month, batch_year, whatsapp_link) VALUES ('1st', '$month', '$year', '$link_1st')");
    }

    // 15th Batch ka link insert karo (Agar khali nahi hai)
    if (!empty($link_15th)) {
        mysqli_query($conn, "INSERT INTO batch_configs (batch_type, batch_month, batch_year, whatsapp_link) VALUES ('15th', '$month', '$year', '$link_15th')");
    }

    echo "Links Updated Successfully!";
}
?>