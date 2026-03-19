<?php
// ============================================================
// api/projects.php
// Endpoint: GET /api/projects.php
// Response: JSON array data projects dari tabel `projects`
// ============================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'db.php';

$conn   = getConnection();
$result = $conn->query("SELECT name, description FROM projects ORDER BY sort_order ASC");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();
?>