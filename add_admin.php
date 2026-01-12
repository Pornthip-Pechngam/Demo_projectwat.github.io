<?php
session_start();
require 'config.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'superadmin') {
    echo "<script>alert('คุณไม่มีสิทธิ์เข้าถึงหน้านี้'); window.location.href='admin.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $user = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO admins (adm_name, adm_user, adm_email, adm_phone, adm_pass, adm_role) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $user, $email, $phone, $password, $role);
    $stmt->execute();

    echo "<script>alert('เพิ่มแอดมินเรียบร้อยแล้ว'); window.location.href='admin_edit.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>เพิ่มแอดมิน</title>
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
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="card p-4 mx-auto" style="max-width: 600px;">
            <h4 class="mb-4 text-center">👥 เพิ่มแอดมินใหม่</h4>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">ชื่อ - นามสกุล</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">ชื่อผู้ใช้ (username)</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">อีเมล</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">เบอร์โทรศัพท์</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">รหัสผ่าน</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="role">Role:</label>
                    <select name="role" id="role" class="form-control">
                        <?php
                        // ตรวจสอบสิทธิ์ของผู้ใช้และกำหนดตัวเลือกใน dropdown
                        if ($_SESSION['admin_role'] != 'superadmin') {
                            // ถ้าไม่ใช่ superadmin ให้แสดงเฉพาะ "admin"
                            $roleOptions = ["admin"];
                        } else {
                            // ถ้าเป็น superadmin ให้เลือกได้ทั้ง admin และ superadmin
                            $roleOptions = ["admin", "superadmin"];
                        }

                        // แสดงตัวเลือกใน dropdown
                        foreach ($roleOptions as $role) {
                            echo "<option value=\"$role\">$role</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="admin_edit.php" class="btn btn-secondary">ย้อนกลับ</a>
                    <button type="submit" class="btn btn-brown">เพิ่มแอดมิน</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
