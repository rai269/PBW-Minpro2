<?php
// ============================================================
// api/db.php
// Konfigurasi koneksi ke database MySQL
// Sesuaikan DB_USER, DB_PASS, dan DB_NAME jika perlu
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // ganti sesuai user MySQL kamu
define('DB_PASS', '');           // ganti sesuai password MySQL kamu
define('DB_NAME', 'portfolio_rafanov');

function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        http_response_code(500);
        echo json_encode(['error' => 'Koneksi database gagal: ' . $conn->connect_error]);
        exit();
    }

    $conn->set_charset('utf8mb4');
    return $conn;
}
?>