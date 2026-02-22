<?php
include 'config.php';

$result = $conn->query("SELECT id, nama_donatur, jenis_donasi, jumlah, bukti_kwitansi FROM donasi ORDER BY created_at DESC");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);

$conn->close();
?>
