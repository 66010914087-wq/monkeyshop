<?php
session_start();
include('../condb.php');

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['m_level']) || $_SESSION['m_level'] != 'admin') { exit(); }

if(isset($_GET['id']) && isset($_GET['status'])) {
    $o_id = mysqli_real_escape_string($conn, $_GET['id']);
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    
    // --- ส่วนที่เพิ่มใหม่: รับค่าเลขพัสดุจาก URL ---
    $o_ems = isset($_GET['o_ems']) ? mysqli_real_escape_string($conn, $_GET['o_ems']) : '';

    // อัปเดตค่า o_status และ o_ems ในตาราง orders
    $sql = "UPDATE orders SET o_status = '$status', o_ems = '$o_ems' WHERE o_id = '$o_id'";
    $result = mysqli_query($conn, $sql);

    if($result) {
        // --- ส่วนที่เพิ่มใหม่: ถ้าสถานะเป็น 'cancelled' ให้คืนสต็อกสินค้าอัตโนมัติ ---
        if($status == 'cancelled') {
            $sql_items = "SELECT p_id, d_qty FROM order_details WHERE o_id = '$o_id'";
            $res_items = mysqli_query($conn, $sql_items);
            while($item = mysqli_fetch_array($res_items)) {
                $p_id = $item['p_id']; 
                $qty = $item['d_qty'];
                // บวกจำนวนสินค้ากลับเข้าไปในสต็อก
                mysqli_query($conn, "UPDATE products SET p_qty = p_qty + $qty WHERE p_id = '$p_id'");
            }
        }

        echo "<script>alert('อัปเดตสถานะออเดอร์ #$o_id เรียบร้อย'); window.location='order_admin.php';</script>";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>