<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'db.php';

// ตรวจสอบว่ามีของในตะกร้าไหม
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo '<div class="text-center py-5">
            <i class="bi bi-cart-x text-muted" style="font-size: 3rem;"></i>
            <p class="mt-3 text-muted">ยังไม่มีรายการอาหารในตะกร้า</p>
          </div>';
    exit;
}

$table = isset($_SESSION['table_number']) ? $_SESSION['table_number'] : 'N/A';
?>

<div class="table-responsive">
    <table class="table align-middle">
        <thead>
            <tr class="text-muted" style="font-size: 0.9rem;">
                <th>รายการ</th>
                <th class="text-center">จำนวน</th>
                <th class="text-end">ราคา</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total = 0;
            foreach ($_SESSION['cart'] as $id => $qty): 
                $id = intval($id);
                $res = $conn->query("SELECT * FROM Products WHERE id = $id");
                if ($row = $res->fetch_assoc()):
                    $subtotal = $row['price'] * $qty;
                    $total += $subtotal;
            ?>
            <tr>
                <td>
                    <div class="fw-bold"><?php echo htmlspecialchars($row['name']); ?></div>
                    <small class="text-muted">฿<?php echo number_format($row['price'], 0); ?></small>
                </td>
                <td class="text-center">
                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                        x <?php echo $qty; ?>
                    </span>
                </td>
                <td class="text-end fw-bold">฿<?php echo number_format($subtotal, 0); ?></td>
            </tr>
            <?php endif; endforeach; ?>
        </tbody>
    </table>
</div>

<div class="border-top pt-3 mt-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="text-muted">ราคารวมทั้งสิ้น</span>
        <span class="fs-4 fw-bold text-danger">฿<?php echo number_format($total, 0); ?></span>
    </div>
    
    <div class="row g-2">
        <div class="col-12">
            <form action="confirm_order.php" method="POST">
                <input type="hidden" name="total_price" value="<?php echo $total; ?>">
                <button type="submit" class="btn btn-success w-100 py-3 rounded-pill fw-bold shadow-sm">
                    <i class="bi bi-check2-circle me-2"></i>ยืนยันสั่งอาหาร (โต๊ะ <?php echo $table; ?>)
                </button>
            </form>
        </div>
        <div class="col-12 text-center mt-2">
            <a href="clear_cart.php" class="text-decoration-none text-muted small" onclick="return confirm('ล้างตะกร้าทั้งหมด?')">ล้างตะกร้าสินค้า</a>
        </div>
    </div>
</div>