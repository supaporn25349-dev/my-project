<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }
include 'db.php';

// ดึงข้อมูลรายรับย้อนหลัง 7 วัน (ใช้ชื่อคอลัมน์จากตารางจริงของคุณ)
$sql = "SELECT DATE(created_at) as date, SUM(total_price) as daily_revenue 
        FROM orders 
        GROUP BY DATE(created_at) 
        ORDER BY date DESC 
        LIMIT 7";
$result = $conn->query($sql);

$labels = [];
$data = [];
$table_data = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $labels[] = date('d M', strtotime($row['date']));
        $data[] = $row['daily_revenue'];
        $table_data[] = $row;
    }
}

// สลับข้อมูลให้เรียงจากอดีตมาปัจจุบันสำหรับกราฟ
$labels = array_reverse($labels);
$data = array_reverse($data);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สรุปรายรับ | ครัว two หน่อ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    <nav>
        <a href="admin.php" class="nav-link active"><i class="bi bi-grid-1x2-fill me-3"></i> <span>รายการสั่งอาหาร</span></a>
        <a href="admin_menu.php" class="nav-link"><i class="bi bi-egg-fried me-3"></i> <span>จัดการเมนู</span></a>
        <a href="admin_tables.php" class="nav-link"><i class="bi bi-table me-3"></i> จัดการโต๊ะ</a>
        <a href="admin_summary.php" class="nav-link active"><i class="bi bi-bar-chart-line me-3"></i> สรุปรายรับ</a>
    </nav>
    <div style="position: absolute; bottom: 2rem; width: 85%;">
        <a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-left me-3"></i> ออกจากระบบ</a>
    </div>
</div>

<div class="main-content">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">รายงานรายรับรายวัน</h2>
            <p class="text-muted m-0">ติดตามผลประกอบการ 7 วันล่าสุด</p>
        </div>
    </div>

    <div class="card-custom">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0"><i class="bi bi-graph-up text-primary me-2"></i>กราฟสรุปยอดขาย</h5>
        </div>
        <div style="height: 350px;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <div class="card-custom">
        <h5 class="fw-bold mb-4"><i class="bi bi-list-ul text-primary me-2"></i>รายละเอียดรายได้รายวัน</h5>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th class="py-3 border-0">วันที่</th>
                        <th class="py-3 border-0 text-end">ยอดขายรวม (บาท)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($table_data)): ?>
                        <tr><td colspan="3" class="text-center py-5 text-muted">ยังไม่มีข้อมูลการขายในขณะนี้</td></tr>
                    <?php else: ?>
                        <?php foreach($table_data as $row): ?>
                        <tr>
                            <td class="align-middle fw-bold"><?php echo date('d/m/Y', strtotime($row['date'])); ?></td>
                            <td class="align-middle text-end fw-bold text-primary fs-5"><?php echo number_format($row['daily_revenue'], 2); ?></td> 
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'รายรับ (บาท)',
            data: <?php echo json_encode($data); ?>,
            borderColor: '#4361ee',
            backgroundColor: 'rgba(67, 97, 238, 0.1)',
            borderWidth: 4,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#4361ee',
            pointBorderWidth: 3,
            pointRadius: 6,
            pointHoverRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { 
                beginAtZero: true, 
                grid: { color: '#f0f2f7', drawBorder: false },
                ticks: { padding: 10 }
            },
            x: { 
                grid: { display: false },
                ticks: { padding: 10 }
            }
        }
    }
});
</script>

</body>
</html>