<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - Monkey Shop 🐒</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        /* --- โค้ดเดิมของคุณ (ห้ามเปลี่ยน) --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Kanit', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #ffffff; 
            padding: 20px;
        }

        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05), 0 5px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #f0f0f0;
            text-align: center;
        }

        .monkey-icon {
            font-size: 48px;
            margin-bottom: 16px;
            display: block;
        }

        h2 {
            color: #1a1a1a;
            font-size: 26px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        p.subtitle {
            color: #8c8c8c;
            font-size: 14px;
            margin-bottom: 32px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            color: #434343;
            margin-bottom: 8px;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #d9d9d9;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.2s;
            outline: none;
            color: #262626;
        }

        input:focus {
            border-color: #f39c12;
            box-shadow: 0 0 0 2px rgba(243, 156, 18, 0.1);
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #2ecc71; 
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 8px;
        }

        button:hover {
            background-color: #f39c12;
        }

        .links {
            margin-top: 24px;
            font-size: 14px;
            color: #8c8c8c;
        }

        .links a {
            color: #3498db;
            text-decoration: none;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .btn-back {
            display: inline-block;
            margin-top: 16px;
            color: #bfbfbf !important;
            font-size: 13px;
        }

        /* --- ส่วนที่เขียนเพิ่มเพื่อเปลี่ยนโทนสี (เพิ่มต่อท้ายห้ามทับของเดิม) --- */
        body {
            background-color: #fffcf0 !important; /* พื้นหลังหน้าเว็บสีขาวนวลโทนเหลืองจางๆ */
        }

        .login-card {
            background-color: #ffffff !important; /* กล่องล็อกอินสีขาวบริสุทธิ์ */
            border: 1px solid #ffeaa7 !important; /* ขอบสีเหลืองอ่อนมากๆ ให้ดูซอฟต์ */
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.03) !important; /* ปรับเงาให้นุ่มนวลขึ้น */
        }

        h2 {
            color: #f39c12 !important; /* ชื่อร้าน Monkey Shop สีส้มเหลืองสดใส */
        }
    </style>
</head>
<body>

    <div class="login-card">
        <span class="monkey-icon">🐒</span>
        <h2>Monkey Shop</h2>
        <p class="subtitle">กรุณาเข้าสู่ระบบเพื่อใช้งาน</p>

        <form action="login_db.php" method="POST">
            <div class="form-group">
                <label>ชื่อผู้ใช้งาน</label>
                <input type="text" name="m_user" placeholder="ระบุ Username" required>
            </div>
            
            <div class="form-group">
                <label>รหัสผ่าน</label>
                <input type="password" name="m_pass" placeholder="ระบุ Password" required>
            </div>
            
            <button type="submit">เข้าสู่ระบบ 🍌</button>
        </form>

        <div class="links">
            ยังไม่เป็นสมาชิก? <a href="register.php">สมัครที่นี่</a> <br>
            <a href="index.php" class="btn-back">🔙 กลับหน้าหลักร้านค้า</a>
        </div>
    </div>

</body>
</html>