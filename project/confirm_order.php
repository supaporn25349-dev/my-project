<?php
session_start();
include 'db.php';

// ตั้งค่า Timezone ให้ตรงกับเวลาไทย
date_default_timezone_set('Asia/Bangkok');

// 1. ตรวจสอบว่ามีข้อมูลพร้อมสั่งหรือไม่
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>alert('ไม่มีสินค้าในตะกร้า'); window.location.href='index.php';</script>";
    exit();
}

// รับข้อมูลโต๊ะและราคา
$table_number = isset($_SESSION['table_number']) ? $_SESSION['table_number'] : 'N/A';
$total_price = isset($_POST['total_price']) ? floatval($_POST['total_price']) : 0;
$order_date = date("Y-m-d H:i:s");

// 2. บันทึกข้อมูลลงตาราง Orders
$sql_order = "INSERT INTO Orders (table_number, total_price, status, created_at) 
              VALUES ('$table_number', '$total_price', 'pending', '$order_date')";

if ($conn->query($sql_order)) {
    $order_id = $conn->insert_id; // ID ของออเดอร์ใหม่

    // 3. บันทึกรายการอาหารลงตาราง Order_Items
    foreach ($_SESSION['cart'] as $product_id => $qty) {
        $product_id = intval($product_id);
        $qty = intval($qty);
        
        // ดึงราคาจากตาราง Products
        $res = $conn->query("SELECT price FROM Products WHERE id = $product_id");
        if ($res && $product = $res->fetch_assoc()) {
            $price = $product['price'];
            
            // *** จุดที่มักผิด: ตรวจสอบชื่อคอลัมน์ในตาราง Order_Items ของคุณให้ดี ***
            // ถ้าตารางของคุณไม่มีคอลัมน์ price ให้ลบ , price และ , '$price' ออก
            $sql_item = "INSERT INTO Order_Items (order_id, product_id, quantity, price) 
                         VALUES ('$order_id', '$product_id', '$qty', '$price')";
            
            if (!$conn->query($sql_item)) {
                // หากบันทึกรายการไม่ได้ ให้แสดง Error ออกมาดูว่าติดที่คอลัมน์ไหน
                die("เกิดข้อผิดพลาดในการบันทึกรายการ: " . $conn->error . " <br> SQL: " . $sql_item);
            }
        }
    }

    // 4. สำเร็จ! ล้างตะกร้า
    unset($_SESSION['cart']);
    echo "<script>
            alert('สั่งอาหารสำเร็จ! ออเดอร์หมายเลข #$order_id');
            window.location.href = 'index.php?table=$table_number';
          </script>";

} else {
    echo "เกิดข้อผิดพลาดที่ระบบออเดอร์ (Table Orders): " . $conn->error;
}
?>