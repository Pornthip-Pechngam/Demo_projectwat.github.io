<?php
$servername = "localhost"; // ชื่อโฮสต์ (สามารถเปลี่ยนเป็น IP หรือ URL ของเซิร์ฟเวอร์ได้)
$username = "root"; // ชื่อผู้ใช้ฐานข้อมูล
$password = ""; // รหัสผ่าน (กรณีที่ใช้ XAMPP มักจะไม่มีรหัสผ่าน)
$dbname = "db_new_watudom"; // ชื่อฐานข้อมูลที่ต้องการเชื่อมต่อ

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("การเชื่อมต่อล้มเหลว: " . $conn->connect_error);
}
?>
