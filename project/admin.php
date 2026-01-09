<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }
include 'db.php';

// ดึงจำนวนออเดอร์ Pending ล่าสุด
$count_sql = "SELECT COUNT(*) as total FROM orders WHERE status = 'pending'";
$count_res = $conn->query($count_sql);
$pending_count = 0;
if ($count_res) {
    $row = $count_res->fetch_assoc();
    $pending_count = (int)$row['total'];
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | ครัว two หน่อ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary-bg: #f4f7fe; --accent-color: #4361ee; --sidebar-width: 280px; }
        body { font-family: 'Kanit', sans-serif; background-color: var(--primary-bg); color: #2b3674; margin: 0; }
        
        /* Sidebar Style */
        .sidebar { height: 100vh; background: white; position: fixed; width: var(--sidebar-width); border-right: 1px solid #e9edf7; z-index: 1000; padding: 2rem 1.5rem; }
        .sidebar-brand { background: linear-gradient(45deg, #4361ee, #4cc9f0); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-size: 1.8rem; font-weight: 800; display: block; text-align: center; }
        .sidebar-subtitle { color: #64748b; font-size: 0.85rem; margin-top: -5px; display: block; text-align: center; margin-bottom: 2rem; }
        
        .nav-link { color: #a3aed0; padding: 15px 20px; border-radius: 15px; margin-bottom: 8px; transition: 0.3s; font-weight: 500; display: flex; align-items: center; text-decoration: none; }
        .nav-link i { font-size: 1.2rem; margin-right: 12px; }
        .nav-link:hover, .nav-link.active { background: var(--accent-color); color: white; box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2); }
        
        /* Main Content */
        .main-content { margin-left: var(--sidebar-width); padding: 2.5rem; }
        .stat-card { border: none; border-radius: 25px; background: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%); color: white; padding: 1.5rem; position: relative; overflow: hidden; box-shadow: 0 10px 20px rgba(67, 97, 238, 0.15); }
        .stat-icon { position: absolute; right: -10px; bottom: -10px; font-size: 4rem; opacity: 0.2; transform: rotate(-15deg); }
        
        .table-card { background: white; border-radius: 25px; border: none; padding: 2rem; box-shadow: 0 10px 30px rgba(163, 174, 208, 0.1); }
        
        /* Status Badges */
        .status-badge { padding: 6px 14px; border-radius: 10px; font-size: 0.8rem; font-weight: 600; }
        .status-pending { background: #fff7ed; color: #f97316; }
        .status-cooking { background: #eef2ff; color: #4361ee; }
        .status-served { background: #f0fdf4; color: #22c55e; }
        
        .table-id-box { background: #f4f7fe; padding: 10px; border-radius: 15px; min-width: 100px; }
        .date-badge { background: white; color: #2b3674; padding: 8px 16px; border-radius: 50px; font-weight: 500; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; padding: 1.5rem; }
        }
    </style>
</head>
<body>

<div class="sidebar d-flex flex-column">
    <div class="mb-4">
        <span class="sidebar-brand">QR Order</span>
        <span class="sidebar-subtitle">ครัว two หน่อ</span>
    </div>
    
    <nav class="flex-grow-1">
        <a href="admin.php" class="nav-link active"><i class="bi bi-grid-1x2-fill"></i> <span>รายการสั่งอาหาร</span></a>
        <a href="admin_menu.php" class="nav-link"><i class="bi bi-egg-fried"></i> <span>จัดการเมนู</span></a>
        <a href="admin_tables.php" class="nav-link"><i class="bi bi-pip-fill"></i> <span>จัดการโต๊ะ</span></a>
        <a href="admin_summary.php" class="nav-link"><i class="bi bi-bar-chart-line-fill"></i> <span>สรุปรายรับ</span></a>
    </nav>

    <div class="mt-auto">
        <a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-left"></i> <span>ออกจากระบบ</span></a>
    </div>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-start mb-5">
        <div>
            <h2 class="fw-bold mb-1">ยินดีต้อนรับ, <?php echo htmlspecialchars($_SESSION['admin']); ?> 👋</h2>
            <p class="text-muted m-0">อัปเดตสถานะออเดอร์ของคุณแบบเรียลไทม์</p>
            <div id="audio-status" class="alert shadow-sm py-2 px-4 rounded-pill d-inline-flex align-items-center mt-3 border-0" style="cursor: pointer; background: white;" onclick="toggleAudio()">
                <i class="bi bi-volume-mute-fill me-2 text-warning"></i>
                <span class="small fw-bold">คลิกเปิดเสียงแจ้งเตือน</span>
            </div>
        </div>
        <div class="text-end">
            <div class="date-badge">
                <i class="bi bi-calendar3 me-2 text-primary"></i>
                <?php echo date('d M Y'); ?>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
                <h6 class="opacity-75 mb-1 text-white">ออเดอร์ที่รอทำ (Pending)</h6>
                <h2 class="display-5 fw-bold mb-0 text-white"><?php echo $pending_count; ?> รายการ</h2>
            </div>
        </div>
    </div>

    <div class="table-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0"><i class="bi bi-list-stars text-primary me-2"></i>ออเดอร์ปัจจุบัน</h5>
            <button class="btn btn-light rounded-pill px-3 border-0 shadow-sm" onclick="location.reload()">
                <i class="bi bi-arrow-clockwise me-1"></i> รีเฟรช
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th class="border-0 ps-3">โต๊ะ</th>
                        <th class="border-0">รายการอาหาร</th>
                        <th class="border-0 text-center">เวลา</th>
                        <th class="border-0 text-center">สถานะ</th>
                        <th class="border-0 text-end pe-3">ดำเนินการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT o.id as order_id, o.table_number, o.status, o.created_at,
                            GROUP_CONCAT(CONCAT(p.name, ' <span class=\"text-primary fw-bold\">x', oi.quantity, '</span>') SEPARATOR '<br>') as order_details
                            FROM orders o
                            JOIN order_items oi ON o.id = oi.order_id
                            JOIN products p ON oi.product_id = p.id
                            WHERE o.status != 'completed' AND o.status != 'cancelled'
                            GROUP BY o.id
                            ORDER BY o.created_at DESC";
                    $result = $conn->query($sql);
                    
                    if ($result && $result->num_rows > 0):
                        while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-3">
                                <div class="table-id-box text-center">
                                    <div class="fw-bold text-primary fs-5">โต๊ะ <?php echo $row['table_number']; ?></div>
                                    <small class="text-muted">#<?php echo $row['order_id']; ?></small>
                                </div>
                            </td>
                            <td><div class="fw-medium text-dark"><?php echo $row['order_details']; ?></div></td>
                            <td class="text-center">
                                <span class="text-muted small">
                                    <i class="bi bi-clock me-1 text-primary"></i> <?php echo date('H:i', strtotime($row['created_at'])); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="status-badge status-<?php echo $row['status']; ?>">
                                    <?php 
                                        if($row['status'] == 'pending') echo 'รอยืนยัน';
                                        elseif($row['status'] == 'cooking') echo 'กำลังทำ';
                                        else echo 'เสิร์ฟแล้ว';
                                    ?>
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <?php if($row['status'] == 'pending'): ?>
                                    <a href="order_process_admin.php?action=accept&id=<?php echo $row['order_id']; ?>" class="btn btn-primary rounded-pill px-4 btn-sm shadow-sm">รับออเดอร์</a>
                                <?php elseif($row['status'] == 'cooking'): ?>
                                    <a href="order_process_admin.php?action=serve&id=<?php echo $row['order_id']; ?>" class="btn btn-success rounded-pill px-4 btn-sm shadow-sm text-white">เสิร์ฟอาหาร</a>
                                <?php else: ?>
                                    <a href="order_process_admin.php?action=complete&id=<?php echo $row['order_id']; ?>" class="btn btn-dark rounded-pill px-4 btn-sm shadow-sm">เช็คบิล</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile;
                    else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/1830/1830839.png" width="80" class="mb-3 opacity-25">
                                <h5 class="text-muted fw-bold">ตอนนี้ไม่มีออเดอร์ใหม่ครับ</h5>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let lastOrderCount = parseInt(<?php echo $pending_count; ?>);
    let audioEnabled = localStorage.getItem('audio_enabled') === 'true';

    // ฟังก์ชันพูดแจ้งเตือน พร้อมระบบตรวจสอบ Error
    function speakNotification(text) {
        if (!audioEnabled) return;

        // ล้างคิวเก่าที่ค้างอยู่ (สำคัญมาก)
        window.speechSynthesis.cancel();

        const msg = new SpeechSynthesisUtterance(text);
        msg.lang = 'th-TH';
        msg.rate = 1.0;
        msg.pitch = 1.0;

        // ดักจับถ้ามี Error
        msg.onerror = function(event) {
            console.error('SpeechSynthesisUtterance Error:', event.error);
            if(event.error === 'not-allowed') {
                alert("กรุณาคลิกที่หน้าจอหนึ่งครั้งเพื่ออนุญาตให้ระบบส่งเสียงแจ้งเตือน");
            }
        };

        window.speechSynthesis.speak(msg);
    }

    $(document).ready(function() {
        updateAudioUI();
        
        // ตรวจสอบออเดอร์ทุก 5 วินาที
        setInterval(checkNewOrders, 5000);

        // Trick: ช่วยให้ Browser ยอมรับการส่งเสียงได้ง่ายขึ้นเมื่อผู้ใช้คลิกที่ใดก็ได้ในหน้าเว็บ
        document.body.addEventListener('click', function() {
            if (audioEnabled && window.speechSynthesis.speaking === false) {
                // ทดสอบเงียบๆ เพื่อ Unlock
                const silent = new SpeechSynthesisUtterance("");
                window.speechSynthesis.speak(silent);
            }
        }, { once: true });
    });

    function updateAudioUI() {
        const statusBox = document.getElementById('audio-status');
        if (audioEnabled) {
            statusBox.innerHTML = '<i class="bi bi-volume-up-fill me-2 text-success"></i> <span class="small fw-bold">ระบบเสียง: เปิดอยู่ (พูดไทย)</span>';
            statusBox.classList.remove('text-warning');
        } else {
            statusBox.innerHTML = '<i class="bi bi-volume-mute-fill me-2 text-warning"></i> <span class="small fw-bold">คลิกที่นี่เพื่อเปิดเสียงแจ้งเตือน</span>';
        }
    }

    function toggleAudio() {
        // บังคับเปลี่ยนสถานะ
        audioEnabled = !audioEnabled;
        localStorage.setItem('audio_enabled', audioEnabled);
        updateAudioUI();

        if(audioEnabled) {
            speakNotification("เปิดระบบแจ้งเตือนเสียงพูดแล้วครับ");
        } else {
            window.speechSynthesis.cancel();
        }
    }

    function checkNewOrders() {
        $.ajax({
            url: 'check_orders.php',
            type: 'GET',
            cache: false, // ป้องกันการดึงแคชเก่า
            success: function(response) {
                try {
                    const data = typeof response === 'string' ? JSON.parse(response) : response;
                    const newCount = parseInt(data.count);

                    if (newCount > lastOrderCount) {
                        console.log("New order detected!");
                        speakNotification("มีออเดอร์เข้างับ มาทำอาหารเร็วค้าบ");
                        
                        // รอให้พูดจบสักครู่ค่อยรีโหลด (ประมาณ 3 วินาที)
                        setTimeout(() => { 
                            location.reload(); 
                        }, 3000);
                    } else {
                        // อัปเดตยอดล่าสุดเสมอเผื่อมีการลบ/เสิร์ฟออเดอร์
                        lastOrderCount = newCount;
                    }
                } catch (e) {
                    console.error("JSON Parse Error", e);
                }
            }
        });
    }
</script>
</body>
</html>