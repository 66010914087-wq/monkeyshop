<?php
session_start();
include('../condb.php');

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['m_level']) || $_SESSION['m_level'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// 1. รับค่าค้นหาและค่าหมวดหมู่จาก URL
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$cat_id = isset($_GET['cat_id']) ? mysqli_real_escape_string($conn, $_GET['cat_id']) : '';

// 2. ปรับ SQL ให้รองรับทั้งการค้นหาชื่อและกรองหมวดหมู่
$sql = "SELECT p.*, c.cat_name 
        FROM products p 
        LEFT JOIN categories c ON p.cat_id = c.cat_id 
        WHERE 1=1 "; // ใช้ WHERE 1=1 เพื่อให้ง่ายต่อการต่อคำสั่ง AND

if ($search != '') {
    $sql .= " AND (p.p_name LIKE '%$search%' OR p.p_detail LIKE '%$search%') ";
}

if ($cat_id != '') {
    $sql .= " AND p.cat_id = '$cat_id' ";
}

$sql .= " ORDER BY p.p_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการสินค้า - Monkey Shop 🐒</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; margin: 0; display: flex; }
        .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; position: sticky; top: 0; }
        .sidebar a { display: block; color: white; text-decoration: none; padding: 12px; margin: 5px 0; border-radius: 5px; }
        .sidebar a:hover { background: #34495e; }
        .main { flex: 1; padding: 30px; }
        .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        
        /* ปรับปรุงสไตล์ฟอร์มค้นหาให้มี Dropdown */
        .search-box { background: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 10px; }
        .search-box select, .search-box input { padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .search-box button { padding: 8px 15px; background: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .btn-clear { color: #666; text-decoration: none; font-size: 14px; }
        
        .btn-add { background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
        th { background: #f1c40f; color: #333; }
        img { border-radius: 5px; object-fit: cover; background: #eee; }
        .btn-edit { color: #3498db; text-decoration: none; margin-right: 10px; font-weight: bold; }
        .btn-del { color: #e74c3c; text-decoration: none; font-weight: bold; }
        .out-of-stock { color: #e74c3c; font-weight: bold; background: #ffdada; }
        .low-stock { color: #e67e22; font-weight: bold; background: #fff4e5; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Monkey Admin 🐵</h2>
    <hr>
    <a href="index.php">🏠 Dashboard</a>
    <a href="category.php">📂 จัดการหมวดหมู่</a>
    <a href="product_list.php" style="background: #34495e;">📦 จัดการสินค้า</a>
    <a href="order_admin.php">🛒 รายการสั่งซื้อ</a>
    <a href="../index.php" target="_blank">🌐 ดูหน้าร้าน</a>
    <a href="../logout.php">ออกจากระบบ</a>
</div>

<div class="main">
    <div class="header-flex">
        <h1>รายการสินค้าทั้งหมด</h1>
        <a href="product_add.php" class="btn-add">+ เพิ่มสินค้าใหม่</a>
    </div>

    <div class="search-box">
        <form action="product_list.php" method="GET" style="display: flex; gap: 10px; align-items: center; width: 100%;">
            <select name="cat_id">
                <option value="">-- ทุกหมวดหมู่ --</option>
                <?php
                $q_cat = mysqli_query($conn, "SELECT * FROM categories ORDER BY cat_name ASC");
                while($row_cat = mysqli_fetch_array($q_cat)) {
                    $sel = ($cat_id == $row_cat['cat_id']) ? "selected" : "";
                    echo "<option value='".$row_cat['cat_id']."' $sel>".$row_cat['cat_name']."</option>";
                }
                ?>
            </select>
            
            <input type="text" name="search" placeholder="ค้นหาชื่อสินค้า..." value="<?php echo htmlspecialchars($search); ?>" style="flex: 1; max-width: 300px;">
            
            <button type="submit">กรองข้อมูล 🔍</button>
            
            <?php if($search != '' || $cat_id != '') { ?>
                <a href="product_list.php" class="btn-clear">ล้างค่าทั้งหมด</a>
            <?php } ?>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">ID</th>
                <th width="10%">รูปภาพ</th>
                <th width="25%">ชื่อสินค้า</th>
                <th width="15%">หมวดหมู่</th>
                <th width="10%">ราคา (฿)</th>
                <th width="10%">สต็อก (ชิ้น)</th> 
                <th width="20%">จัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_array($result)) { 
                    $stock_class = "";
                    if($row['p_qty'] <= 0) {
                        $stock_class = "out-of-stock";
                    } elseif($row['p_qty'] <= 5) {
                        $stock_class = "low-stock";
                    }
            ?>
            <tr>
                <td><?php echo $row['p_id']; ?></td>
                <td>
                    <?php if($row['p_img'] != '') { ?>
                        <img src="../p_img/<?php echo $row['p_img']; ?>" width="80px" height="60px">
                    <?php } else { echo "ไม่มีรูป"; } ?>
                </td>
                <td align="left" style="padding-left: 15px;"><?php echo $row['p_name']; ?></td>
                <td><?php echo $row['cat_name']; ?></td>
                <td><?php echo number_format($row['p_price'], 2); ?></td>
                <td class="<?php echo $stock_class; ?>">
                    <?php echo ($row['p_qty'] <= 0) ? "หมด" : $row['p_qty']; ?>
                </td>
                <td>
                    <a href="product_edit.php?id=<?php echo $row['p_id']; ?>" class="btn-edit">✏️ แก้ไข</a>
                    <a href="product_del.php?id=<?php echo $row['p_id']; ?>" 
                       class="btn-del" 
                       onclick="return confirm('ยืนยันการลบสินค้าชิ้นนี้?')">🗑️ ลบ</a>
                </td>
            </tr>
            <?php 
                } 
            } else {
                echo "<tr><td colspan='7' style='padding:50px;'>❌ ไม่พบข้อมูลสินค้าในหมวดหมู่หรือคำค้นหานี้</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>