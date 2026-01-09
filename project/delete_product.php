<?php
include 'db.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // ดึงชื่อไฟล์รูปมาลบทิ้งจากโฟลเดอร์ด้วย
    $res = $conn->query("SELECT image_url FROM Products WHERE id = $id");
    $row = $res->fetch_assoc();
    unlink("uploads/" . $row['image_url']);

    $conn->query("DELETE FROM Products WHERE id = $id");
}
header("Location: manage_products.php");
?>