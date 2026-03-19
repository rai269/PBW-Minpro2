<?php
// ============================================================
// api/skills.php
// Endpoint: GET /api/skills.php
// Response: JSON array data skills dari tabel `skills`
// ============================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'db.php';

$conn   = getConnection();
$result = $conn->query("SELECT name, percentage FROM skills ORDER BY sort_order ASC");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();
?>