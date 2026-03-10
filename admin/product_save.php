<?php
session_start();
include('../condb.php'); // เชื่อมต่อฐานข้อมูล

// ตรวจสอบว่ามีการกดปุ่มบันทึกมาจากหน้า product_add.php หรือไม่
if (isset($_POST['save_product'])) {

    // 1. รับค่าจากฟอร์มและป้องกัน SQL Injection
    $p_name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $cat_id = mysqli_real_escape_string($conn, $_POST['cat_id']);
    $p_brand = mysqli_real_escape_string($conn, $_POST['p_brand']);
    $p_price = mysqli_real_escape_string($conn, $_POST['p_price']);
    $p_qty = mysqli_real_escape_string($conn, $_POST['p_qty']);
    $p_detail = mysqli_real_escape_string($conn, $_POST['p_detail']);

    // 2. จัดการอัปโหลดรูปภาพหลัก (p_img)
    $p_img = ""; 
    if (!empty($_FILES['p_img']['name'])) {
        $path = "../p_img/"; // ระบุโฟลเดอร์เก็บรูปสินค้า
        
        // ตรวจสอบและสร้างโฟลเดอร์หากยังไม่มี
        if (!is_dir($path)) { 
            mkdir($path, 0777, true); 
        }

        // สุ่มชื่อไฟล์ใหม่เพื่อป้องกันชื่อซ้ำ
        $type = strtolower(pathinfo($_FILES['p_img']['name'], PATHINFO_EXTENSION));
        $p_img = "main_" . date("Ymd_His") . mt_rand(100, 999) . "." . $type;
        $path_copy = $path . $p_img;

        // ย้ายไฟล์ไปยังโฟลเดอร์ p_img
        if (!move_uploaded_file($_FILES['p_img']['tmp_name'], $path_copy)) {
            echo "<script>alert('คำเตือน: อัปโหลดรูปภาพหลักไม่สำเร็จ โปรดเช็ค Permission โฟลเดอร์');</script>";
        }
    }

    // 3. บันทึกข้อมูลลงตาราง products
    // **หมายเหตุ: ตัดคอลัมน์ p_dttm ออกเพื่อให้ตรงกับ DB ของคุณ
    $sql = "INSERT INTO products (p_name, cat_id, p_brand, p_detail, p_price, p_qty, p_img) 
            VALUES ('$p_name', '$cat_id', '$p_brand', '$p_detail', '$p_price', '$p_qty', '$p_img')";
    
    $result = mysqli_query($conn, $sql);

    // 4. ตรวจสอบผลการบันทึก
    if ($result) {
        // ดึง ID ของสินค้าที่เพิ่งเพิ่ม (เผื่อใช้บันทึกรูปภาพประกอบเพิ่มเติม)
        $last_id = mysqli_insert_id($conn);

        // (Option) หากมีการส่งรูปภาพประกอบเพิ่มเติม (img_more)
        if (!empty($_FILES['img_more']['name'][0])) {
            foreach ($_FILES['img_more']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['img_more']['error'][$key] == 0) {
                    $more_type = strtolower(pathinfo($_FILES['img_more']['name'][$key], PATHINFO_EXTENSION));
                    $more_name = "more_" . date("Ymd_His") . mt_rand(1000, 9999) . "." . $more_type;
                    
                    if (move_uploaded_file($tmp_name, "../p_img/" . $more_name)) {
                        // บันทึกลงตาราง product_images (ถ้ามี)
                        $sql_img = "INSERT INTO product_images (p_id, img_name) VALUES ('$last_id', '$more_name')";
                        mysqli_query($conn, $sql_img);
                    }
                }
            }
        }

        echo "<script>";
        echo "alert('เพิ่มสินค้าสำเร็จแล้ว 🍌');";
        echo "window.location='product_list.php';"; 
        echo "</script>";
    } else {
        // แสดงข้อความ Error หากบันทึกไม่ได้
        echo "Error SQL: " . mysqli_error($conn);
        echo "<br><br><button onclick='history.back()'>กลับไปแก้ไข</button>";
    }
}

mysqli_close($conn);
?>