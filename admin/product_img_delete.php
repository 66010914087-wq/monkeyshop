// product_img_delete.php
<?php
include('../condb.php');
$img_id = (int)$_GET['img_id'];
$p_id = (int)$_GET['p_id'];
$name = mysqli_real_escape_string($conn, $_GET['name']);

// ลบไฟล์ในเครื่อง
@unlink("../p_img/".$name);

// ลบข้อมูลในฐานข้อมูล
$sql = "DELETE FROM product_images WHERE img_id = $img_id";
mysqli_query($conn, $sql);

header("Location: product_edit.php?id=$p_id");
?>