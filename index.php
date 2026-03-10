<?php 
session_start(); 
include('condb.php'); // ไฟล์เชื่อมต่อฐานข้อมูล
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Monkey Shop - แหล่งรวมไอเทมชาวลิง 🐒</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        body { font-family: 'Kanit', sans-serif; margin: 0; background: #f8f9fa; }
        .navbar { background: #333; color: white; padding: 1rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin: 0 10px; }
        .container { display: flex; padding: 20px; }
        
        /* Sidebar Style */
        .menu-left { width: 22%; background: white; padding: 0; border-radius: 10px; height: fit-content; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .menu-title { background: #f1c40f; padding: 15px; margin: 0; font-size: 1.1rem; font-weight: bold; }
        
        .cat-list { list-style: none; padding: 0; margin: 0; }
        .cat-item { border-bottom: 1px solid #eee; }
        .cat-link { 
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 15px; text-decoration: none; color: #333; transition: 0.2s; 
        }
        .cat-link:hover, .cat-link.active { background: #fdf2d0; color: #d4ac0d; font-weight: bold; }
        
        /* Brand Dropdown */
        .brand-list { list-style: none; padding: 0; margin: 0; background: #fafafa; }
        .brand-item a { 
            display: block; padding: 8px 30px; text-decoration: none; 
            color: #666; font-size: 0.9rem; transition: 0.2s; 
        }
        .brand-item a:hover { color: #f1c40f; padding-left: 35px; }

        .main-content { width: 78%; padding-left: 20px; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        .product-card { background: white; padding: 15px; border-radius: 10px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .product-card img { width: 100%; height: 180px; object-fit: cover; border-radius: 5px; }
        .price { color: #e74c3c; font-size: 1.2rem; font-weight: bold; }
        .btn-detail { background: #f1c40f; color: black; padding: 8px 15px; border-radius: 5px; text-decoration: none; display: block; margin-top: 10px; }
        
        /* Admin Button Style */
        .btn-admin { background: #e67e22; color: white !important; padding: 5px 15px; border-radius: 20px; font-weight: bold; border: 1px solid #fff; transition: 0.3s; }
        .btn-admin:hover { background: #d35400; transform: scale(1.05); }

        /* เพิ่มเติม Style สำหรับลิงก์โปรไฟล์ */
        .profile-link { color: #f1c40f !important; font-weight: bold; text-decoration: underline !important; }

        /* Style สำหรับ Banner ที่เพิ่มเข้าไปใหม่ */
        .banner-container { width: 100%; margin-bottom: 20px; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .swiper-slide img { width: 100%; height: auto; display: block; }
        .swiper-button-next, .swiper-button-prev { color: #f1c40f !important; }
        .swiper-pagination-bullet-active { background: #f1c40f !important; }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" style="font-size: 1.5rem; font-weight: bold;">Monkey Shop 🍌</a>
    
    <form action="index.php" method="GET" style="display:flex;">
        <input type="text" name="search" placeholder="ค้นหาสินค้า..." style="padding: 5px 10px; border-radius: 3px 0 0 3px; border: none;">
        <button type="submit" style="background:#f1c40f; border:none; padding: 5px 10px; border-radius: 0 3px 3px 0; cursor:pointer;">🔍</button>
    </form>

    <div>
        <?php if(isset($_SESSION['m_id'])) { ?>
            <span>สวัสดี, <a href="profile.php" class="profile-link"><?php echo $_SESSION['m_name']; ?></a></span>

            <?php if(isset($_SESSION['m_level']) && $_SESSION['m_level'] == 'admin') { ?>
                <a href="admin/index.php" class="btn-admin">⚙️ จัดการหลังร้าน</a>
            <?php } ?>

            <a href="logout.php" style="color: #ff7675; margin-left:10px;">ออกจากระบบ</a>
        <?php } else { ?>
            <a href="login.php">เข้าสู่ระบบ</a>
        <?php } ?>
        <a href="cart.php">ตะกร้า (🛒)</a>
    </div>
</nav>

<div class="container">
    <aside class="menu-left">
        <h3 class="menu-title">ประเภทสินค้า</h3>
        <ul class="cat-list">
            <li><a href="index.php" class="cat-link <?php echo !isset($_GET['cat_id']) ? 'active' : ''; ?>">🏠 ทั้งหมด</a></li>
            <?php
            // ดึงหมวดหมู่หลัก
            $q_type = mysqli_query($conn, "SELECT * FROM categories ORDER BY cat_id ASC");
            while($t = mysqli_fetch_array($q_type)) {
                $curr_cat_id = $t['cat_id'];
                $is_open = (isset($_GET['cat_id']) && $_GET['cat_id'] == $curr_cat_id);
                ?>
                <li class="cat-item">
                    <a href="index.php?cat_id=<?php echo $curr_cat_id; ?>" class="cat-link <?php echo $is_open ? 'active' : ''; ?>">
                        <span>- <?php echo $t['cat_name']; ?></span>
                        <span><?php echo $is_open ? '▼' : '▶'; ?></span>
                    </a>

                    <?php if($is_open) { 
                        // ดึงยี่ห้อเฉพาะหมวดหมู่ที่เลือก
                        $q_brand = mysqli_query($conn, "SELECT DISTINCT p_brand FROM products WHERE cat_id = '$curr_cat_id' AND p_brand != ''");
                        if(mysqli_num_rows($q_brand) > 0) {
                            echo "<ul class='brand-list'>";
                            while($b = mysqli_fetch_array($q_brand)) {
                                $b_name = $b['p_brand'];
                                echo "<li class='brand-item'><a href='index.php?cat_id=$curr_cat_id&brand=$b_name'>└ $b_name</a></li>";
                            }
                            echo "</ul>";
                        }
                    } ?>
                </li>
            <?php } ?>
        </ul>
    </aside>

    <main class="main-content">
        <?php if(!isset($_GET['search']) && !isset($_GET['cat_id']) && !isset($_GET['brand'])) { 
            $res_banner = mysqli_query($conn, "SELECT * FROM tbl_banner ORDER BY b_id DESC");
            if(mysqli_num_rows($res_banner) > 0) { ?>
            <div class="banner-container">
                <div class="swiper mySwiper">
                    <div class="swiper-wrapper">
                        <?php while($row_b = mysqli_fetch_array($res_banner)) { ?>
                            <div class="swiper-slide">
                                <img src="banner_img/<?php echo $row_b['b_img']; ?>" alt="Banner">
                            </div>
                        <?php } ?>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        <?php } } ?>

        <?php
        $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
        $cat_id = isset($_GET['cat_id']) ? mysqli_real_escape_string($conn, $_GET['cat_id']) : '';
        $brand = isset($_GET['brand']) ? mysqli_real_escape_string($conn, $_GET['brand']) : '';

        // กรองข้อมูลสินค้า
        $sql = "SELECT * FROM products WHERE p_name LIKE '%$search%' ";
        if($cat_id != '') { $sql .= " AND cat_id = '$cat_id' "; }
        if($brand != '') { $sql .= " AND p_brand = '$brand' "; }
        $sql .= " ORDER BY p_id DESC";
        
        $res = mysqli_query($conn, $sql);
        ?>
        
        <h2>
            <?php 
                if($search != '') echo "ผลการค้นหา: $search";
                elseif($brand != '') echo "ยี่ห้อ: $brand";
                elseif($cat_id != '') {
                    $c_res = mysqli_query($conn, "SELECT cat_name FROM categories WHERE cat_id=$cat_id");
                    $c_data = mysqli_fetch_array($c_res);
                    echo $c_data['cat_name'];
                } else echo "สินค้าแนะนำ";
            ?>
        </h2>

        <div class="product-grid">
            <?php if(mysqli_num_rows($res) > 0) {
                while($p = mysqli_fetch_array($res)) { ?>
                <div class="product-card">
                    <img src="p_img/<?php echo $p['p_img']; ?>" alt="">
                    <h4><?php echo $p['p_name']; ?></h4>
                    <p class="price"><?php echo number_format($p['p_price'], 2); ?> ฿</p>
                    <a href="product_detail.php?id=<?php echo $p['p_id']; ?>" class="btn-detail">ดูรายละเอียด</a>
                </div>
            <?php } 
            } else { echo "<p>ไม่พบสินค้าที่ต้องการ</p>"; } ?>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper(".mySwiper", {
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
    });
</script>
</body>
</html>