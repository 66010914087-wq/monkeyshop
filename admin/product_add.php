<?php
session_start();
include('../condb.php');

// ตรวจสอบสิทธิ์ Admin
if ($_SESSION['m_level'] != 'admin') { 
    header("Location: ../login.php"); 
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มสินค้า - Monkey Shop 🐒</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .form-box { background: white; padding: 30px; border-radius: 10px; max-width: 550px; margin: auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #f39c12; border: none; color: white; font-weight: bold; cursor: pointer; border-radius: 5px; margin-top: 10px; }
        button:hover { background: #e67e22; }
        label { font-weight: bold; color: #555; display: block; margin-top: 10px; }
        .hint { font-size: 12px; color: #888; margin-bottom: 5px; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>เพิ่มสินค้าใหม่ 🍌</h2>
        <form action="product_save.php" method="POST" enctype="multipart/form-data">
            
            <label>ชื่อสินค้า:</label>
            <input type="text" name="p_name" placeholder="ระบุชื่อสินค้า" required>
            
            <label>หมวดหมู่สินค้า:</label>
            <select name="cat_id" required>
                <option value="">-- เลือกหมวดหมู่ --</option>
                <?php
                $q_cat = mysqli_query($conn, "SELECT * FROM categories");
                while($row_cat = mysqli_fetch_array($q_cat)) {
                    echo "<option value='".$row_cat['cat_id']."'>".$row_cat['cat_name']."</option>";
                }
                ?>
            </select>

            <label>ยี่ห้อ/แบรนด์สินค้า:</label>
            <input type="text" name="p_brand" list="brand_list" placeholder="พิมพ์ชื่อแบรนด์ เช่น Apple, Samsung, HP" required>
            <datalist id="brand_list">
                <?php
                // ดึงชื่อแบรนด์เดิมที่มีอยู่ในระบบมาเป็นตัวเลือก
                $q_brand = mysqli_query($conn, "SELECT DISTINCT p_brand FROM products WHERE p_brand != ''");
                while($row_brand = mysqli_fetch_array($q_brand)) {
                    echo "<option value='".$row_brand['p_brand']."'>";
                }
                ?>
            </datalist>

            <label>ราคา (บาท):</label>
            <input type="number" name="p_price" placeholder="0.00" required>
            
            <label>จำนวนในสต็อก (p_qty):</label>
            <input type="number" name="p_qty" placeholder="ระบุจำนวนสินค้า" required>

            <label>รายละเอียดสินค้า:</label>
            <textarea name="p_detail" placeholder="กรอกรายละเอียดสินค้า..." rows="4"></textarea>
            
            <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

            <label>🖼️ รูปภาพหลัก (Thumbnail):</label>
            <p class="hint">รูปนี้จะโชว์ที่หน้าแรกของร้าน</p>
            <input type="file" name="p_img" accept="image/*" required>
            
            <label>📸 รูปภาพประกอบเพิ่มเติม:</label>
            <p class="hint">สามารถเลือกได้หลายรูปพร้อมกัน (กด Ctrl หรือ Shift ค้างขณะเลือก)</p>
            <input type="file" name="img_more[]" accept="image/*" multiple>
            
            <button type="submit" name="save_product">บันทึกข้อมูลสินค้า</button>
        </form>
        <br>
        <div style="text-align: center;">
            <a href="product_list.php" style="color: #666; text-decoration: none; font-size: 14px;">🔙 กลับหน้าจัดการสินค้า</a>
        </div>
    </div>
</body>
</html>