<?php
session_start();
session_unset();     // ล้างค่าทั้งหมดใน $_SESSION
session_destroy();   // ทำลาย session

header("Location: index.php"); // กลับไปหน้าแรก
exit();
?>
