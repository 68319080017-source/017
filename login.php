<?php
session_start();
// หากล็อกอินอยู่แล้ว ให้ไปหน้า profile เลย
if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>เข้าสู่ระบบ | ระบบจองล็อคสินค้า</title>
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{
      --accent:   #6366f1;
      --card-bg:  rgba(15,23,42,0.96);
      --text-main:#e5e7eb;
    }
    body{
      margin:0;
      min-height:100vh;
      font-family:'Prompt', system-ui;
      display:flex;
      align-items:center;
      justify-content:center;
      background: radial-gradient(circle at top left, #4f46e5 0%, #1e293b 40%, #020617 100%);
      padding:20px;
    }
    .login-card{
      width:100%;
      max-width:400px;
      background:var(--card-bg);
      padding:32px 30px;
      border-radius:22px;
      border:1px solid rgba(148,163,184,.35);
      backdrop-filter:blur(16px);
      box-shadow:0 24px 60px rgba(15,23,42,.9);
      color:var(--text-main);
    }
    .btn-login{
      width:100%;
      padding:11px;
      border-radius:999px;
      background:linear-gradient(135deg, var(--accent), #4f46e5);
      border:none;
      color:#fff;
      font-weight:500;
      margin-top:10px;
    }
    .btn-login:hover{ filter:brightness(1.06); transform:scale(1.03); }
    .register-text{ margin-top:16px; text-align:center; color:#9ca3af; }
    .register-text a{ color:#c7d2fe; font-weight:500; text-decoration:none; }
  </style>
</head>
<body>

<div class="login-card">
  <h2 class="text-center mb-4 fw-bold">เข้าสู่ระบบ</h2>

  <!-- แจ้งเตือน Error -->
  <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger py-2 text-center">
        <?php
          if ($_GET['error'] === 'empty_fields') echo "กรุณากรอกข้อมูลให้ครบถ้วน";
          elseif ($_GET['error'] === 'invalid_credentials') echo "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
        ?>
      </div>
  <?php endif; ?>

  <!-- แจ้งเตือนสมัครสำเร็จ -->
  <?php if (isset($_GET['register']) && $_GET['register'] === 'success'): ?>
      <div class="alert alert-success py-2 text-center">
        สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ
      </div>
  <?php endif; ?>

  <form action="check_login.php" method="POST">
    <div class="mb-3">
      <label class="form-label">ชื่อผู้ใช้ (Username)</label>
      <input type="text" name="username" class="form-control bg-dark text-white border-secondary" required>
    </div>

    <div class="mb-3">
      <label class="form-label">รหัสผ่าน (Password)</label>
      <input type="password" name="password" class="form-control bg-dark text-white border-secondary" required>
    </div>

    <button type="submit" class="btn btn-login">เข้าสู่ระบบ</button>

    <div class="register-text">
      ยังไม่มีบัญชี? <a href="register_form.php">สมัครสมาชิก</a>
    </div>
  </form>
</div>

</body>
</html>