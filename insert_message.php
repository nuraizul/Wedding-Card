<?php
require_once __DIR__ . '/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = trim($_POST['name'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $message === '') {
        http_response_code(400);
        echo "Nama dan ucapan diperlukan.";
        exit;
    }

    $stmt = mysqli_prepare($connection, "INSERT INTO ucapan_kahwin (nama_tetamu, ucapan_tetamu) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $name, $message);

    if (mysqli_stmt_execute($stmt)) {
        echo "success";
    } else {
        http_response_code(500);
        echo "Terjadi kesilapan. Sila cuba lagi.";
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($connection);
