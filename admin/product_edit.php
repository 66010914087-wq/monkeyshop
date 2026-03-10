<?php
session_start();
include('../condb.php');

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['m_level']) || $_SESSION['m_level'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// 1. รับค่า ID สินค้า
$p_id = mysqli_real_escape_string($conn, $_GET['id']);

// 2. ดึงข้อมูลสินค้าหลัก
$sql = "SELECT * FROM products WHERE p_id = '$p_id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);

if(!$row) { header("Location: product_list.php"); exit; }

// 3. ดึงรูปภาพประกอบเพิ่มเติม (รูปภาพรอง)
$sql_img_more = "SELECT * FROM product_images WHERE p_id = '$p_id'";
$res_img_more = mysqli_query($conn, $sql_img_more);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขสินค้า - Monkey Shop 🐒</title>
    <style>
        body { font-family: 'Kanit', sans-serif; background: #f4f7f6; margin: 0; display: flex; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 12px; margin: 5px 0; border-radius: 5px; }
        .sidebar a:hover { background: #34495e; }
        .main { flex: 1; padding: 30px; }
        .form-card { background: white; padding: 30px; border-radius: 10px; max-width: 700px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-save { background: #f39c12; color: white; border: none; padding: 12px; width: 100%; cursor: pointer; font-size: 16px; border-radius: 5px; margin-top: 10px; }
        .btn-save:hover { background: #e67e22; }
        label { font-weight: bold; color: #34495e; display: block; margin-top: 15px; }

        /* สไตล์สำหรับการจัดการรูปภาพ */
        .img-container { display: flex; flex-wrap: wrap; gap: 15px; margin-top: 10px; }
        .img-item { position: relative; border: 1px solid #eee; padding: 5px; border-radius: 8px; background: #fff; }
        .img-item img { width: 120px; height: 120px; object-fit: cover; border-radius: 5px; display: block; }
        .btn-del-sub { 
            position: absolute; top: -10px; right: -10px; 
            background: #ff9800; color: white; border-radius: 50%; 
            width: 25px; height: 25px; text-align: center; line-height: 25px; 
            text-decoration: none; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .main-img-label { color: #888; font-size: 0.85rem; margin-bottom: 5px; }
        .hint { font-size: 0.8rem; color: #888; font-weight: normal; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Monkey Admin 🐵</h2>
    <hr>
    <a href="index.php">🏠 Dashboard</a>
    <a href="product_list.php">📦 กลับหน้าจัดการสินค้า</a>
</div>

<div class="main">
    <h1>แก้ไขข้อมูลสินค้า</h1>
    
    <div class="form-card">
        <form action="product_edit_db.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="p_id" value="<?php echo $row['p_id']; ?>">
            <input type="hidden" name="old_img" value="<?php echo $row['p_img']; ?>">

            <label>ชื่อสินค้า:</label>
            <input type="text" name="p_name" value="<?php echo $row['p_name']; ?>" required>

            <label>หมวดหมู่สินค้า:</label>
            <select name="cat_id" required>
                <?php
                $q_cat = mysqli_query($conn, "SELECT * FROM categories");
                while($row_cat = mysqli_fetch_array($q_cat)) {
                    $selected = ($row_cat['cat_id'] == $row['cat_id']) ? "selected" : "";
                    echo "<option value='".$row_cat['cat_id']."' $selected>".$row_cat['cat_name']."</option>";
                }
                ?>
            </select>

            <label>ยี่ห้อ/แบรนด์สินค้า:</label>
            <input type="text" name="p_brand" list="brand_list" value="<?php echo $row['p_brand']; ?>" required>
            <datalist id="brand_list">
                <?php
                $q_brand = mysqli_query($conn, "SELECT DISTINCT p_brand FROM products WHERE p_brand != ''");
                while($row_brand = mysqli_fetch_array($q_brand)) {
                    echo "<option value='".$row_brand['p_brand']."'>";
                }
                ?>
            </datalist>

            <div style="display: flex; gap: 20px;">
                <div style="flex: 1;">
                    <label>ราคา (บาท):</label>
                    <input type="number" name="p_price" value="<?php echo $row['p_price']; ?>" required>
                </div>
                <div style="flex: 1;">
                    <label>สต็อก (คงเหลือ):</label>
                    <input type="number" name="p_qty" value="<?php echo $row['p_qty']; ?>" required min="0">
                </div>
            </div>

            <label>รายละเอียดสินค้า:</label>
            <textarea name="p_detail" rows="5"><?php echo $row['p_detail']; ?></textarea>

            <hr style="border:0; border-top:1px solid #eee; margin:25px 0;">

            <label>🖼️ รูปภาพหลักปัจจุบัน:</label>
            <div class="img-container" style="margin-bottom:15px;">
                <div class="img-item" style="border-color: #f39c12;">
                    <img src="../p_img/<?php echo $row['p_img']; ?>">
                    <div style="text-align:center; font-size:10px; color:#f39c12;">MAIN</div>
                </div>
            </div>
            <label class="hint">เปลี่ยนรูปหลัก (เว้นว่างไว้หากไม่เปลี่ยน):</label>
            <input type="file" name="p_img" accept="image/*">

            <label style="margin-top:25px;">📸 รูปภาพประกอบอื่นๆ:</label>
            <div class="img-container">
                <?php 
                if(mysqli_num_rows($res_img_more) > 0) {
                    while($img_sub = mysqli_fetch_array($res_img_more)) { 
                ?>
                    <div class="img-item">
                        <img src="../p_img/<?php echo $img_sub['img_name']; ?>">
                        <a href="product_img_delete.php?img_id=<?php echo $img_sub['img_id']; ?>&p_id=<?php echo $p_id; ?>&name=<?php echo $img_sub['img_name']; ?>" 
                           class="btn-del-sub" onclick="return confirm('ลบรูปภาพประกอบนี้ใช่ไหม?')">×</a>
                    </div>
                <?php 
                    } 
                } else { echo "<span style='color:#ccc; font-size:14px;'>ยังไม่มีรูปภาพประกอบ</span>"; }
                ?>
            </div>
            
            <label class="hint" style="margin-top:15px;">➕ เพิ่มรูปภาพประกอบใหม่ (เลือกได้หลายรูป):</label>
            <input type="file" name="img_more[]" accept="image/*" multiple>

            <button type="submit" name="btn_edit" class="btn-save">บันทึกการแก้ไขทั้งหมด 🍌</button>
        </form>
    </div>
</div>

</body>
</html>