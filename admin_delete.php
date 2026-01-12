<?php
session_start();
require 'config.php';

if (!isset($_SESSION['admin_role'])) {
    header("Location: login.php");
    exit();
}

$myRole = $_SESSION['admin_role'];
$myId = $_SESSION['admin_id'];
$deleteId = $_GET['id'] ?? null;

if (!$deleteId) {
    header("Location: manage_admin.php");
    exit();
}

// ไม่ให้ลบตัวเอง
if ($deleteId == $myId) {
    echo "ไม่สามารถลบบัญชีของตนเองได้";
    exit();
}

// admin ไม่สามารถลบ admin คนอื่นได้
if ($myRole !== 'superadmin') {
    echo "คุณไม่มีสิทธิ์ลบแอดมินคนอื่น";
    exit();
}

// ดำเนินการลบ
$stmt = $conn->prepare("DELETE FROM admins WHERE adm_id = ?");
$stmt->bind_param("i", $deleteId);
$stmt->execute();

header("Location: manage_admin.php");
exit();
