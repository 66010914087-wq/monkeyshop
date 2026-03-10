<?php
session_start();
include('../condb.php');

$m_id = $_GET['m_id']; // รับ ID มาจาก URL
$sql = "SELECT * FROM members WHERE m_id = $m_id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>แก้ไขข้อมูลลูกค้า</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding-top: 50px; }
        .card { background: white; padding: 30px; border-radius: 10px; width: 400px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #2ecc71; border: none; color: white; font-weight: bold; cursor: pointer; border-radius: 5px; }
    </style>
</head>
<body>
<div class="card">
    <h3>✏️ แก้ไขข้อมูลลูกค้า (ID: <?php echo $m_id; ?>)</h3>
    <form action="member_edit_save.php" method="POST">
        <input type="hidden" name="m_id" value="<?php echo $row['m_id']; ?>">
        
        <label>ชื่อ-นามสกุล:</label>
        <input type="text" name="m_name" value="<?php echo $row['m_name']; ?>" required>
        
        <label>เบอร์โทรศัพท์:</label>
        <input type="text" name="m_tel" value="<?php echo $row['m_tel']; ?>" required>
        
        <label>ที่อยู่:</label>
        <textarea name="m_address" rows="4" required><?php echo $row['m_address']; ?></textarea>
        
        <button type="submit">บันทึกข้อมูลลูกค้า ✅</button>
    </form>
    <br><a href="member_list.php" style="display:block; text-align:center; color:#999;">ยกเลิก</a>
</div>
</body>
</html>