<?php
include 'db.php';
// ล้าง Output buffer ทั้งหมดก่อนหน้าเพื่อป้องกันช่องว่างหลุดมา
ob_clean(); 
header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT COUNT(*) as total FROM Orders WHERE status = 'pending'";
$result = $conn->query($sql);

$count = 0;
if ($result) {
    $row = $result->fetch_assoc();
    $count = (int)$row['total'];
}

echo json_encode(['count' => $count]);
$conn->close();
exit; // จบการทำงานทันที