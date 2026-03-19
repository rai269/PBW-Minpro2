<?php
// ============================================================
// api/experiences.php
// Endpoint: GET /api/experiences.php
// Response: JSON array data pengalaman dari tabel `experiences`
// ============================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'db.php';

$conn   = getConnection();
$result = $conn->query("SELECT title, period, description FROM experiences ORDER BY sort_order ASC");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();
?>