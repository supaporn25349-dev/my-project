<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }
include 'db.php';

// 1. ส่วนการเพิ่มโต๊ะใหม่
if (isset($_POST['add_table'])) {
    $num = mysqli_real_escape_string($conn, $_POST['table_number']);
    
    // เปลี่ยนชื่อตารางให้ตรงกับฐานข้อมูล: restaurant_tables
    $sql = "INSERT INTO restaurant_tables (table_number, status) VALUES ('$num', 'Available')";
    
    if ($conn->query($sql)) {
        header("Location: admin_tables.php?msg=added");
    } else {
        die("Error: " . $conn->error);
    }
    exit();
}

// 2. ส่วนการลบโต๊ะ
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    
    // เปลี่ยนชื่อตารางเป็น restaurant_tables และใช้ชื่อคอลัมน์ ID ให้ตรงกับที่แก้ใน admin_tables.php
    $sql = "DELETE FROM restaurant_tables WHERE id = '$id'";
    
    if ($conn->query($sql)) {
        header("Location: admin_tables.php?msg=deleted");
    } else {
        die("Error: " . $conn->error);
    }
    exit();
}

// 3. ส่วนการล้างสถานะโต๊ะให้กลับมาว่าง
if (isset($_GET['clear_status'])) {
    $id = mysqli_real_escape_string($conn, $_GET['clear_status']);
    
    // เปลี่ยนชื่อตารางเป็น restaurant_tables และใช้ชื่อคอลัมน์ ID ให้ตรงกัน
    $sql = "UPDATE restaurant_tables SET status = 'Available' WHERE id = '$id'";
    
    if ($conn->query($sql)) {
        header("Location: admin_tables.php?msg=cleared");
    } else {
        die("Error: " . $conn->error);
    }
    exit();
}
?>