<?php 
include('../condb.php'); 

// 1. รับค่า id ที่ส่งมาจากหน้า banner.php
$id = $_GET['id'];

// 2. ดึงข้อมูลเดิมจากฐานข้อมูลมาแสดงในฟอร์ม
$query = "SELECT * FROM tbl_banner WHERE b_id = $id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_array($result);

// กรณีไม่พบข้อมูลให้เด้งกลับ
if (!$row) {
    echo "<script>alert('ไม่พบข้อมูลแบนเนอร์'); window.location='banner.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขแบนเนอร์ - Monkey Shop 🐒</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Kanit', sans-serif; 
            background: #fffcf0; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            min-height: 100vh; 
            margin: 0; 
        }
        .edit-card { 
            background: white; 
            width: 100%; 
            max-width: 500px; 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(241, 196, 15, 0.1); 
            border: 1px solid #ffeaa7; 
            text-align: center; 
        }
        h3 { color: #f39c12; margin-bottom: 25px; font-weight: 400; }
        .banner-preview { 
            width: 100%; 
            border-radius: 10px; 
            margin-bottom: 25px; 
            border: 1px solid #eee; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .form-group { text-align: left; margin-bottom: 20px; }
        label { display: block; font-size: 14px; color: #666; margin-bottom: 8px; }
        input[type=text] { 
            width: 100%; 
            padding: 12px 15px; 
            border: 1px solid #ddd; 
            border-radius: 10px; 
            outline: none; 
            transition: 0.3s; 
            box-sizing: border-box; 
            font-size: 16px;
        }
        input[type=text]:focus { 
            border-color: #f1c40f; 
            box-shadow: 0 0 0 3px rgba(241, 196, 15, 0.1); 
        }
        .btn-save { 
            width: 100%; 
            padding: 14px; 
            background: #f1c40f; 
            color: white; 
            border: none; 
            border-radius: 10px; 
            font-weight: bold; 
            cursor: pointer; 
            font-size: 16px;
            transition: 0.3s; 
        }
        .btn-save:hover { 
            background: #d4ac0d; 
            transform: translateY(-2px); 
        }
        .btn-cancel { 
            display: block; 
            margin-top: 20px; 
            color: #999; 
            text-decoration: none; 
            font-size: 14px; 
        }
        .btn-cancel:hover { color: #666; }
    </style>
</head>
<body>

<div class="edit-card">
    <h3>📝 แก้ไขข้อมูลแบนเนอร์</h3>
    
    <img src="../banner_img/<?php echo $row['b_img']; ?>" class="banner-preview" alt="Banner Preview">
    
    <form action="banner_db.php" method="POST">
        <input type="hidden" name="b_id" value="<?php echo $row['b_id']; ?>">
        
        <div class="form-group">
            <label>ชื่อแบนเนอร์ / ข้อความแสดงผล:</label>
            <input type="text" name="b_name" value="<?php echo $row['b_name']; ?>" required placeholder="กรอกชื่อแบนเนอร์ใหม่...">
        </div>
        
        <button type="submit" name="update_banner" class="btn-save">บันทึกการแก้ไข 🍌</button>
    </form>
    
    <a href="banner.php" class="btn-cancel">ยกเลิกและกลับไปหน้าเดิม</a>
</div>

</body>
</html>