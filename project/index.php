<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'db.php'; 

// 1. รับค่าเลขโต๊ะจาก URL หรือ Session
$table = isset($_GET['table']) ? $_GET['table'] : (isset($_SESSION['table_number']) ? $_SESSION['table_number'] : 'N/A');
$_SESSION['table_number'] = $table;

// 2. ส่วนที่เพิ่ม: อัปเดตสถานะโต๊ะในฐานข้อมูลเป็น 'Occupied' (ไม่ว่าง)
if ($table !== 'N/A') {
    $safe_table = mysqli_real_escape_string($conn, $table);
    // อัปเดตเฉพาะเมื่อสถานะปัจจุบันเป็น 'Available' เพื่อไม่ให้รบกวนสถานะ 'Cleaning'
    $update_status_sql = "UPDATE restaurant_tables SET status = 'Occupied' WHERE table_number = '$safe_table' AND status = 'Available'";
    $conn->query($update_status_sql);
}

$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เมนูอาหาร | Table <?php echo $table; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary-color: #ff4757; --secondary-color: #2ed573; --bg-light: #f1f2f6; }
        body { font-family: 'Kanit', sans-serif; background-color: var(--bg-light); color: #2f3542; }
        .hero-section { background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1000'); background-size: cover; height: 180px; border-radius: 0 0 30px 30px; display: flex; align-items: center; justify-content: center; color: white; }
        .card-product { border: none; border-radius: 20px; overflow: hidden; background: white; transition: 0.3s; }
        .category-pill { background: white; border-radius: 20px; padding: 8px 20px; margin-right: 10px; cursor: pointer; display: inline-block; transition: 0.3s; border: 1px solid #ddd; white-space: nowrap; }
        .category-pill.active { background: var(--primary-color); color: white; border-color: var(--primary-color); }
        .floating-cart { position: fixed; bottom: 30px; right: 30px; width: 70px; height: 70px; border-radius: 25px; background: var(--secondary-color); color: white; display: flex; align-items: center; justify-content: center; font-size: 28px; cursor: pointer; box-shadow: 0 10px 25px rgba(46, 213, 115, 0.4); z-index: 1000; transition: 0.3s; }
        .cart-badge { position: absolute; top: -10px; right: -10px; background: var(--primary-color); color: white; border-radius: 50%; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; font-size: 14px; border: 3px solid white; font-weight: bold; }
        .img-container { height: 160px; overflow: hidden; background: #eee; }
        .img-container img { width: 100%; height: 100%; object-fit: cover; }
        .add-success-anim { animation: bounce 0.5s ease; }
        @keyframes bounce { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.2); } }
        /* ซ่อน Scrollbar ของหมวดหมู่ */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body>

<div class="hero-section text-center">
    <div>
        <h1 class="fw-bold mb-1 text-white">ครัว two หน่อ</h1>
        <p class="mb-0 fs-5 text-white">โต๊ะที่: <span class="text-warning fw-bold"><?php echo $table; ?></span></p>
    </div>
</div>

<div class="container mt-4 mb-5">
    <div class="mb-4">
        <div class="input-group shadow-sm" style="border-radius: 15px; overflow: hidden;">
            <span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span>
            <input type="text" id="searchInput" class="form-control border-0" placeholder="ค้นหาเมนูอาหาร...">
        </div>
    </div>

    <div class="d-flex overflow-auto pb-3 mb-4 no-scrollbar">
        <span class="category-pill active" data-filter="all">ทั้งหมด</span>
        <span class="category-pill" data-filter="อาหารจานเดียว">อาหารจานเดียว</span>
        <span class="category-pill" data-filter="ของทานเล่น">ของทานเล่น</span>
        <span class="category-pill" data-filter="ขนมหวาน">ขนมหวาน</span>
        <span class="category-pill" data-filter="เครื่องดื่ม">เครื่องดื่ม</span>
    </div>

    <div class="row g-3" id="productGrid">
        <?php
        $result = $conn->query("SELECT * FROM Products ORDER BY id DESC");
        while($row = $result->fetch_assoc()): 
            $cat = !empty($row['category']) ? $row['category'] : 'ทั่วไป';
            $img_path = (!empty($row['image'])) ? "uploads/" . $row['image'] : "https://via.placeholder.com/300x200?text=No+Image";
        ?>
            <div class="col-6 col-md-4 col-lg-3 product-item" data-category="<?php echo $cat; ?>" data-name="<?php echo $row['name']; ?>">
                <div class="card card-product h-100 shadow-sm">
                    <div class="img-container">
                        <img src="<?php echo $img_path; ?>" class="card-img-top" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image';">
                    </div>
                    <div class="card-body p-3 d-flex flex-column">
                        <h6 class="fw-bold mb-1 text-truncate"><?php echo $row['name']; ?></h6>
                        <small class="text-muted d-block mb-2"><?php echo $cat; ?></small>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="fw-bold text-danger">฿<?php echo number_format($row['price'], 0); ?></span>
                            <button type="button" class="btn btn-success btn-sm rounded-circle shadow-sm btn-add-cart" 
                                    data-id="<?php echo $row['id']; ?>" data-table="<?php echo $table; ?>">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="modal fade" id="cartModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 25px;">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold"><i class="bi bi-cart3 me-2"></i>ตะกร้าสินค้า</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4"><div id="cartContent"></div></div>
        </div>
    </div>
</div>

<div class="floating-cart" id="cartBtn">
    <i class="bi bi-cart-fill"></i>
    <span class="cart-badge <?php echo ($cart_count > 0) ? '' : 'd-none'; ?>" id="cartBadgeCount"><?php echo $cart_count; ?></span>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function(){
    // ค้นหาเมนู
    $("#searchInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $(".product-item").filter(function() {
            $(this).toggle($(this).data('name').toLowerCase().indexOf(value) > -1)
        });
    });

    // กรองหมวดหมู่
    $('.category-pill').click(function(){
        $('.category-pill').removeClass('active');
        $(this).addClass('active');
        const filter = $(this).data('filter');
        if(filter === 'all'){
            $('.product-item').show();
        } else {
            $('.product-item').hide();
            $('.product-item[data-category="'+filter+'"]').show();
        }
    });

    // เพิ่มลงตะกร้า (AJAX)
    $('.btn-add-cart').on('click', function() {
        const productId = $(this).data('id');
        const tableNumber = $(this).data('table');
        const btn = $(this);
        btn.prop('disabled', true);
        $.ajax({
            url: 'order_process.php',
            type: 'POST',
            data: { add_to_cart: true, product_id: productId, table_number: tableNumber, is_ajax: 1 },
            dataType: 'json',
            success: function(response) {
                if(response.status === 'success') {
                    $('#cartBadgeCount').text(response.new_count).removeClass('d-none');
                    $('#cartBtn').addClass('add-success-anim');
                    setTimeout(() => $('#cartBtn').removeClass('add-success-anim'), 500);
                }
                btn.prop('disabled', false);
            },
            error: function() { alert('ไม่สามารถเพิ่มรายการได้'); btn.prop('disabled', false); }
        });
    });

    // เปิดตะกร้า
    $('#cartBtn').on('click', function() {
        $('#cartModal').modal('show');
        $('#cartContent').load('cart_view.php'); 
    });
});
</script>
</body>
</html>