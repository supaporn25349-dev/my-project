<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }
include 'db.php';

// --- ฟังก์ชันจัดการเมนู (Add/Edit/Delete) ---
// (โค้ดส่วน Logic PHP ของคุณคงเดิมทั้งหมด)
if (isset($_POST['add_menu'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $price = $_POST['price'];
    $category = $conn->real_escape_string($_POST['category']);
    $image_name = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = time() . "_" . uniqid() . "." . $ext;
        if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image_name);
    }
    $conn->query("INSERT INTO Products (name, price, category, image) VALUES ('$name', '$price', '$category', '$image_name')");
    header("Location: admin_menu.php"); exit();
}

if (isset($_POST['edit_menu'])) {
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $price = $_POST['price'];
    $category = $conn->real_escape_string($_POST['category']);
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = time() . "_" . uniqid() . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image_name);
        $old_res = $conn->query("SELECT image FROM Products WHERE id = $id")->fetch_assoc();
        if(!empty($old_res['image']) && file_exists("uploads/".$old_res['image'])) { unlink("uploads/".$old_res['image']); }
        $conn->query("UPDATE Products SET name='$name', price='$price', category='$category', image='$image_name' WHERE id=$id");
    } else {
        $conn->query("UPDATE Products SET name='$name', price='$price', category='$category' WHERE id=$id");
    }
    header("Location: admin_menu.php"); exit();
}

