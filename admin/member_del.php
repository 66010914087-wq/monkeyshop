<?php
include('../condb.php');

$m_id = $_GET['m_id'];

// คำสั่ง SQL สำหรับลบ
$sql = "DELETE FROM members WHERE m_id = $m_id";
$result = mysqli_query($conn, $sql);

if($result) {
    echo "<script>";
    echo "alert('ลบข้อมูลสมาชิกเรียบร้อยแล้ว');";
    echo "window.location='member_list.php';"; // เด้งกลับมาหน้ารายชื่อ
    echo "</script>";
} else {
    echo "<script>";
    echo "alert('ไม่สามารถลบข้อมูลได้เนื่องจากมีข้อมูลเชื่อมโยงอยู่');";
    echo "window.location='member_list.php';";
    echo "</script>";
}
?>