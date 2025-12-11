<?php
session_start();

// หากยังไม่ได้ login ให้กลับไปหน้า login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once "config.php"; 

$user_id = $_SESSION['user_id'];

// ดึงข้อมูล users
$sql = "SELECT fullname, username, phone, role FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
} else {
    session_destroy();
    header("Location: login.php");
    exit();
}

$user_fullname = htmlspecialchars($user['fullname']);
$user_username = htmlspecialchars($user['username']);
$user_phone = htmlspecialchars($user['phone']);
$user_role = htmlspecialchars($user['role']);

// ปรับรูปแบบเบอร์ให้อ่านง่าย
$user_phone_formatted = $user_phone;
if (preg_match('/^(\d{3})(\d{3})(\d{4})$/', $user_phone, $matches)) {
    $user_phone_formatted = $matches[1] . '-' . $matches[2] . '-' . $matches[3];
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>โปรไฟล์ | <?php echo $user_fullname; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
@import url('https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap');
* { box-sizing: border-box; font-family: 'Prompt', sans-serif; }
body { margin: 0; padding-top: 56px; min-height: 100vh; background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; }
.profile-container { margin: 50px auto; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border-radius: 20px; padding: 40px 30px; width: 90%; max-width:500px; text-align: center; box-shadow: 0 8px 25px rgba(0,0,0,0.2); animation: fadeIn 0.8s ease; }
.profile-info { background: rgba(0,0,0,0.2); padding: 20px; border-radius: 10px; margin-top: 20px; text-align: left; }
.profile-info p { margin: 10px 0; font-size: 16px; color: #f0f0f0; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 8px;}
@keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top px-3 shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">🔐 ระบบสมาชิก</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUserMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarUserMenu">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item me-3 text-white">
          ยินดีต้อนรับ, <?php echo $user_fullname; ?>
        </li>
        <li class="nav-item">
          <a class="btn btn-danger btn-sm rounded-pill px-3" href="logout.php">ออกจากระบบ</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="profile-container">
  <h2 class="mb-3">ข้อมูลส่วนตัว 🎉</h2>
  <div class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill"><?php echo ucfirst($user_role); ?></div>
  
  <div class="profile-info">
    <p><strong>ชื่อ-นามสกุล:</strong> <?php echo $user_fullname; ?></p>
    <p><strong>ชื่อผู้ใช้:</strong> <?php echo $user_username; ?></p>
    <p><strong>เบอร์โทรศัพท์:</strong> <?php echo $user_phone_formatted; ?></p>
  </div>
  
  <?php if ($user_role === 'admin'): ?>
    <div class="mt-4">
        <a href="admin_dashboard.php" class="btn btn-light w-100">
            🔧 จัดการผู้ใช้ (User Management)
        </a>
    </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
