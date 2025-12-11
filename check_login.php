<?php
session_start();
require_once "config.php";

if (!isset($_POST['username'], $_POST['password'])) {
    header("Location: login.php?error=empty_fields");
    exit();
}

$username = $_POST['username'];
$password = $_POST['password'];

// ตรวจสอบผู้ใช้ใน DB
$stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        // สร้าง session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // redirect ตาม role (ทั้งหมดไป profile.php)
        header("Location: profile.php");
        exit();
    } else {
        header("Location: login.php?error=invalid_credentials");
        exit();
    }
} else {
    header("Location: login.php?error=invalid_credentials");
    exit();
}
