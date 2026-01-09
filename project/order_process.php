<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'db.php'; 

if (isset($_POST['add_to_cart'])) {
    $p_id = $_POST['product_id'];
    
    // รับค่าตัวเลือก (ถ้าไม่มีให้เป็นค่าว่างเพื่อไม่ให้เกิด Error)
    $spicy = isset($_POST['spicy_level']) ? $_POST['spicy_level'] : 'ปกติ';
    $size = isset($_POST['food_size']) ? $_POST['food_size'] : 'ปกติ';
    
    // สร้าง Unique Key สำหรับรายการสินค้าที่มีตัวเลือกต่างกัน
    $cart_key = $p_id . "_" . $spicy . "_" . $size;

    // ถ้ายังไม่มีตะกร้า ให้สร้าง Array รอไว้
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
        $_SESSION['cart_details'] = array();
    }

    // เพิ่มจำนวนสินค้าใน Key นั้นๆ
    if (isset($_SESSION['cart'][$cart_key])) {
        $_SESSION['cart'][$cart_key]++;
    } else {
        $_SESSION['cart'][$cart_key] = 1;
        // เก็บรายละเอียดตัวเลือกไว้แสดงผลในหน้าตะกร้า
        $_SESSION['cart_details'][$cart_key] = [
            'id' => $p_id,
            'spicy' => $spicy,
            'size' => $size
        ];
    }

    // --- ส่วนที่แก้ไขเพื่อรองรับ AJAX ---
    // ตรวจสอบว่าเป็นการส่งข้อมูลแบบ AJAX หรือไม่
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest' || isset($_POST['is_ajax'])) {
        // ส่งค่ากลับเป็น JSON เพื่อให้ JavaScript ในหน้า index นำไปแสดงผล
        echo json_encode([
            'status' => 'success',
            'new_count' => array_sum($_SESSION['cart']),
            'message' => 'เพิ่มลงตะกร้าแล้ว'
        ]);
        exit(); // หยุดการทำงาน ไม่ให้สั่ง header redirect
    }
    // ---------------------------------

    // กรณีที่เป็นการส่ง Form แบบปกติ (Fall back)
    header("Location: index.php?table=" . $_SESSION['table_number']);
    exit();
}
?>