<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }
include 'db.php';

// นำลิงก์จากหน้าจอ PowerShell ของคุณมาวางที่นี่
$base_url = "https://seas-eau-typically-armstrong.trycloudflare.com";
// ใช้ชื่อตารางที่ถูกต้องตามโครงสร้างฐานข้อมูลของคุณ
$sql = "SELECT * FROM restaurant_tables ORDER BY CAST(table_number AS UNSIGNED) ASC";
$result = $conn->query($sql);
$total_tables = $result ? $result->num_rows : 0;

if (!$result) {
    die("Error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการโต๊ะอาหาร | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary-bg: #f4f7fe; --accent-color: #4361ee; --sidebar-width: 280px; }
        body { font-family: 'Kanit', sans-serif; background-color: var(--primary-bg); color: #2b3674; margin: 0; }
        .sidebar-brand { background: linear-gradient(45deg, #4361ee, #4cc9f0); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 1.8rem; font-weight: 800; display: block; }
        .sidebar-subtitle { color: #64748b; font-size: 0.85rem; margin-top: -5px; display: block; }
        .sidebar { height: 100vh; background: white; position: fixed; width: var(--sidebar-width); border-right: 1px solid #e9edf7; z-index: 1000; padding: 2rem 1.5rem; }
        .nav-link { color: #a3aed0; padding: 15px 20px; border-radius: 15px; margin-bottom: 8px; transition: 0.3s; font-weight: 500; display: flex; align-items: center; text-decoration: none; }
        .nav-link i { font-size: 1.2rem; margin-right: 12px; }
        .nav-link:hover, .nav-link.active { background: var(--accent-color); color: white; box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2); }
        .main-content { margin-left: var(--sidebar-width); padding: 2.5rem; }
        .table-card { background: white; border-radius: 25px; border: none; padding: 2rem; transition: all 0.4s ease; box-shadow: 0 10px 30px rgba(163, 174, 208, 0.1); position: relative; }
        .qr-wrapper { background: #f4f7fe; border-radius: 20px; padding: 1rem; margin: 1rem 0; border: 2px dashed #d1d9e8; }
        .status-badge { padding: 5px 12px; border-radius: 10px; font-size: 0.75rem; font-weight: 600; display: inline-flex; align-items: center; }
        .status-available { background: #e6fffa; color: #00b894; }
        .status-occupied { background: #fff1f0; color: #ff4d4f; }
        .btn-add-table { background: var(--accent-color); color: white; border: none; padding: 12px 24px; border-radius: 15px; font-weight: 600; }
        .btn-action { border-radius: 12px; width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; text-decoration: none; border: none; }
        .btn-delete-table { color: #ff5e7e; background: #fff5f7; }
        .btn-clear-table { color: #4361ee; background: #f0f3ff; }
    </style>
</head>
<body>

<div class="sidebar d-flex flex-column">
    <div class="text-center mb-5 px-3">
        <span class="sidebar-brand">QR Order</span>
        <span class="sidebar-subtitle">ครัว two หน่อ</span>
    </div>
    <nav class="nav flex-column flex-grow-1">
        <a href="admin.php" class="nav-link"><i class="bi bi-grid-fill"></i> รายการสั่งอาหาร</a>
        <a href="admin_menu.php" class="nav-link"><i class="bi bi-egg-fried"></i> จัดการเมนู</a>
        <a href="admin_tables.php" class="nav-link active"><i class="bi bi-table"></i> จัดการโต๊ะ</a>
        <a href="admin_summary.php" class="nav-link"><i class="bi bi-bar-chart-line-fill"></i> สรุปรายรับ</a>
    </nav>
    <a href="logout.php" class="nav-link text-danger mt-auto"><i class="bi bi-box-arrow-left"></i> ออกจากระบบ</a>
</div>

<div class="main-content">
    <div class="row align-items-center mb-5">
        <div class="col-md-8 header-title">
            <h2 class="mb-1 fw-bold">จัดการโต๊ะอาหาร</h2>
            <div class="text-muted small">
                <i class="bi bi-house-door me-1"></i> หน้าหลัก / <span class="text-primary">จัดการโต๊ะ</span>
            </div>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <button class="btn btn-add-table" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-lg me-2"></i>เพิ่มโต๊ะใหม่
            </button>
        </div>
    </div>

    <div class="row g-4">
        <?php while($row = $result->fetch_assoc()): 
            $num = $row['table_number'];
            $current_status = $row['status'];
            // แก้ไขเป็น id ตามที่ตรวจสอบพบในฐานข้อมูล
            $t_id = $row['id']; 
            $order_url = $base_url . "/project/index.php?table=" . $num;
            $qr_api = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($order_url);
        ?>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="table-card text-center">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="fw-bold fs-4">โต๊ะ <?php echo $num; ?></div>
                    <div class="d-flex gap-2">
                        <?php if($current_status !== 'Available'): ?>
                        <a href="process_table.php?clear_status=<?php echo $t_id; ?>" 
                           class="btn-action btn-clear-table" title="ล้างสถานะโต๊ะ">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                        <?php endif; ?>

                        <a href="process_table.php?delete=<?php echo $t_id; ?>" 
                           class="btn-action btn-delete-table" 
                           onclick="return confirm('ลบโต๊ะ <?php echo $num; ?>?')">
                            <i class="bi bi-trash3-fill"></i>
                        </a>
                    </div>
                </div>

                <div class="mb-3">
                    <?php 
                    if ($current_status === 'Available') {
                        echo '<span class="status-badge status-available"><i class="bi bi-check-circle-fill me-1"></i> ว่าง</span>';
                    } else {
                        echo '<span class="status-badge status-occupied"><i class="bi bi-people-fill me-1"></i> ไม่ว่าง</span>';
                    }
                    ?>
                </div>
                
                <div class="qr-wrapper">
                    <img src="<?php echo $qr_api; ?>" class="img-fluid rounded-4 shadow-sm" alt="QR Code">
                </div>

                <div class="d-grid gap-2 mt-3">
                    <button onclick="printTableQR('<?php echo $num; ?>', '<?php echo $qr_api; ?>')" class="btn btn-primary btn-sm rounded-pill py-2">
                        <i class="bi bi-printer me-1"></i> พิมพ์ใบ QR
                    </button>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 30px;">
            <form action="process_table.php" method="POST">
                <div class="modal-body p-5">
                    <h4 class="fw-bold text-center mb-4">เพิ่มโต๊ะอาหาร</h4>
                    <input type="number" name="table_number" class="form-control form-control-lg text-center fw-bold mb-4" placeholder="0" required>
                    <div class="d-grid gap-2">
                        <button type="submit" name="add_table" class="btn btn-primary py-3 fw-bold shadow">บันทึกข้อมูล</button>
                        <button type="button" class="btn btn-light py-3" data-bs-dismiss="modal">ยกเลิก</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function printTableQR(tableNum, qrUrl) {
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>Print QR Table ${tableNum}</title>
            <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;700&display=swap" rel="stylesheet">
            <style>
                body { font-family: 'Kanit', sans-serif; text-align: center; padding: 40px; }
                .container { border: 3px solid #4361ee; padding: 30px; display: inline-block; border-radius: 30px; }
                .shop-name { font-size: 28px; font-weight: bold; color: #4361ee; }
                .table-num { font-size: 60px; font-weight: 800; color: #2b3674; }
                @media print { .no-print { display: none; } }
            </style>
        </head>
        <body onload="window.print()">
            <div class="container">
                <div class="shop-name">ครัว two หน่อ</div>
                <div class="table-num">โต๊ะ ${tableNum}</div>
                <img src="${qrUrl}" style="width:300px;">
                <p>สแกนเพื่อสั่งอาหาร</p>
            </div>
        </body>
        </html>
    `);
    printWindow.document.close();
}
</script>
</body>
</html>