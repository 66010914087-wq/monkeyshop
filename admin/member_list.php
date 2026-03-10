<?php
session_start();
include('../condb.php'); 

$sql = "SELECT * FROM members ORDER BY m_id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการสมาชิก - Admin</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; margin: 0; display: flex; }
        
        /* Sidebar Menu */
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; position: fixed; }
        .sidebar h2 { font-size: 1.2rem; border-bottom: 1px solid #555; padding-bottom: 10px; margin-bottom: 20px; }
        .sidebar a { display: block; color: #bdc3c7; text-decoration: none; padding: 12px; margin: 5px 0; border-radius: 5px; transition: 0.3s; }
        .sidebar a:hover { background: #34495e; color: white; }
        .sidebar a.active { background: #3498db; color: white; }
        
        .main-content { flex: 1; margin-left: 290px; padding: 40px; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        th, td { padding: 15px; border: 1px solid #eee; text-align: left; }
        th { background: #34495e; color: white; }
        .btn-edit { color: #3498db; text-decoration: none; font-weight: bold; }
        .btn-del { color: #e74c3c; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Monkey Admin 🐵</h2>
    <a href="index.php">🏠 Dashboard</a> 
    <a href="product_list.php">📦 จัดการสินค้า</a>
    <a href="member_list.php" class="active">👥 จัดการลูกค้า</a> 
    
    </div>

<div class="main-content">
    <h1>รายชื่อสมาชิกทั้งหมด</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th> <th>ชื่อ-นามสกุล</th> <th>ระดับ</th> <th>เบอร์โทร</th> <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_array($result)) { ?>
            <tr>
                <td><?php echo $row['m_id']; ?></td>
                <td><?php echo $row['m_name']; ?></td>
                <td><?php echo $row['m_level']; ?></td>
                <td><?php echo $row['m_tel']; ?></td>
                <td>
                    <a href="member_edit.php?m_id=<?php echo $row['m_id']; ?>" class="btn-edit">✏️ แก้ไข</a> | 
                    <a href="member_del.php?m_id=<?php echo $row['m_id']; ?>" onclick="return confirm('ยืนยันการลบสมาชิกรายนี้?')" class="btn-del">🗑️ ลบ</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>