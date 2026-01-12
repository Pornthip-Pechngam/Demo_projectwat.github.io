<?php
session_start();
require 'config.php';

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);
    $role = trim($_POST['role']);

    // ตรวจสอบว่า username หรือ email ซ้ำไหม
    $check = $conn->prepare("SELECT * FROM admins WHERE adm_user = ? OR adm_email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $error = "ชื่อผู้ใช้หรืออีเมลถูกใช้ไปแล้ว";
    } else {
        // เข้ารหัสรหัสผ่าน
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO admins (adm_name, adm_email, adm_user, adm_pass, adm_phone, adm_role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $email, $username, $hashed_password, $phone, $role);

        if ($stmt->execute()) {
            // ✅ เพิ่มตรงนี้เพื่อเปลี่ยนหน้าไป login หลังสมัครเสร็จ
            header("Location: admin_login.php");
            exit();
        } else {
            $error = "เกิดข้อผิดพลาดในการสมัครสมาชิก";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>สมัครผู้ดูแลระบบ</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f5f2;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .register-container {
            max-width: 520px;
            margin: 80px auto;
            background-color: #fffaf3;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(90, 60, 30, 0.1);
            border: 1px solid #e0d5c0;
        }

        .register-container h2 {
            color: #5a3e2b;
            text-align: center;
            margin-bottom: 30px;
        }

        .btn-brown {
            background-color: #7b5e45;
            color: white;
        }

        .btn-brown:hover {
            background-color: #5a3e2b;
        }

        .form-control:focus {
            border-color: #a58463;
            box-shadow: 0 0 0 0.2rem rgba(165, 132, 99, 0.25);
        }

        .message {
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .success {
            background: #e5f9e7;
            border: 1px solid #b5ddb8;
            color: #3a7b41;
        }

        .error {
            background: #fbe6e6;
            border: 1px solid #ebcccc;
            color: #a94442;
        }
    </style>
</head>

<body>

    <div class="register-container">
        <h2>สมัครผู้ดูแลระบบ</h2>

        <?php if (!empty($success)): ?>
            <div class="message success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="admin_register.php">
            <div class="mb-3">
                <label for="name" class="form-label">ชื่อ - สกุล</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">อีเมล</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">ชื่อผู้ใช้</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">รหัสผ่าน</label>
                <input type="password" class="form-control" id="password" name="password" required minlength="4">
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">เบอร์โทร</label>
                <input type="text" class="form-control" id="phone" name="phone">
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">สิทธิ์การใช้งาน</label>
                <select class="form-select" id="role" name="role" required>
                    <option value="admin">admin</option>
                    <option value="superadmin">superadmin</option>
                </select>

            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-brown">สมัครสมาชิก</button>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>