<?php
require_once __DIR__ . '/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] === 'increment') {
    $update_query = "UPDATE `kehadiran` SET `jumlah_tidak_hadir` = `jumlah_tidak_hadir` + 1 WHERE `id` = 1";

    if (mysqli_query($connection, $update_query)) {
        echo json_encode(['attend' => true]);
    } else {
        error_log(mysqli_error($connection));
        echo json_encode(['attend' => false]);
    }
}

mysqli_close($connection);
