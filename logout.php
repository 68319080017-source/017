<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ออกจากระบบ</title>
  <style>
    body {
      margin: 0; display: flex; justify-content: center; align-items: center; height: 100vh;
      background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; font-family: sans-serif;
    }
    .logout-box {
      background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(10px);
      padding: 40px 50px; border-radius: 20px; text-align: center;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }
    a {
      display: inline-block; margin-top: 20px; padding: 10px 25px;
      background: #fff; color: #667eea; border-radius: 25px; text-decoration: none; font-weight: bold;
    }
    a:hover { background: #f0f0f0; }
  </style>
  <!-- Auto redirect after 3 seconds -->
  <meta http-equiv="refresh" content="2;url=login.php">
</head>
<body>
  <div class="logout-box">
    <h2>ออกจากระบบเรียบร้อยแล้ว ✅</h2>
    <p>กำลังกลับไปหน้าเข้าสู่ระบบ...</p>
    <a href="login.php">กลับทันที</a>
  </div>
</body>
</html>