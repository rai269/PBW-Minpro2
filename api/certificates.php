<?php
// ============================================================
// api/certificates.php
// Endpoint: GET /api/certificates.php
// Response: JSON array data sertifikat dari tabel `certificates`
// ============================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'db.php';

$conn   = getConnection();
$result = $conn->query("SELECT title, issuer, year, category, icon FROM certificates ORDER BY sort_order ASC");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();
?>