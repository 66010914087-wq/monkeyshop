<?php
session_start();
include('../condb.php'); // ย้อนกลับไป 1 Folder เพื่อเรียกไฟล์เชื่อมต่อ

// ตรวจสอบว่าเป็น Admin หรือไม่
if ($_SESSION['m_level'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>จัดการหมวดหมู่ - Admin 🐒</title>
    <style>
        /* ปรับให้เต็มจอตามคำขอ */
        body { font-family: sans-serif; padding: 20px; background: #ecf0f1; margin: 0; }
        .box { background: white; padding: 20px; border-radius: 8px; width: 95%; margin: auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #f1c40f; }
        input[type="text"] { width: 40%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 20px; background: #27ae60; color: white; border: none; cursor: pointer; border-radius: 4px; }
        .btn-edit { color: #2980b9; text-decoration: none; margin-right: 15px; font-weight: bold; }
        .btn-del { color: #e74c3c; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h2>จัดการหมวดหมู่สินค้า 🍌</h2>
        
        <form action="category_save.php" method="POST" id="catForm">
            <input type="hidden" name="cat_id" id="cat_id"> <input type="text" name="cat_name" id="cat_name" placeholder="ชื่อหมวดหมู่ใหม่ เช่น Gaming Gear" required>
            <button type="submit" name="add_cat" id="btnSubmit">เพิ่ม</button>
            <button type="button" id="btnCancel" style="display:none; background:#95a5a6;" onclick="resetForm()">ยกเลิก</button>
        </form>

        <table>
            <tr>
                <th width="10%">ลำดับ</th> <th>ชื่อหมวดหมู่</th>
                <th width="20%">จัดการ</th>
            </tr>
            <?php
            $i = 1; // ตัวแปรนับลำดับ
            $query = mysqli_query($conn, "SELECT * FROM categories ORDER BY cat_id ASC");
            while($row = mysqli_fetch_array($query)) {
                echo "<tr>";
                echo "<td>" . $i . "</td>";
                echo "<td>" . $row['cat_name'] . "</td>";
                echo "<td>";
                // ปุ่มแก้ไข
                echo "<a href='#' class='btn-edit' onclick=\"editCat('".$row['cat_id']."', '".$row['cat_name']."')\">แก้ไข</a>";
                echo "<a href='category_del.php?id=".$row['cat_id']."' onclick='return confirm(\"ยืนยันการลบ?\")' class='btn-del'>ลบ</a>";
                echo "</td>";
                echo "</tr>";
                $i++;
            }
            ?>
        </table>
        <br>
        <a href="../admin/index.php">กลับหน้าหลัก</a>
    </div>

    <script>
    // ฟังก์ชันสำหรับเปลี่ยนฟอร์มเป็นโหมดแก้ไข
    function editCat(id, name) {
        document.getElementById('cat_id').value = id;
        document.getElementById('cat_name').value = name;
        document.getElementById('btnSubmit').innerText = 'บันทึกการแก้ไข';
        document.getElementById('btnSubmit').name = 'edit_cat'; // เปลี่ยนชื่อปุ่มเพื่อส่งค่า
        document.getElementById('btnSubmit').style.background = '#2980b9';
        
        // แก้ไขชื่อไฟล์ Action ให้ตรงกับที่คุณมี
        document.getElementById('catForm').action = 'category_edit_save.php'; 
        
        document.getElementById('btnCancel').style.display = 'inline-block';
        document.getElementById('cat_name').focus();
    }

    // ฟังก์ชันยกเลิก กลับสู่โหมดเพิ่มปกติ
    function resetForm() {
        document.getElementById('cat_id').value = '';
        document.getElementById('cat_name').value = '';
        document.getElementById('btnSubmit').innerText = 'เพิ่ม';
        document.getElementById('btnSubmit').name = 'add_cat';
        document.getElementById('btnSubmit').style.background = '#27ae60';
        document.getElementById('catForm').action = 'category_save.php';
        document.getElementById('btnCancel').style.display = 'none';
    }
    </script>
</body>
</html>