<?php
include('../condb.php');

$m_id = $_POST['m_id'];
$m_name = mysqli_real_escape_string($conn, $_POST['m_name']);
$m_tel = mysqli_real_escape_string($conn, $_POST['m_tel']);
$m_address = mysqli_real_escape_string($conn, $_POST['m_address']);

$sql = "UPDATE members SET m_name='$m_name', m_tel='$m_tel', m_address='$m_address' WHERE m_id=$m_id";
$result = mysqli_query($conn, $sql);

if($result) {
    echo "<script>";
    echo "alert('แก้ไขข้อมูลลูกค้าสำเร็จ!');"; //
    echo "window.location='member_list.php';"; // กลับหน้าจัดการสมาชิก
    echo "</script>";
} else {
    echo "<script>alert('เกิดข้อผิดพลาด'); window.history.back();</script>";
}
?>