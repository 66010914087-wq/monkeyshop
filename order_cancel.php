<?php
session_start();
include('condb.php'); // เชื่อมต่อฐานข้อมูล

// 1. ตรวจสอบสิทธิ์การเข้าถึง (ต้อง Login เท่านั้น)
if (!isset($_SESSION['m_id'])) {
    header("Location: login.php");
    exit();
}

// 2. รับค่า o_id จากปุ่มที่กดมา
if(isset($_GET['o_id'])){
    $o_id = mysqli_real_escape_string($conn, $_GET['o_id']);
    $m_id = $_SESSION['m_id']; // ไอดีลูกค้าที่ Login อยู่

    /* 3. อัปเดตสถานะเป็น 'cancelled' 
       เงื่อนไขสำคัญ: 
       - ต้องเป็นออเดอร์ของลูกค้าคนนี้จริง (m_id)
       - ต้องเป็นออเดอร์ที่ยังมีสถานะเป็น 'pending' เท่านั้น
    */
    $sql = "UPDATE orders SET o_status = 'cancelled' 
            WHERE o_id = '$o_id' 
            AND m_id = '$m_id' 
            AND o_status = 'pending'";
    
    $result = mysqli_query($conn, $sql);

    if($result && mysqli_affected_rows($conn) > 0){
        // ยกเลิกสำเร็จ
        echo "<script>";
        echo "alert('ยกเลิกออเดอร์ #$o_id เรียบร้อยแล้ว');";
        echo "window.location='order_history.php';";
        echo "</script>";
    } else {
        // ยกเลิกไม่สำเร็จ (อาจเพราะสถานะเปลี่ยนไปแล้ว หรือไม่ใช่เจ้าของออเดอร์)
        echo "<script>";
        echo "alert('ไม่สามารถยกเลิกได้ เนื่องจากออเดอร์ถูกดำเนินการไปแล้ว');";
        echo "window.location='order_history.php';";
        echo "</script>";
    }
} else {
    // ถ้าไม่มีการส่งค่า o_id มาให้เด้งกลับ
    header("Location: order_history.php");
}
?>