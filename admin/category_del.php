<?php
// 1. เชื่อมต่อฐานข้อมูล (ถอยกลับ 1 ชั้นเพื่อไปหาไฟล์ condb.php)
include('../condb.php'); 

// 2. รับค่า ID หมวดหมู่ที่ต้องการลบจาก URL (ตัวแปรที่ส่งมาจากหน้า category.php)
if(isset($_GET['id'])) {
    $cat_id = $_GET['id']; 

    // 3. คำสั่งลบข้อมูล - ใช้ชื่อตาราง categories ให้ตรงกับในฐานข้อมูลของคุณ
    $sql = "DELETE FROM categories WHERE cat_id = $cat_id"; 
    
    $result = mysqli_query($conn, $sql);

    // 4. ตรวจสอบผลลัพธ์
    if($result) {
        // ลบสำเร็จ ให้เด้งไปหน้าเดิม
        echo "<script>alert('ลบหมวดหมู่สำเร็จ'); window.location='category.php';</script>";
    } else {
        // หากลบไม่ได้ ให้แสดง Error จริงจาก MySQL เพื่อใช้วิเคราะห์ต่อ
        echo "<h3>เกิดข้อผิดพลาดในการลบ!</h3>";
        echo "สาเหตุ: " . mysqli_error($conn); 
    }
} else {
    // กรณีไม่มีการส่งค่า id มา
    echo "<script>alert('ไม่พบรหัสที่ต้องการลบ'); window.location='category.php';</script>";
}
?>