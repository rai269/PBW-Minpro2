<?php
// ============================================================
// api/profile.php
// Endpoint: GET /api/profile.php
// Response: JSON data profil utama dari tabel `profile`
// ============================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'db.php';

$conn   = getConnection();
$result = $conn->query("SELECT * FROM profile LIMIT 1");
$data   = $result->fetch_assoc();

echo json_encode($data);

$conn->close();
?>