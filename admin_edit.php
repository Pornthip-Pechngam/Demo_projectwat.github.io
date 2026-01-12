<?php
session_start();
require 'config.php';

// ตรวจสอบสิทธิ์การเข้าใช้งาน
if (!isset($_SESSION['admin_role'])) {
    header("Location: login.php");
    exit();
}

$myRole = $_SESSION['admin_role'];
$myId = $_SESSION['admin_id'];
$editId = $_GET['id'] ?? null;

if (!$editId) {
    header("Location: manage_admin.php");
    exit();
}

// ถ้าไม่ใช่ superadmin และพยายามแก้ไขแอดมินคนอื่น
if ($myRole !== 'superadmin' && $myId != $editId) {
    echo "<script>alert('คุณไม่มีสิทธิ์แก้ไขข้อมูลแอดมินคนอื่น'); window.location.href = 'admin.php';</script>";
    exit();
}

// ดึงข้อมูลแอดมิน
$stmt = $conn->prepare("SELECT * FROM admins WHERE adm_id = ?");
$stmt->bind_param("i", $editId);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $user = $_POST['username'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];

    // ไม่ให้ admin เปลี่ยน role ของตัวเองหรือคนอื่น
    if ($myRole !== 'superadmin') {
        $role = $admin['adm_role'];
    }

    // อัปเดตข้อมูลแอดมิน
    $stmt = $conn->prepare("UPDATE admins SET adm_name=?, adm_email=?, adm_user=?, adm_phone=?, adm_role=? WHERE adm_id=?");
    $stmt->bind_param("sssssi", $name, $email, $user, $phone, $role, $editId);
    $stmt->execute();

    header("Location: manage_admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>แก้ไขแอดมิน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f1e3;
        }

        .card {
            background-color: #fffaf3;
            border: none;
            box-shadow: 0 4px 8px rgba(139, 69, 19, 0.2);
        }

        .btn-brown {
            background-color: #8B4513;
            color: white;
        }

        .btn-brown:hover {
            background-color: #5c2c09;
        }

        .form-control:disabled {
            background-color: #e9ecef;
            color: #6c757d;
        }
    </style>
</head>

<body>

    <div class="container mt-5">
        <div class="card p-4 mx-auto" style="max-width: 600px;">
            <h4 class="mb-4 text-center">แก้ไขข้อมูลแอดมิน</h4>

            <form method="POST" id="adminEditForm">
                <div class="mb-3">
                    <label class="form-label">ชื่อ - นามสกุล</label>
                    <input type="text" name="name" value="<?= $admin['adm_name'] ?>" class="form-control" required 
                    <?= ($myRole !== 'superadmin' && $myId != $editId) ? 'readonly' : '' ?>>
                </div>

                <div class="mb-3">
                    <label class="form-label">อีเมล</label>
                    <input type="email" name="email" value="<?= $admin['adm_email'] ?>" class="form-control" required 
                    <?= ($myRole !== 'superadmin' && $myId != $editId) ? 'readonly' : '' ?>>
                </div>

                <div class="mb-3">
                    <label class="form-label">ชื่อผู้ใช้</label>
                    <input type="text" name="username" value="<?= $admin['adm_user'] ?>" class="form-control" required 
                    <?= ($myRole !== 'superadmin' && $myId != $editId) ? 'readonly' : '' ?>>
                </div>

                <div class="mb-3">
                    <label class="form-label">เบอร์โทร</label>
                    <input type="text" name="phone" value="<?= $admin['adm_phone'] ?>" class="form-control" 
                    <?= ($myRole !== 'superadmin' && $myId != $editId) ? 'readonly' : '' ?>>
                </div>

                <?php if ($myRole === 'superadmin'): ?>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" id="role" class="form-control">
                            <option value="admin" <?= $admin['adm_role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                            <option value="superadmin" <?= $admin['adm_role'] === 'superadmin' ? 'selected' : '' ?>>superadmin</option>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between">
                    <a href="manage_admin.php" class="btn btn-secondary">ย้อนกลับ</a>
                    <button type="submit" class="btn btn-brown" 
                    <?= ($myRole !== 'superadmin' && $myId != $editId) ? 'disabled' : '' ?>>บันทึกการเปลี่ยนแปลง</button>
                </div>
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>