<?php
session_start();
include('../condb.php');

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['m_level']) || $_SESSION['m_level'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// --- ส่วนการดึงข้อมูลตัวเลขสรุป ---
$sql_orders = "SELECT COUNT(o_id) as total FROM orders WHERE o_status = 'pending'";
$row_orders = mysqli_fetch_array(mysqli_query($conn, $sql_orders));

$sql_cancelled = "SELECT COUNT(o_id) as total FROM orders WHERE o_status = 'cancelled'";
$row_cancelled = mysqli_fetch_array(mysqli_query($conn, $sql_cancelled));

$sql_p = "SELECT COUNT(p_id) as total FROM products";
$row_p = mysqli_fetch_array(mysqli_query($conn, $sql_p));

$sql_income = "SELECT SUM(o_total) as total_income FROM orders WHERE o_status = 'shipped'";
$row_income = mysqli_fetch_array(mysqli_query($conn, $sql_income));

$sql_m = "SELECT COUNT(m_id) as total FROM members";
$row_m = mysqli_fetch_array(mysqli_query($conn, $sql_m));

// --- ส่วนยอดขาย 7 วันล่าสุด ---
$labels = []; $data = [];
for($i=6; $i>=0; $i--) { 
    $date = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('d M', strtotime($date));
    $sql_sales = "SELECT SUM(o_total) as daily_total FROM orders WHERE DATE(o_date) = '$date' AND o_status = 'shipped'";
    $row_sales = mysqli_fetch_array(mysqli_query($conn, $sql_sales));
    $data[] = $row_sales['daily_total'] ? $row_sales['daily_total'] : 0;
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Monkey Admin Dashboard 🐒</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; display: flex; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; position: fixed; }
        .sidebar a { display: block; color: #bdc3c7; text-decoration: none; padding: 12px; margin: 5px 0; border-radius: 5px; }
        .sidebar a:hover { background: #34495e; color: white; }
        .sidebar a.active { background: #34495e; color: #f1c40f; font-weight: bold; }
        .main { flex: 1; padding: 30px; margin-left: 290px; }
        .card-container { display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; margin-bottom: 30px; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        .card h3 { font-size: 16px; margin: 0; color: #7f8c8d; }
        .card p { font-size: 22px; font-weight: bold; margin: 10px 0 0 0; color: #2c3e50; }
        .content-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; }
        .box { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .recent-item { 
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px; border-bottom: 1px dashed #eee; transition: 0.2s;
            text-decoration: none; color: inherit; border-radius: 5px;
        }
        .recent-item:hover { background: #f9f9f9; transform: translateX(5px); }
        .view-all-btn { 
            display: block; text-align: center; padding: 10px; margin-top: 15px;
            background: #3498db; color: white; text-decoration: none; border-radius: 5px; font-size: 14px;
        }
        .view-all-btn:hover { background: #2980b9; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Monkey Admin 🐵</h2>
    <a href="index.php" class="active">🏠 Dashboard</a>
    <a href="product_list.php">📦 จัดการสินค้า</a>
    <a href="order_admin.php">🛒 รายการสั่งซื้อ</a>
    <a href="member_list.php">👥 จัดการสมาชิก</a>
    <a href="banner.php">🖼️ จัดการแบนเนอร์</a> 
    <hr style="border: 0.5px solid #3e4f5f; margin: 20px 0;">
    <a href="../logout.php" style="color: #e74c3c;">Logout</a>
</div>

<div class="main">
    <h1>สรุปภาพรวมร้านค้า</h1>
    <div class="card-container">
    <a href="order_admin.php?status=pending" style="text-decoration: none; color: inherit;">
        <div class="card" style="border-top: 5px solid #e67e22; cursor: pointer;">
            <h3>ออเดอร์ใหม่</h3>
            <p><?php echo $row_orders['total']; ?></p>
        </div>
    </a>

    <a href="order_admin.php?status=cancelled" style="text-decoration: none; color: inherit;">
        <div class="card" style="border-top: 5px solid #e74c3c; cursor: pointer;">
            <h3>ยกเลิกแล้ว</h3>
            <p><?php echo $row_cancelled['total']; ?></p>
        </div>
    </a>

    <a href="order_admin.php?status=shipped" style="text-decoration: none; color: inherit;">
        <div class="card" style="border-top: 5px solid #27ae60; cursor: pointer;">
            <h3>รายได้รวม</h3>
            <p>฿<?php echo number_format($row_income['total_income'], 2); ?></p>
        </div>
    </a>
    
    <a href="product_list.php" style="text-decoration: none; color: inherit;">
        <div class="card" style="border-top: 5px solid #3498db;"><h3>สินค้า</h3><p><?php echo $row_p['total']; ?></p></div>
    </a>
    <a href="member_list.php" style="text-decoration: none; color: inherit;">
        <div class="card" style="border-top: 5px solid #9b59b6;"><h3>สมาชิก</h3><p><?php echo $row_m['total']; ?></p></div>
    </a>
</div>

    <div class="content-grid">
        <div class="box">
            <h3>📈 ยอดขาย 7 วันล่าสุด</h3>
            <canvas id="salesChart" height="150"></canvas>
        </div>
        
        <div class="box">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h3>🛒 ออเดอร์ล่าสุด</h3>
                <small style="color: #999;">5 รายการล่าสุด</small>
            </div>
            
            <?php
            // ดึงออเดอร์ล่าสุด 5 รายการ
            $sql_recent = "SELECT o.o_id, o.o_status, m.m_name, o.o_total 
                           FROM orders o 
                           JOIN members m ON o.m_id = m.m_id 
                           ORDER BY o.o_id DESC LIMIT 5";
            $res_recent = mysqli_query($conn, $sql_recent);
            while($rs = mysqli_fetch_array($res_recent)) {
                $status_color = ($rs['o_status'] == 'cancelled') ? '#e74c3c' : '#2c3e50';
                $status_mark = ($rs['o_status'] == 'cancelled') ? ' [ยกเลิก]' : '';
            ?>
                <a href="order_detail.php?id=<?php echo $rs['o_id']; ?>" class="recent-item">
                    <span>
                        <strong style="color:#e67e22;">#<?php echo $rs['o_id']; ?></strong> - <?php echo $rs['m_name']; ?>
                        <small style="color: <?php echo $status_color; ?>;"><?php echo $status_mark; ?></small>
                    </span>
                    <strong style="color:#2c3e50;">฿<?php echo number_format($rs['o_total'], 2); ?></strong>
                </a>
            <?php } ?>

            <a href="order_admin.php" class="view-all-btn">ดูคำสั่งซื้อทั้งหมด →</a>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{ 
            label: 'ยอดขาย (บาท)', 
            data: <?php echo json_encode($data); ?>, 
            borderColor: '#27ae60', 
            backgroundColor: 'rgba(39, 174, 96, 0.1)',
            fill: true, 
            tension: 0.4 
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
</body>
</html>