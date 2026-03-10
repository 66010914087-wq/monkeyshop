<?php
include('../condb.php');

if(isset($_POST['btn_edit'])) {
    // 1. รับค่าจากฟอร์มและป้องกัน SQL Injection
    $p_id = mysqli_real_escape_string($conn, $_POST['p_id']);
    $p_name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $p_brand = mysqli_real_escape_string($conn, $_POST['p_brand']); 
    $cat_id = mysqli_real_escape_string($conn, $_POST['cat_id']);
    $p_price = (int)$_POST['p_price'];
    $p_qty = (int)$_POST['p_qty'];
    $p_detail = mysqli_real_escape_string($conn, $_POST['p_detail']);
    $old_img = $_POST['old_img'];

    // 2. จัดการรูปภาพหลัก (p_img)
    $upload = $_FILES['p_img']['name'];
    if($upload != '') {
        $path = "../p_img/";
        $type = strrchr($_FILES['p_img']['name'], ".");
        $newname = (mt_rand()).date("Ymd_His").$type;
        $path_copy = $path.$newname;

        if(move_uploaded_file($_FILES['p_img']['tmp_name'], $path_copy)) {
            if($old_img != "") {
                @unlink("../p_img/".$old_img);
            }
        }
    } else {
        $newname = $old_img;
    }

    // 3. Update ข้อมูลสินค้าหลักลงตาราง products
    $sql = "UPDATE products SET 
            p_name = '$p_name', 
            p_brand = '$p_brand', 
            p_qty = '$p_qty',
            cat_id = '$cat_id', 
            p_price = '$p_price', 
            p_detail = '$p_detail', 
            p_img = '$newname' 
            WHERE p_id = '$p_id'";

    $result = mysqli_query($conn, $sql);

    if($result) {
        // 4. ส่วนเพิ่มเติม: จัดการรูปภาพประกอบใหม่ (img_more)
        if(!empty($_FILES['img_more']['name'][0])) {
            $files = $_FILES['img_more'];
            foreach($files['name'] as $key => $val) {
                $tmp_name = $files['tmp_name'][$key];
                $name     = $files['name'][$key];
                $error    = $files['error'][$key];

                if($error === 0) {
                    $sub_type = strrchr($name, ".");
                    $sub_newname = "sub_" . date("Ymd_His") . mt_rand(100, 999) . $sub_type;
                    $sub_path = "../p_img/" . $sub_newname;

                    if(move_uploaded_file($tmp_name, $sub_path)) {
                        // บันทึกลงตาราง product_images โดยอ้างอิง p_id เดิม
                        $sql_img = "INSERT INTO product_images (p_id, img_name) VALUES ('$p_id', '$sub_newname')";
                        mysqli_query($conn, $sql_img);
                    }
                }
            }
        }
        echo "<script>alert('แก้ไขข้อมูลและเพิ่มรูปภาพประกอบสำเร็จ! 🐒'); window.location='product_list.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด: " . mysqli_error($conn) . "'); window.history.back();</script>";
    }
}
?>