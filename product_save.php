<?php
session_start();
include('condb.php');

// 1. รับค่าจากฟอร์มและ Session
$m_id = $_SESSION['m_id'];
$o_addr_send = mysqli_real_escape_string($conn, $_POST['o_addr_send']);
$o_total = $_POST['o_total'];
$pay_method = $_POST['pay_method']; // COD หรือ Transfer
$o_status = 1; // 1 = รอตรวจสอบ, 2 = ชำระเงินแล้ว, 3 = ส่งของแล้ว, 4 = ยกเลิก
$o_dttm = date("Y-m-d H:i:s");

// 2. จัดการรูปภาพสลิป (ถ้ามีการโอนเงิน)
$o_slip = "";
if($pay_method == 'Transfer' && !empty($_FILES['pay_slip']['name'])) {
    $path = "slips/"; // ตรวจสอบว่ามีโฟลเดอร์นี้ในโปรเจกต์
    if (!box_exists($path)) { mkdir($path, 0777, true); } // สร้างโฟลเดอร์ถ้ายังไม่มี

    $type = strrchr($_FILES['pay_slip']['name'], ".");
    $o_slip = "slip_" . date("Ymd_His") . mt_rand(100, 999) . $type;
    $path_copy = $path . $o_slip;
    move_uploaded_file($_FILES['pay_slip']['tmp_name'], $path_copy);
}

// 3. บันทึกลงตาราง order_head (ตรวจสอบชื่อคอลัมน์ใน DB ของคุณด้วย)
$sql1 = "INSERT INTO order_head (m_id, o_dttm, o_addr_send, o_total, o_status, pay_method, o_slip) 
         VALUES ('$m_id', '$o_dttm', '$o_addr_send', '$o_total', '$o_status', '$pay_method', '$o_slip')";
$query1 = mysqli_query($conn, $sql1);

// 4. ดึง ID ของคำสั่งซื้อที่เพิ่งบันทึกตะกี้
$o_id = mysqli_insert_id($conn);

// 5. บันทึกรายการสินค้าลงตาราง order_detail โดยวนลูปจากตระกร้า ($_SESSION['cart'])
if($query1) {
    foreach($_SESSION['cart'] as $p_id => $qty) {
        // ดึงราคาปัจจุบันของสินค้า
        $sql3 = "SELECT p_price FROM products WHERE p_id = $p_id";
        $query3 = mysqli_query($conn, $sql3);
        $row3 = mysqli_fetch_array($query3);
        $p_price = $row3['p_price'];
        $total_price = $p_price * $qty;

        $sql4 = "INSERT INTO order_detail (o_id, p_id, d_qty, d_subtotal) 
                 VALUES ('$o_id', '$p_id', '$qty', '$total_price')";
        mysqli_query($conn, $sql4);

        // (Option) ตัดสต็อกสินค้า
        $sql5 = "UPDATE products SET p_qty = p_qty - $qty WHERE p_id = $p_id";
        mysqli_query($conn, $sql5);
    }

    // 6. ล้างตะกร้าสินค้าเมื่อบันทึกสำเร็จ
    unset($_SESSION['cart']);

    echo "<script>alert('สั่งซื้อสินค้าสำเร็จ! ขอบคุณที่ใช้บริการ Monkey Shop 🐒'); window.location='my_orders.php';</script>";
} else {
    echo "<script>alert('เกิดข้อผิดพลาดในการบันทึกข้อมูล'); window.history.back();</script>";
}
?>