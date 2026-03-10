<?php
session_start();
include('condb.php');

// 1. ตรวจสอบสถานะการล็อกอิน
if (!isset($_SESSION['m_id'])) {
    echo "<script>alert('กรุณาเข้าสู่ระบบก่อนสั่งซื้อครับ'); window.location='login.php';</script>";
    exit();
}

// 2. ตรวจสอบสินค้าในตะกร้า
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ยืนยันการสั่งซื้อ - Monkey Shop 🐒</title>
    <style>
        body { font-family: 'Kanit', sans-serif; background: #f4f4f4; padding: 20px; color: #333; }
        .confirm-box { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        th { background: #f8f9fa; padding: 12px; border-bottom: 2px solid #eee; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .total-row { font-size: 1.3rem; font-weight: bold; color: #e74c3c; background: #fff5f5; }
        .payment-section { background: #fafafa; padding: 20px; border-radius: 10px; margin-top: 25px; border: 1px solid #ececec; }
        .pay-option { display: block; background: white; padding: 15px; border: 2px solid #eee; border-radius: 10px; margin-bottom: 10px; cursor: pointer; }
        #qr_code_container { text-align: center; display: none; margin-top: 20px; padding: 25px; border: 2px dashed #f1c40f; border-radius: 12px; background: #fff; }
        .qr-img { width: 220px; border: 8px solid white; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: 15px 0; }
        .btn-save { background: #27ae60; color: white; border: none; padding: 18px; font-size: 1.2rem; font-weight: bold; cursor: pointer; width: 100%; border-radius: 10px; margin-top: 25px; }
        textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
    </style>
</head>
<body>

<div class="confirm-box">
    <h2>สรุปรายการสั่งซื้อ 🍌</h2>
    
    <form action="save_order.php" method="POST" enctype="multipart/form-data">
        
        <table>
            <tr>
                <th>สินค้า</th>
                <th style="text-align:right">ราคา/ชิ้น</th>
                <th style="text-align:center">จำนวน</th>
                <th style="text-align:right">รวม</th>
            </tr>
            <?php
            $total = 0;
            foreach($_SESSION['cart'] as $p_id => $qty) {
                $p_id = mysqli_real_escape_string($conn, $p_id);
                $sql = "SELECT * FROM products WHERE p_id = $p_id";
                $query = mysqli_query($conn, $sql);
                $row = mysqli_fetch_array($query);
                $sum = $row['p_price'] * $qty;
                $total += $sum;
                echo "<tr>
                        <td>{$row['p_name']}</td>
                        <td align='right'>".number_format($row['p_price'], 2)."</td>
                        <td align='center'>$qty</td>
                        <td align='right'>".number_format($sum, 2)."</td>
                      </tr>";
            }
            ?>
            <tr class="total-row">
                <td colspan="3" align="right">ยอดชำระทั้งสิ้น:</td>
                <td align="right"><?php echo number_format($total, 2); ?> ฿</td>
            </tr>
        </table>

        <?php
        $m_id = $_SESSION['m_id'];
        $row_m = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM members WHERE m_id = $m_id"));
        ?>

        <h3>📍 สถานที่จัดส่งสินค้า</h3>
        <p>ชื่อผู้รับ: <strong><?php echo $row_m['m_name']; ?></strong> | โทร: <?php echo $row_m['m_tel']; ?></p>
        <textarea name="o_addr_send" rows="3" required><?php echo $row_m['m_address']; ?></textarea>

        <div class="payment-section">
            <h3>💳 ช่องทางการชำระเงิน</h3>
            <label class="pay-option">
                <input type="radio" name="pay_method" value="COD" checked onclick="toggleQR(false)"> 
                <span>🚚 ชำระเงินปลายทาง (COD)</span>
            </label>
            <label class="pay-option">
                <input type="radio" name="pay_method" value="Transfer" onclick="toggleQR(true)"> 
                <span>📱 โอนเงิน / สแกนจ่าย (PromptPay)</span>
            </label>

            <div id="qr_code_container">
                <p style="font-weight: bold; color: #2c3e50;">สแกนผ่านแอปธนาคารเพื่อโอนเงิน</p>
                <img src="p_img/my_qr.jpg" alt="QR Code" class="qr-img">
                
                <p>ยอดที่ต้องโอน: <span style="color: #e74c3c; font-weight: bold;"><?php echo number_format($total, 2); ?> ฿</span></p>
                
                <div style="text-align: left; margin-top: 15px; background: #fff; padding: 15px; border: 1px solid #ddd; border-radius: 8px;">
                    <label style="font-weight: bold; display: block; margin-bottom: 10px;">📸 แนบหลักฐานการโอน (Slip):</label>
                    <input type="file" name="pay_slip" id="pay_slip" accept="image/*">
                </div>
            </div>
        </div>
        
        <input type="hidden" name="o_total" value="<?php echo $total; ?>">
        <button type="submit" class="btn-save" onclick="return confirm('ยืนยันข้อมูลถูกต้องแล้วใช่หรือไม่?')">ยืนยันการสั่งซื้อ ✅</button>
    </form>
</div>

<script>
    function toggleQR(show) {
        const qrBox = document.getElementById('qr_code_container');
        const slipInput = document.getElementById('pay_slip');
        if (show) {
            qrBox.style.display = 'block';
            slipInput.required = true; 
        } else {
            qrBox.style.display = 'none'; 
            slipInput.required = false;
        }
    }
</script>

</body>
</html>