<?php
include('../condb.php');

// ตรวจสอบว่ามีค่าส่งมาจริงไหม
if(isset($_POST['cat_id']) && isset($_POST['cat_name'])) {
    
    $cat_id = (int)$_POST['cat_id']; // บังคับให้เป็นตัวเลข
    $cat_name = mysqli_real_escape_string($conn, $_POST['cat_name']);

    // ตรวจสอบว่า cat_id ไม่เป็น 0 หรือว่าง
    if($cat_id > 0) {
        $sql = "UPDATE categories SET cat_name = '$cat_name' WHERE cat_id = $cat_id";
        $result = mysqli_query($conn, $sql);

        if($result) {
            echo "<script>alert('แก้ไขสำเร็จ'); window.location='category.php';</script>";
        } else {
            echo "Error SQL: " . mysqli_error($conn);
        }
    } else {
        echo "Error: ID ไม่ถูกต้อง";
    }
} else {
    echo "Error: ข้อมูลส่งมาไม่ครบ";
}
?>
