<?php 
include('../condb.php'); 
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>จัดการแบนเนอร์ - Monkey Shop 🐒</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background: #fffcf0; padding: 20px; margin: 0; }
        .admin-card { background: white; max-width: 1000px; margin: 20px auto; padding: 30px; border-radius: 15px; border: 1px solid #f1c40f; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        h3 { color: #f39c12; margin-top: 0; display: flex; align-items: center; gap: 10px; }
        
        /* Form Styling */
        .upload-section { background: #fdfdfd; padding: 20px; border-radius: 10px; border: 1px dashed #f1c40f; margin-bottom: 30px; }
        label { display: block; margin-bottom: 5px; color: #666; font-size: 14px; }
        input[type=text], input[type=file] { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn-add { background: #27ae60; color: white; border: none; padding: 12px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; width: 100%; transition: 0.3s; }
        .btn-add:hover { background: #219150; }

        /* Table Styling */
        table { width: 100%; border-collapse: collapse; background: white; }
        th { background: #fdf2d0; padding: 15px; border-bottom: 2px solid #f1c40f; color: #856404; }
        td { padding: 15px; border-bottom: 1px solid #eee; text-align: center; vertical-align: middle; }
        
        /* Action Buttons */
        .action-btns { display: flex; gap: 8px; justify-content: center; }
        .btn-edit { background: #f39c12; color: white; text-decoration: none; padding: 8px 12px; border-radius: 6px; font-size: 13px; transition: 0.3s; }
        .btn-edit:hover { background: #d35400; }
        .btn-del { background: #fff; color: #e74c3c; text-decoration: none; border: 1px solid #e74c3c; padding: 7px 11px; border-radius: 6px; font-size: 13px; transition: 0.3s; }
        .btn-del:hover { background: #e74c3c; color: white; }
        
        .banner-img-preview { width: 180px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="admin-card">
    <h3>➕ เพิ่มแบนเนอร์ใหม่</h3>
    <div class="upload-section">
        <form action="banner_db.php" method="post" enctype="multipart/form-data">
            <label>ชื่อแบนเนอร์ / ข้อความประชาสัมพันธ์:</label>
            <input type="text" name="b_name" placeholder="ระบุชื่อเพื่อบันทึกความจำ..." required>
            
            <label>เลือกไฟล์รูปภาพ (ขนาดแนะนำ 1200 x 400 px):</label>
            <input type="file" name="b_img" accept="image/*" required>
            
            <button type="submit" name="add_banner" class="btn-add">💾 บันทึกรูปภาพแบนเนอร์</button>
        </form>
    </div>

    <hr style="margin: 40px 0; border: 0; border-top: 1px solid #eee;">

    <h3>🖼️ รายการแบนเนอร์ที่แสดงหน้าเว็บ</h3>
    <table>
        <thead>
            <tr>
                <th width="10%">ID</th>
                <th width="30%">ตัวอย่างรูป</th>
                <th width="35%">ชื่อแบนเนอร์</th>
                <th width="25%">จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $query = "SELECT * FROM tbl_banner ORDER BY b_id DESC";
            $result = mysqli_query($conn, $query);
            while($row = mysqli_fetch_array($result)) { 
            ?>
            <tr>
                <td><?php echo $row['b_id']; ?></td>
                <td>
                    <img src="../banner_img/<?php echo $row['b_img']; ?>" class="banner-img-preview">
                </td>
                <td style="text-align: left;"><?php echo $row['b_name']; ?></td>
                <td>
                    <div class="action-btns">
                        <a href="banner_edit.php?id=<?php echo $row['b_id']; ?>" class="btn-edit">
                            📝 แก้ไขชื่อ
                        </a>
                        <a href="banner_db.php?del_id=<?php echo $row['b_id']; ?>&img=<?php echo $row['b_img']; ?>" 
                           class="btn-del" onclick="return confirm('คุณต้องการลบแบนเนอร์นี้ใช่หรือไม่?')">
                            🗑️ ลบ
                        </a>
                    </div>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    
    <div style="margin-top: 30px; text-align: center;">
        <a href="index.php" style="color: #999; text-decoration: none; font-size: 14px;">← กลับไปยัง Dashboard</a>
    </div>
</div>

</body>
</html>