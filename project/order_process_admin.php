<?php
session_start();
include 'db.php';

// ตรวจสอบ Login ว่าเป็น Admin หรือไม่
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// ตรวจสอบว่ามีการส่ง id และ action มาจากปุ่มกดหรือไม่
if (isset($_GET['id']) && isset($_GET['action'])) {
    $order_id = intval($_GET['id']);
    $action = $_GET['action'];
    $new_status = '';

    // กำหนดสถานะใหม่ตาม Action ที่ได้รับ
    if ($action == 'accept') {
        $new_status = 'cooking';    // รับออเดอร์ -> กำลังทำ
    } elseif ($action == 'serve') {
        $new_status = 'served';     // เสิร์ฟ -> เสิร์ฟแล้ว
    } elseif ($action == 'complete') {
        $new_status = 'completed';  // เช็คบิล -> เสร็จสิ้น (จะหายไปจากหน้า Dashboard)
    }

    if ($new_status != '') {
        // อัปเดตสถานะลงในตาราง Orders
        $sql = "UPDATE Orders SET status = '$new_status' WHERE id = $order_id";
        
        if ($conn->query($sql)) {
            // สำเร็จ! ส่งกลับไปหน้า admin.php
            header("Location: admin.php");
            exit();
        } else {
            echo "เกิดข้อผิดพลาดในการอัปเดตสถานะ: " . $conn->error;
        }
    }
} else {
    // ถ้าไม่มีข้อมูลส่งมา ให้กลับไปหน้าหลัก
    header("Location: admin.php");
    exit();
}
?>