<?php
include 'db.php';

if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    
    // จัดการอัปโหลดไฟล์รูป
    $target_dir = "uploads/";
    $image_name = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO Products (name, price, image_url) VALUES ('$name', '$price', '$image_name')";
        if ($conn->query($sql) === TRUE) {
            header("Location: manage_products.php");
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "ขออภัย เกิดข้อผิดพลาดในการอัปโหลดรูปภาพ";
    }
}
?>