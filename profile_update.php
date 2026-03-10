<?php
session_start();
include('condb.php');

$m_id = $_SESSION['m_id'];
$m_name = mysqli_real_escape_string($conn, $_POST['m_name']);
$m_tel = mysqli_real_escape_string($conn, $_POST['m_tel']);
$m_address = mysqli_real_escape_string($conn, $_POST['m_address']);

$sql = "UPDATE members SET m_name='$m_name', m_tel='$m_tel', m_address='$m_address' WHERE m_id=$m_id";
$result = mysqli_query($conn, $sql);

if($result) {
    $_SESSION['m_name'] = $m_name; // อัปเดตชื่อใน Session ให้เป็นชื่อใหม่ทันที
    echo "<script>";
    echo "alert('แก้ไขข้อมูลเรียบร้อย!');";
    echo "window.location='index.php';"; // แก้ไขจุดนี้เพื่อให้กลับหน้าแรกอัตโนมัติ
    echo "</script>";
} else {
    echo "<script>";
    echo "alert('เกิดข้อผิดพลาด!');";
    echo "window.history.back();";
    echo "</script>";
}
?>