<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>สมัครสมาชิก</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&family=Prompt:wght@300;400;500&display=swap');

    * {
      box-sizing: border-box;
      font-family: 'Prompt', 'Poppins', sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .register-container {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      padding: 40px 30px;
      width: 380px;
      color: #fff;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      text-align: center;
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .register-container h2 {
      margin-bottom: 25px;
      font-weight: 600;
    }

    .input-group {
      margin-bottom: 18px;
      text-align: left;
    }

    .input-group label {
      display: block;
      margin-bottom: 5px;
      font-size: 14px;
      color: #f0f0f0;
    }

    .input-group input {
      width: 100%;
      padding: 12px 15px;
      border: none;
      outline: none;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
      font-size: 14px;
    }

    .input-group input::placeholder {
      color: #ddd;
    }

    .btn-register {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: linear-gradient(to right, #ff9a9e, #fad0c4);
      color: #333;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-register:hover {
      background: linear-gradient(to right, #fad0c4, #ff9a9e);
      transform: scale(1.03);
    }

    .footer-text {
      margin-top: 15px;
      font-size: 13px;
      color: #eee;
    }

    .footer-text a {
      color: #fff;
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="register-container">
    <h2>สมัครสมาชิก</h2>
    <!-- แก้ไข action เป็น register_save.php -->
    <form method="POST" action="register_save.php">
      <div class="input-group">
        <label>Username:</label>
        <input type="text" name="username" placeholder="ชื่อผู้ใช้ (ภาษาอังกฤษ)" required>
      </div>

      <div class="input-group">
        <label>Full name:</label>
        <input type="text" name="fullname" placeholder="ชื่อ-นามสกุล" required>
      </div>

      <div class="input-group">
        <label>Phone:</label>
        <input type="text" name="phone" placeholder="เบอร์โทรศัพท์" required>
      </div>

      <div class="input-group">
        <label>Password:</label>
        <input type="password" name="password" placeholder="รหัสผ่าน" required>
      </div>

      <div class="input-group">
        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" placeholder="ยืนยันรหัสผ่าน" required>
      </div>

      <button type="submit" class="btn-register">สมัครสมาชิก</button>

      <div class="footer-text">
        มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบ</a>
      </div>
    </form>
  </div>

</body>
</html>