<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }
include 'db.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการเมนูอาหาร | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #f8f9fa; }
        .sidebar { height: 100vh; background: #212529; color: white; position: fixed; width: 250px; }
        .main-content { margin-left: 250px; padding: 30px; }
        .product-img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="sidebar d-flex flex-column p-3">
    <h4 class="text-center mb-4 mt-2">QR Order</h4>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li><a href="admin.php" class="nav-link text-white"><i class="bi bi-speedometer2 me-2"></i> หน้าแรก</a></li>
        <li><a href="manage_products.php" class="nav-link active"><i class="bi bi-egg-fried me-2"></i> จัดการเมนู</a></li>
        <li><a href="logout.php" class="nav-link text-white mt-5"><i class="bi bi-box-arrow-left me-2"></i> ออกจากระบบ</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-egg-fried text-primary"></i> จัดการเมนูอาหาร</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-lg"></i> เพิ่มเมนูใหม่
        </button>
    </div>

    <div class="card p-4">
        <table class="table align-middle">
            <thead class="text-muted small text-uppercase">
                <tr>
                    <th>รูปภาพ</th>
                    <th>ชื่อเมนู</th>
                    <th>ราคา</th>
                    <th class="text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM Products ORDER BY id DESC");
                while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><img src="uploads/<?php echo $row['image_url']; ?>" class="product-img"></td>
                    <td><strong><?php echo $row['name']; ?></strong></td>
                    <td>฿<?php echo number_format($row['price'], 2); ?></td>
                    <td class="text-center">
                        <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning border-0"><i class="bi bi-pencil-square"></i></a>
                        <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('ยืนยันการลบเมนูนี้?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="save_product.php" method="POST" enctype="multipart/form-data">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header border-0">
                    <h5 class="modal-title">เพิ่มเมนูใหม่</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">ชื่ออาหาร</label>
                        <input type="text" name="name" class="form-control" required placeholder="เช่น ผัดไทยกุ้งสด">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ราคา (บาท)</label>
                        <input type="number" name="price" class="form-control" required placeholder="0.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">รูปภาพเมนู</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="save" class="btn btn-primary px-4">บันทึกเมนู</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>