<?php
session_start();
include('condb.php'); // เชื่อมต่อฐานข้อมูล

// 1. รับค่าที่ส่งมาจากฟอร์ม confirm.php
if (!isset($_SESSION['m_id'])) {
    die("Error: กรุณาเข้าสู่ระบบก่อนทำรายการ");
}

$m_id = $_SESSION['m_id']; 
$o_addr_send = mysqli_real_escape_string($conn, $_POST['o_addr_send']); 
$o_total = $_POST['o_total']; 
$pay_method = $_POST['pay_method']; 
$o_date = date("Y-m-d H:i:s"); 

// --- 2. ส่วนจัดการไฟล์สลิป (ปรับปรุงใหม่เพื่อแก้ปัญหา 404) ---
$o_slip = ""; 
if($pay_method == 'Transfer' && !empty($_FILES['pay_slip']['name'])) {
    $path = "slips/"; // ชื่อโฟลเดอร์ต้องมี s
    
    // ตรวจสอบว่ามีโฟลเดอร์ไหม ถ้าไม่มีให้สร้างใหม่พร้อมตั้งสิทธิ์ 0777
    if (!is_dir($path)) {
        mkdir($path, 0777, true);
    }

    $type = strrchr($_FILES['pay_slip']['name'], "."); 
    $o_slip = "slip_" . date("Ymd_His") . mt_rand(100, 999) . $type; 
    
    // ย้ายไฟล์และตรวจสอบความสำเร็จ
    if (!move_uploaded_file($_FILES['pay_slip']['tmp_name'], $path . $o_slip)) {
        // หากย้ายไม่สำเร็จ ให้แจ้งเตือนแต่ยังอนุญาตให้บันทึกออเดอร์ (หรือจะ die ก็ได้)
        echo "<script>alert('คำเตือน: ไม่สามารถอัปโหลดสลิปได้ โปรดแจ้งเจ้าหน้าที่');</script>";
    }
}

// 3. บันทึกข้อมูลลงตาราง orders
$sql_order = "INSERT INTO orders (m_id, o_date, o_status, o_total, o_addr_send, pay_method, o_slip) 
              VALUES ('$m_id', '$o_date', 'pending', '$o_total', '$o_addr_send', '$pay_method', '$o_slip')";

$result_order = mysqli_query($conn, $sql_order);

// 4. เมื่อบันทึกหัวบิลสำเร็จ
if($result_order) {
    $o_id = mysqli_insert_id($conn); 

    // 5. วนลูปสินค้าในตะกร้าเพื่อบันทึกลง order_details และ "ตัดสต็อก"
    foreach($_SESSION['cart'] as $p_id => $qty) {
        $p_id = mysqli_real_escape_string($conn, $p_id);
        $sql_p = "SELECT p_price FROM products WHERE p_id = $p_id";
        $res_p = mysqli_query($conn, $sql_p);
        $row_p = mysqli_fetch_array($res_p);
        
        $d_subtotal = $row_p['p_price'] * $qty; 

        // 5.1 บันทึกลงตาราง order_details
        $sql_detail = "INSERT INTO order_details (o_id, p_id, d_qty, d_subtotal) 
                       VALUES ('$o_id', '$p_id', '$qty', '$d_subtotal')";
        mysqli_query($conn, $sql_detail);

        // 5.2 ตัดสต็อกสินค้า
        $sql_stock = "UPDATE products SET p_qty = p_qty - $qty WHERE p_id = $p_id";
        mysqli_query($conn, $sql_stock);
    }

    // ล้างตะกร้า
    unset($_SESSION['cart']);

    echo "<script>";
    echo "alert('บันทึกการสั่งซื้อเรียบร้อยแล้ว 🐒');";
    echo "window.location='order_history.php';"; 
    echo "</script>";

} else {
    echo "<script>";
    echo "alert('เกิดข้อผิดพลาด: " . mysqli_error($conn) . "');";
    echo "window.history.back();";
    echo "</script>";
}

mysqli_close($conn);
?>