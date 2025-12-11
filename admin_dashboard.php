<?php
session_start();
// *** 1. เชื่อมต่อฐานข้อมูล (DB Connection) ***
// คุณควรปรับเปลี่ยนข้อมูลการเชื่อมต่อให้ถูกต้อง
$host = "localhost";
$user = "root";
$password = ""; // เปลี่ยนเป็นรหัสผ่านของคุณ
$database = "032"; // เปลี่ยนเป็นชื่อฐานข้อมูลของคุณ

// สร้างการเชื่อมต่อ (MySQLi)
$conn = new mysqli($host, $user, $password, $database);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// *** 2. การตรวจสอบสิทธิ์ (Authorization Check) ***
// ตรวจสอบว่าผู้ใช้เข้าสู่ระบบและเป็น Admin หรือไม่
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['msg'] = "คุณไม่ได้รับอนุญาตให้เข้าถึงหน้านี้";
    header('location: login.php'); 
    exit();
}

// *** 3. การจัดการคำสั่ง (CRUD Logic) ***
$msg = "";
$username = "";
$email = "";
$role = "user";

// A. เพิ่มผู้ใช้ใหม่ (CREATE)
if (isset($_POST['create_user'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // แฮชรหัสผ่านเพื่อความปลอดภัย
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $password, $role);

    if ($stmt->execute()) {
        $msg = "<p style='color: green;'>เพิ่มผู้ใช้ **$username** สำเร็จ!</p>";
    } else {
        $msg = "<p style='color: red;'>เกิดข้อผิดพลาดในการเพิ่มผู้ใช้: " . $stmt->error . "</p>";
    }
    $stmt->close();
}

// B. ลบผู้ใช้ (DELETE)
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $msg = "<p style='color: green;'>ลบผู้ใช้ ID: **$id** สำเร็จ!</p>";
    } else {
        $msg = "<p style='color: red;'>เกิดข้อผิดพลาดในการลบ: " . $stmt->error . "</p>";
    }
    $stmt->close();
    // ป้องกันการเรียกซ้ำโดยการ redirect
    header('location: ' . strtok($_SERVER["REQUEST_URI"], '?')); 
    exit();
}

// C. ดึงข้อมูลผู้ใช้ทั้งหมด (READ)
$users = [];
$result = $conn->query("SELECT id, username, email, role, created_at FROM users ORDER BY id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $result->free();
}

// D. แก้ไขผู้ใช้ (UPDATE - โค้ดส่วนนี้อาจซับซ้อนขึ้นอยู่กับรูปแบบ UI)
// มักจะทำในหน้าแก้ไขแยกต่างหาก หรือใช้ AJAX/Modal 
// โค้ดด้านล่างนี้จะแสดงเฉพาะการดึงข้อมูลเพื่อแก้ไข (ถ้ามี parameter edit_id)
$isEditing = false;
$edit_id = 0;
if (isset($_GET['edit_id'])) {
    $isEditing = true;
    $edit_id = $_GET['edit_id'];
    $stmt = $conn->prepare("SELECT username, email, role FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_to_edit = $result->fetch_assoc();
    if ($user_to_edit) {
        $username = $user_to_edit['username'];
        $email = $user_to_edit['email'];
        $role = $user_to_edit['role'];
    }
    $stmt->close();
}

if (isset($_POST['update_user'])) {
    $id = $_POST['user_id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET username=?, email=?, role=? WHERE id=?");
    $stmt->bind_param("sssi", $username, $email, $role, $id);
    
    if ($stmt->execute()) {
        $msg = "<p style='color: green;'>อัปเดตผู้ใช้ ID: **$id** สำเร็จ!</p>";
    } else {
        $msg = "<p style='color: red;'>เกิดข้อผิดพลาดในการอัปเดต: " . $stmt->error . "</p>";
    }
    $stmt->close();
    header('location: ' . strtok($_SERVER["REQUEST_URI"], '?')); 
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin User Management</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { width: 80%; margin: 20px auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .form-container { margin-bottom: 30px; padding: 20px; border: 1px solid #ccc; background: #f9f9f9; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; }
        .btn-edit { background-color: #ffc107; color: black; }
        .btn-delete { background-color: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛠️ Admin User Management</h1>
        <p><a href="logout.php">ออกจากระบบ</a></p>
        
        <?php echo $msg; // แสดงข้อความแจ้งเตือน ?>

        <div class="form-container">
            <h2><?php echo $isEditing ? "แก้ไขผู้ใช้ ID: $edit_id" : "เพิ่มผู้ใช้ใหม่"; ?></h2>
            <form action="" method="POST">
                <?php if ($isEditing): ?>
                    <input type="hidden" name="user_id" value="<?php echo $edit_id; ?>">
                <?php endif; ?>
                
                <label for="username">Username:</label><br>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required><br><br>
                
                <label for="email">Email:</label><br>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required><br><br>
                
                <?php if (!$isEditing): // ไม่ต้องกรอกรหัสผ่านตอนแก้ไข (ยกเว้นจะทำฟอร์มแยก) ?>
                    <label for="password">Password:</label><br>
                    <input type="password" id="password" name="password" required><br><br>
                <?php endif; ?>

                <label for="role">Role:</label><br>
                <select id="role" name="role" required>
                    <option value="user" <?php echo ($role == 'user') ? 'selected' : ''; ?>>User</option>
                    <option value="manager" <?php echo ($role == 'manager') ? 'selected' : ''; ?>>Manager</option>
                    <option value="admin" <?php echo ($role == 'admin') ? 'selected' : ''; ?>>Admin</option>
                </select><br><br>

                <?php if ($isEditing): ?>
                    <button type="submit" name="update_user">อัปเดตผู้ใช้</button>
                    <a href="admin_user_management.php">ยกเลิก</a>
                <?php else: ?>
                    <button type="submit" name="create_user">เพิ่มผู้ใช้</button>
                <?php endif; ?>
            </form>
        </div>

        <h2>👤 รายชื่อผู้ใช้ทั้งหมด</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($users) > 0): ?>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><strong><?php echo htmlspecialchars($user['role']); ?></strong></td>
                        <td><?php echo date('Y-m-d H:i', strtotime($user['created_at'])); ?></td>
                        <td>
                            <a href="?edit_id=<?php echo $user['id']; ?>" class="btn btn-edit">แก้ไข</a>
                            <a href="?delete_id=<?php echo $user['id']; ?>" class="btn btn-delete" 
                               onclick="return confirm('คุณต้องการลบผู้ใช้ <?php echo $user['username']; ?> จริงหรือไม่?');">ลบ</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6">ไม่พบข้อมูลผู้ใช้</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php
$conn->close();
?>