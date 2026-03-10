<?php
include('../condb.php');

// 1. รับค่าจากฟอร์ม (ตรวจสอบชื่อ name ใน input หน้าฟอร์มด้วยว่าใช้ชื่ออะไร)
$cat_name = $_POST['cat_name']; 

if ($cat_name != "") {
    // 2. บันทึกข้อมูลโดยใช้ชื่อคอลัมน์ cat_name ตามฐานข้อมูล
    $sql = "INSERT INTO categories (cat_name) VALUES ('$cat_name')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('เพิ่มหมวดหมู่สำเร็จ'); window.location='category.php';</script>";
    } else {
        // แสดงข้อความ Error จริงจาก MySQL เพื่อความชัดเจน
        echo "Error: " . mysqli_error($conn); 
    }
} else {
    echo "<script>alert('กรุณากรอกชื่อหมวดหมู่'); window.history.back();</script>";
}
?>