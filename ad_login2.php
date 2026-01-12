<?php
session_start();

// รับค่าจากฟอร์ม
$adm_user = trim($_POST['adm_user']);
$adm_pass = trim($_POST['adm_pass']);

// เชื่อมต่อฐานข้อมูล
include('config.php');

// ตรวจสอบการเชื่อมต่อฐานข้อมูล
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

// เตรียมคำสั่ง SQL เพื่อค้นหาผู้ใช้
$SQL = "SELECT * FROM tb_admin WHERE adm_user = ?";
$stmt = $conn->prepare($SQL);

// ตรวจสอบว่า prepare สำเร็จหรือไม่
if ($stmt === false) {
    die('MySQL prepare error: ' . $conn->error);
}

$stmt->bind_param("s", $adm_user);  // "s" คือ string สำหรับ $adm_user
$stmt->execute();
$resultSQL = $stmt->get_result();

// ตรวจสอบผลลัพธ์
if ($resultSQL->num_rows > 0) {
    $row = $resultSQL->fetch_assoc();

    // ดีบัก: ตรวจสอบข้อมูลที่ดึงออกมา
    echo "Database password hash: " . $row['adm_pass'] . "<br>"; // แสดงรหัสผ่านที่เก็บในฐานข้อมูล

    // ตรวจสอบรหัสผ่าน
    if (password_verify($adm_pass, $row['adm_pass'])) {
        // ตั้งค่า session
        $_SESSION['adm_id'] = $row['adm_id']; 
        $_SESSION['adm_name'] = $row['adm_name'];

        // ไปยังหน้า admin.php
        header("Location: admin.php");
        exit();
    } else {
        // รหัสผ่านไม่ถูกต้อง
        echo "<script>
                alert('รหัสผ่านไม่ถูกต้อง');
                window.location='ad_login.php';
              </script>";
    }
} else {
    // ชื่อผู้ใช้ไม่ถูกต้อง
    echo "<script>
            alert('ชื่อผู้ใช้ไม่ถูกต้อง');
            window.location='ad_login.php';
          </script>";
}

$stmt->close();
$conn->close();
?>