if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $res = $conn->query("SELECT image FROM Products WHERE id = $id")->fetch_assoc();
    if (!empty($res['image']) && file_exists("uploads/" . $res['image'])) { unlink("uploads/" . $res['image']); }
    $conn->query("DELETE FROM Products WHERE id = $id");
    header("Location: admin_menu.php"); exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการเมนู | ครัว two หน่อ</title>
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
        .table-card { background: white; border-radius: 25px; border: none; padding: 2rem; box-shadow: 0 10px 30px rgba(163, 174, 208, 0.1); }
        
        /* Menu Specific */
        .img-menu { width: 60px; height: 60px; object-fit: cover; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .badge-cat { padding: 6px 14px; border-radius: 10px; font-size: 0.8rem; font-weight: 500; }
        .cat-food { background: #eef2ff; color: #4361ee; }
        .cat-drink { background: #fff7ed; color: #f97316; }
        .btn-action { width: 38px; height: 38px; border-radius: 12px; display: flex; align-items: center; justify-content: center; transition: 0.3s; border: none; }
        .btn-edit { background: #f0f3ff; color: #4361ee; }
        .btn-delete { background: #fff5f7; color: #ff5e7e; }
        
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); transition: 0.3s; }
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
        <a href="admin.php" class="nav-link"><i class="bi bi-grid-1x2-fill"></i> <span>รายการสั่งอาหาร</span></a>
        <a href="admin_menu.php" class="nav-link active"><i class="bi bi-egg-fried"></i> <span>จัดการเมนู</span></a>
        <a href="admin_tables.php" class="nav-link"><i class="bi bi-pip-fill"></i> <span>จัดการโต๊ะ</span></a>
        <a href="admin_summary.php" class="nav-link"><i class="bi bi-bar-chart-line-fill"></i> <span>สรุปรายรับ</span></a>
    </nav>

    <div class="mt-auto">
        <a href="logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-left"></i> <span>ออกจากระบบ</span></a>
    </div>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-1">จัดการรายการเมนู</h2>
            <p class="text-muted m-0">เพิ่ม แก้ไข หรือลบรายการอาหารของคุณ</p>
        </div>
        <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold" style="background: var(--accent-color); border:none;" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-lg me-2"></i> เพิ่มเมนูใหม่
        </button>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th class="border-0 ps-3">รูปภาพ</th>
                        <th class="border-0">ชื่อเมนู</th>
                        <th class="border-0">หมวดหมู่</th>
                        <th class="border-0">ราคา</th>
                        <th class="border-0 text-end pe-3">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM Products ORDER BY id DESC");
                    while($row = $result->fetch_assoc()): 
                        $cat_class = ($row['category'] == 'เครื่องดื่ม') ? 'cat-drink' : 'cat-food';
                    ?>
                    <tr>
                        <td class="ps-3">
                            <img src="uploads/<?php echo $row['image'] ?: 'default.png'; ?>" 
                                 class="img-menu" onerror="this.src='https://via.placeholder.com/100?text=No+Image'">
                        </td>
                        <td>
                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['name']); ?></div>
                            <small class="text-muted">#<?php echo $row['id']; ?></small>
                        </td>
                        <td>
                            <span class="badge-cat <?php echo $cat_class; ?>">
                                <?php echo $row['category']; ?>
                            </span>
                        </td>
                        <td>
                            <span class="fw-bold text-primary">฿<?php echo number_format($row['price'], 2); ?></span>
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="btn-action btn-edit" onclick='openEditModal(<?php echo json_encode($row); ?>)'>
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="admin_menu.php?delete_id=<?php echo $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('ลบเมนูนี้หรือไม่?')">
                                    <i class="bi bi-trash3-fill"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content border-0 shadow" method="POST" enctype="multipart/form-data" style="border-radius: 25px;">
            <div class="modal-body p-4">
                <h4 class="fw-bold mb-4">เพิ่มเมนูใหม่</h4>
                <div class="mb-3">
                    <label class="form-label small fw-bold">รูปภาพ</label>
                    <input type="file" name="image" class="form-control rounded-pill">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">ชื่อเมนู</label>
                    <input type="text" name="name" class="form-control" style="border-radius:12px;" required>
                </div>
                <div class="row mb-4">
                    <div class="col-6">
                        <label class="form-label small fw-bold">หมวดหมู่</label>
                        <select name="category" class="form-select" style="border-radius:12px;">
                            <option value="อาหารจานเดียว">อาหารจานเดียว</option>
                            <option value="เครื่องดื่ม">เครื่องดื่ม</option>
                            <option value="ของทานเล่น">ของทานเล่น</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">ราคา (บาท)</label>
                        <input type="number" name="price" step="0.01" class="form-control" style="border-radius:12px;" required>
                    </div>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" name="add_menu" class="btn btn-primary py-3 fw-bold rounded-pill" style="background: var(--accent-color); border:none;">บันทึกรายการ</button>
                    <button type="button" class="btn btn-light py-3 fw-bold rounded-pill" data-bs-dismiss="modal">ยกเลิก</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content border-0 shadow" method="POST" enctype="multipart/form-data" style="border-radius: 25px;">
            <div class="modal-body p-4">
                <h4 class="fw-bold mb-4">แก้ไขเมนู</h4>
                <input type="hidden" name="id" id="edit_id">
                <div class="mb-3 text-center">
                    <input type="file" name="image" class="form-control rounded-pill">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">ชื่อเมนู</label>
                    <input type="text" name="name" id="edit_name" class="form-control" style="border-radius:12px;" required>
                </div>
                <div class="row mb-4">
                    <div class="col-6">
                        <label class="form-label small fw-bold">หมวดหมู่</label>
                        <select name="category" id="edit_category" class="form-select" style="border-radius:12px;">
                            <option value="อาหารจานเดียว">อาหารจานเดียว</option>
                            <option value="เครื่องดื่ม">เครื่องดื่ม</option>
                            <option value="ของทานเล่น">ของทานเล่น</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">ราคา</label>
                        <input type="number" name="price" id="edit_price" step="0.01" class="form-control" style="border-radius:12px;" required>
                    </div>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" name="edit_menu" class="btn btn-primary py-3 fw-bold rounded-pill" style="background: var(--accent-color); border:none;">บันทึกการเปลี่ยนแปลง</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openEditModal(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_name').value = data.name;
    document.getElementById('edit_category').value = data.category;
    document.getElementById('edit_price').value = data.price;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
</body>
</html>