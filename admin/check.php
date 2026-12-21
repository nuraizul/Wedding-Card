<?php
// Halaman admin: dilindungi dengan HTTP Basic Auth.
// Set ADMIN_USER dan ADMIN_PASSWORD dalam Railway Variables.
$adminUser = getenv('ADMIN_USER') ?: '';
$adminPass = getenv('ADMIN_PASSWORD') ?: '';

if ($adminUser === '' || $adminPass === '' ||
    !isset($_SERVER['PHP_AUTH_USER'], $_SERVER['PHP_AUTH_PW']) ||
    !hash_equals($adminUser, $_SERVER['PHP_AUTH_USER']) ||
    !hash_equals($adminPass, $_SERVER['PHP_AUTH_PW'])) {
    header('WWW-Authenticate: Basic realm="Admin"');
    http_response_code(401);
    exit('Unauthorized');
}

require_once __DIR__ . '/../db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/check.css">
    <title>Semak Data</title>
</head>

<body>
    <div class="kehadiran">
        <div class="hadir">
            <h1 class="title">Jumlah tetamu hadir:</h1>
            <?php
            $query = mysqli_query($connection, "SELECT jumlah_kehadiran FROM kehadiran WHERE id = 1");
            $row = $query ? mysqli_fetch_assoc($query) : null;
            echo '<span>' . (int)($row['jumlah_kehadiran'] ?? 0) . '</span>';
            ?>
        </div>
        <div class="tidak-hadir">
            <h1 class="title">Jumlah tetamu tidak hadir:</h1>
            <?php
            $query = mysqli_query($connection, "SELECT jumlah_tidak_hadir FROM kehadiran WHERE id = 1");
            $row = $query ? mysqli_fetch_assoc($query) : null;
            echo '<span>' . (int)($row['jumlah_tidak_hadir'] ?? 0) . '</span>';
            ?>
        </div>
    </div>
    <div class="ucapan">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Ucapan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = mysqli_query($connection, "SELECT nama_tetamu, ucapan_tetamu FROM ucapan_kahwin ORDER BY id DESC");
                if ($query) {
                    while ($row = mysqli_fetch_assoc($query)) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['nama_tetamu'], ENT_QUOTES, 'UTF-8') . '</td>';
                        echo '<td>' . nl2br(htmlspecialchars($row['ucapan_tetamu'], ENT_QUOTES, 'UTF-8')) . '</td>';
                        echo '</tr>';
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>
