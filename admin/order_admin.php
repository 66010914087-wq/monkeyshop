<?php
session_start();
include('../condb.php');

if (!isset($_SESSION['m_level']) || $_SESSION['m_level'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// SQL ดึงข้อมูลออเดอร์พร้อมยอดรวม
$sql = "SELECT o.*, m.m_name, m.m_tel, SUM(d.d_subtotal) as total_calculated 
        FROM orders o
        LEFT JOIN members m ON o.m_id = m.m_id 
        LEFT JOIN order_details d ON o.o_id = d.o_id 
        GROUP BY o.o_id
        ORDER BY o.o_id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการออเดอร์ - Monkey Shop 🐒</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; margin: 0; display: flex; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; position: fixed; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 12px; margin: 5px 0; border-radius: 5px; }
        .main { flex: 1; padding: 30px; margin-left: 290px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #e67e22; color: white; font-weight: normal; }
        
        /* สไตล์สถานะต่างๆ */
        .status-pending { color: #e67e22; font-weight: bold; background: #fff5eb; padding: 5px 10px; border-radius: 20px; }
        .status-shipped { color: #27ae60; font-weight: bold; background: #ebf9f1; padding: 5px 10px; border-radius: 20px; }
        .status-cancelled { color: #e74c3c; font-weight: bold; background: #fdedec; padding: 5px 10px; border-radius: 20px; }
        
        .btn-status { background: #3498db; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; cursor: pointer; border: none; }
    </style>
</head>
<body>
<div class="sidebar">
    <h2>Monkey Admin 🐵</h2>
    <a href="index.php">🏠 Dashboard</a>
    <a href="product_list.php">📦 จัดการสินค้า</a>
    <a href="member_list.php">👥 จัดการลูกค้า</a>
    <a href="order_admin.php" style="background: #34495e;">🛒 รายการสั่งซื้อ</a>
    <a href="../logout.php">ออกจากระบบ</a>
</div>

<div class="main">
    <h1>🛒 รายการสั่งซื้อทั้งหมด</h1>
    <table>
        <thead>
            <tr>
                <th>เลขที่</th>
                <th>ข้อมูลลูกค้า</th>
                <th>ยอดรวมสุทธิ</th> 
                <th>วันที่สั่งซื้อ</th>
                <th>สถานะ</th>
                <th>จัดการ</th>
                <th>รายละเอียด</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_array($result)) { ?>
            <tr>
                <td>#<?php echo $row['o_id']; ?></td>
                <td><strong><?php echo $row['m_name']; ?></strong><br><small><?php echo $row['m_tel']; ?></small></td>
                <td>
                    <strong style="color:#e74c3c;">฿<?php echo number_format($row['total_calculated'], 2); ?></strong>
                </td>
                <td><?php echo date('d/m/Y H:i', strtotime($row['o_date'])); ?></td>
                
                <td>
                    <?php 
                        // แสดงสถานะตามเงื่อนไข
                        if ($row['o_status'] == 'shipped') {
                            echo '<span class="status-shipped">จัดส่งแล้ว</span>';
                        } elseif ($row['o_status'] == 'cancelled') {
                            echo '<span class="status-cancelled">ยกเลิกแล้ว</span>';
                        } else {
                            echo '<span class="status-pending">รอจัดส่ง</span>';
                        }
                    ?>
                </td>

                <td>
                    <?php 
                    // เช็คว่าถ้าไม่ใช่ 'shipped' และไม่ใช่ 'cancelled' ถึงจะโชว์ปุ่ม
                    if ($row['o_status'] != 'shipped' && $row['o_status'] != 'cancelled') { 
                    ?>
                        <button class="btn-status" 
                           onclick="let ems = prompt('กรุณากรอกเลขพัสดุ (EMS/Kerry):'); 
                                    if(ems !== null && ems !== '') { 
                                        window.location.href='order_update_status.php?id=<?php echo $row['o_id']; ?>&status=shipped&o_ems=' + ems; 
                                    } else if(ems === '') {
                                        alert('คุณต้องกรอกเลขพัสดุเพื่อแจ้งจัดส่ง');
                                    }">
                           ✅ แจ้งจัดส่ง
                        </button>
                    <?php 
                    } else { 
                        echo '<small style="color: #999;">ดำเนินการแล้ว</small>'; 
                    } 
                    ?>
                </td>
                
                <td><a href="order_detail.php?id=<?php echo $row['o_id']; ?>" style="color: #3498db; text-decoration: none;">👁️ ดูสินค้า</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>