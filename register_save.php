<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "032"; // ชื่อฐานข้อมูลของคุณ

// สร้างการเชื่อมต่อแบบ Object-Oriented (แนะนำสำหรับ PHP ยุคใหม่)
$conn = new mysqli($host, $user, $pass, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}

// ตั้งค่าภาษาให้รองรับภาษาไทย
$conn->set_charset("utf8mb4");
?>