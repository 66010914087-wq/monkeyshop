<?php
include('../condb.php'); // เชื่อมต่อฐานข้อมูล

// --- 1. ส่วนของการเพิ่มแบนเนอร์ใหม่ (Add Banner) ---
if(isset($_POST['add_banner'])){
    $b_name = mysqli_real_escape_string($conn, $_POST['b_name']);
    
    // กำหนด Path สำหรับเก็บรูปภาพ (ระดับเดียวกับ index.php)
    $path = "../banner_img/";
    
    // ตรวจสอบและสร้างโฟลเดอร์อัตโนมัติหากยังไม่มี
    if (!file_exists($path)) {
        mkdir($path, 0777, true);
    }

    $date1 = date("Ymd_His");
    $numrand = (mt_rand());
    $upload = $_FILES['b_img']['name'];
    
    if($upload != '') {
        // จัดการสุ่มชื่อไฟล์เพื่อป้องกันชื่อซ้ำ
        $type = strrchr($_FILES['b_img']['name'], ".");
        $newname = "banner_" . $numrand . $date1 . $type;
        $path_copy = $path . $newname;
        
        // ย้ายไฟล์จากโฟลเดอร์ชั่วคราวไปยังโฟลเดอร์เป้าหมาย
        if(move_uploaded_file($_FILES['b_img']['tmp_name'], $path_copy)){
            // บันทึกข้อมูลลงตาราง tbl_banner
            $sql = "INSERT INTO tbl_banner (b_name, b_img) VALUES ('$b_name', '$newname')";
            $result = mysqli_query($conn, $sql);
            
            if($result){
                echo "<script>alert('เพิ่มแบนเนอร์สำเร็จ 🍌'); window.location='banner.php';</script>";
            } else {
                echo "<script>alert('เกิดข้อผิดพลาดในการบันทึกฐานข้อมูล'); window.location='banner.php';</script>";
            }
        } else {
            // หากอัปโหลดไม่สำเร็จ มักเกิดจากสิทธิ์ Folder (Permission)
            echo "<script>alert('ไม่สามารถอัปโหลดรูปภาพได้ โปรดตรวจสอบสิทธิ์โฟลเดอร์ banner_img'); window.location='banner.php';</script>";
        }
    }
}

// --- 2. ส่วนของการแก้ไขชื่อแบนเนอร์ (Update Banner) ---
if(isset($_POST['update_banner'])){
    // รับค่า id แบบ hidden และชื่อใหม่จากฟอร์มแก้ไข
    $b_id = mysqli_real_escape_string($conn, $_POST['b_id']);
    $b_name = mysqli_real_escape_string($conn, $_POST['b_name']);
    
    // อัปเดตข้อมูลตาม b_id ที่ส่งมา
    $sql = "UPDATE tbl_banner SET b_name = '$b_name' WHERE b_id = '$b_id'";
    $result = mysqli_query($conn, $sql);

    if($result){
        echo "<script>alert('แก้ไขข้อมูลเรียบร้อยแล้ว ✨'); window.location='banner.php';</script>";
    } else {
        echo "<script>alert('ไม่สามารถแก้ไขข้อมูลได้'); window.location='banner.php';</script>";
    }
}

// --- 3. ส่วนของการลบแบนเนอร์ (Delete Banner) ---
if(isset($_GET['del_id'])){
    $id = mysqli_real_escape_string($conn, $_GET['del_id']);
    $img_name = mysqli_real_escape_string($conn, $_GET['img']);
    
    // ลบไฟล์รูปภาพออกจากโฟลเดอร์ก่อน
    $file_path = "../banner_img/" . $img_name;
    if(file_exists($file_path)){
        unlink($file_path);
    }
    
    // ลบข้อมูลออกจากฐานข้อมูล
    $sql = "DELETE FROM tbl_banner WHERE b_id = '$id'";
    $result = mysqli_query($conn, $sql);
    
    if($result){
        echo "<script>window.location='banner.php';</script>";
    } else {
        echo "<script>alert('ไม่สามารถลบข้อมูลได้'); window.location='banner.php';</script>";
    }
}
?>