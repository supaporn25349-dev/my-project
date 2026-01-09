<?php
// เริ่มต้น session เพื่อให้ระบบรู้จัก session ปัจจุบัน
session_start();

// ล้างข้อมูลใน session ทั้งหมด
$_SESSION = array();

// ทำลาย session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// ส่งผู้ใช้กลับไปที่หน้า login
header("Location: login.php");
exit();
?>