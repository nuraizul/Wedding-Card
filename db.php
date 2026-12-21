<?php
// Konfigurasi database. Di Railway, nilai ini diambil dari environment variables
// yang dicipta automatik oleh service MySQL. Di local, fallback ke localhost.
$servername = getenv('MYSQLHOST') ?: '127.0.0.1';
$port       = (int)(getenv('MYSQLPORT') ?: 3306);
$username   = getenv('MYSQLUSER') ?: 'root';
$password   = getenv('MYSQLPASSWORD') ?: '';
$database   = getenv('MYSQLDATABASE') ?: 'kad_kahwin';

$connection = mysqli_connect($servername, $username, $password, $database, $port);
if (!$connection) {
    http_response_code(500);
    die("Connection Failed");
}
mysqli_set_charset($connection, 'utf8mb4');
