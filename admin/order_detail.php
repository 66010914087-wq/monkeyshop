<?php
session_start();
include('../condb.php');

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['m_level']) || $_SESSION['m_level'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// รับค่า ID ออเดอร์จาก URL
$o_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 1. ดึงข้อมูลออเดอร์ (รวม pay_method และ o_slip ที่เพิ่มใหม่)
$sql_order = "SELECT o.*, m.m_name, m.m_tel 
              FROM orders o
              LEFT JOIN members m ON o.m_id = m.m_id 
              WHERE o.o_id = $o_id";
$res_order = mysqli_query($conn, $sql_order);
$row_order = mysqli_fetch_array($res_order);

// 2. ดึงรายการสินค้าในออเดอร์นี้
$sql_detail = "SELECT d.*, p.p_name, p.p_img 
               FROM order_details d
               LEFT JOIN products p ON d.p_id = p.p_id 
               WHERE d.o_id = $o_id";
$res_detail = mysqli_query($conn, $sql_detail);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายละเอียดออเดอร์ #<?php echo $o_id; ?></title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 8px; max-width: 900px; margin: auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header-section { display: flex; gap: 20px; margin-bottom: 20px; }
        .address-box { background: #e8f6f3; padding: 15px; border-left: 5px solid #27ae60; flex: 2; }
        .payment-info { background: #fff8e1; padding: 15px; border-left: 5px solid #f1c40f; flex: 1; text-align: center; }
        .slip-img { width: 100%; max-width: 200px; margin-top: 10px; border: 1px solid #ddd; border-radius: 4px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border-bottom: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #f8f9fa; }
        .img-product { width: 50px; border-radius: 4px; }
        .btn-back { display: inline-block; margin-top: 20px; color: #7f8c8d; text-decoration: none; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

<div class="container">
    <h2>รายละเอียดใบสั่งซื้อ #<?php echo $o_id; ?></h2>
    
    <div class="header-section">
        <div class="address-box">
            <strong>ข้อมูลผู้รับและที่อยู่จัดส่ง:</strong><br>
            คุณ <?php echo $row_order['m_name']; ?><br>
            ที่อยู่: <?php echo $row_order['o_addr_send']; ?><br>
            โทร: <?php echo $row_order['m_tel']; ?>
        </div>

        <div class="payment-info">
            <strong>การชำระเงิน:</strong><br>
            <span><?php echo ($row_order['pay_method'] == 'Transfer') ? '📱 โอนเงิน' : '🚚 เก็บเงินปลายทาง'; ?></span>
            
            <?php if($row_order['pay_method'] == 'Transfer' && !empty($row_order['o_slip'])): ?>
                <br>
                <a href="../slips/<?php echo $row_order['o_slip']; ?>" target="_blank">
                    <img src="../slips/<?php echo $row_order['o_slip']; ?>" class="slip-img" title="คลิกเพื่อดูรูปใหญ่">
                </a>
            <?php endif; ?>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>รูป</th>
                <th>สินค้า</th>
                <th style="text-align:right">ราคา/หน่วย</th>
                <th style="text-align:center">จำนวน</th>
                <th style="text-align:right">รวม</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $grand_total = 0;
        while($row_d = mysqli_fetch_array($res_detail)) { 
            $qty = $row_d['d_qty'];
            $subtotal = $row_d['d_subtotal'];
            $price_per_unit = ($qty > 0) ? ($subtotal / $qty) : 0;
            $grand_total += $subtotal;
        ?>
        <tr>
            <td><img src="../p_img/<?php echo $row_d['p_img']; ?>" class="img-product"></td>
            <td><?php echo $row_d['p_name']; ?></td>
            <td align="right">฿<?php echo number_format($price_per_unit, 2); ?></td>
            <td align="center"><?php echo $qty; ?></td>
            <td align="right">฿<?php echo number_format($subtotal, 2); ?></td>
        </tr>
        <?php } ?>
        </tbody>
        <tfoot>
            <tr style="background: #eee; font-weight: bold;">
                <td colspan="4" align="right">ยอดรวมสุทธิ:</td>
                <td align="right">฿<?php echo number_format($grand_total, 2); ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="no-print">
        <a href="order_admin.php" class="btn-back">⬅️ กลับหน้าจัดการออเดอร์</a>
        <button onclick="window.print()" style="float:right; padding: 8px 15px; cursor:pointer; background: #34495e; color: white; border: none; border-radius: 4px;">🖨️ พิมพ์ใบแปะหน้า</button>
    </div>
</div>

</body>
</html>