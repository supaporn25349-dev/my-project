<?php
// 1. ตั้งค่าการแสดง Error ให้เห็นชัดเจนระหว่างพัฒนา
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. เริ่มต้น Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. เชื่อมต่อฐานข้อมูล
include 'db.php';

// ตรวจสอบเบื้องต้นว่า $conn ใช้งานได้ไหม
if (!$conn) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . mysqli_connect_error());
}

$error = null;

if (isset($_POST['login'])) {
    // รับค่าและป้องกัน SQL Injection เบื้องต้น
    $username = $conn->real_escape_string($_POST['username']);
    $password = $conn->real_escape_string($_POST['password']); 

    // คำสั่ง SQL: แนะนำให้เช็กชื่อตาราง 'Users' ใน phpMyAdmin ว่าเขียนตรงกันไหม (ตัวเล็ก/ใหญ่)
    $sql = "SELECT * FROM Users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    // เช็กว่า Query สำเร็จหรือไม่
    if ($result === false) {
        // ถ้า Query พัง ให้ดึงข้อความ Error จาก MySQL มาแสดง
        $error = "SQL Error: " . $conn->error;
    } else {
        // ถ้า Query สำเร็จ ค่อยมาเช็กจำนวนแถว
        if ($result->num_rows > 0) {
            $_SESSION['admin'] = $username;
            header("Location: admin.php");
            exit();
        } else {
            $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | QR Food Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Kanit', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            width: 100%;
        }
        .btn-primary {
            background: linear-gradient(to right, #667eea, #764ba2);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #ddd;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(118, 75, 162, 0.25);
            border-color: #764ba2;
        }
        .icon-box {
            width: 80px;
            height: 80px;
            background: #764ba2;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: -60px auto 20px auto;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-11 col-sm-8 col-md-6 col-lg-4">
            <div class="login-container p-4 p-md-5 mt-5">
                <div class="icon-box">
                    <i class="bi bi-person-lock"></i>
                </div>
                <h3 class="text-center mb-4 fw-bold text-dark">ผู้ดูแลระบบ</h3>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label text-muted small">ชื่อผู้ใช้งาน</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                            <input type="text" name="username" class="form-control border-start-0" placeholder="Username" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted small">รหัสผ่าน</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-key text-muted"></i></span>
                            <input type="password" name="password" class="form-control border-start-0" placeholder="Password" required>
                        </div>
                    </div>

                    <?php if($error): ?>
                        <div class="alert alert-danger py-2 mb-3 text-center small border-0 shadow-sm" style="border-radius: 10px;">
                            <i class="bi bi-exclamation-circle-fill me-2"></i><?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <button type="submit" name="login" class="btn btn-primary w-100 mb-3 shadow">
                        เข้าสู่ระบบ <i class="bi bi-box-arrow-in-right ms-2"></i>
                    </button>
                    
                    <div class="text-center">
                        <a href="index.php" class="text-decoration-none text-muted small">
                            <i class="bi bi-arrow-left me-1"></i> กลับไปหน้าเมนูอาหาร
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>