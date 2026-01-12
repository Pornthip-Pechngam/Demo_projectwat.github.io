<?php
session_start();
require 'config.php'; // เชื่อมต่อฐานข้อมูล

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    try {
        $stmt = $conn->prepare("SELECT adm_id, adm_name, adm_user, adm_pass, adm_role FROM admins WHERE adm_user = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();

            if (password_verify($password, $admin['adm_pass'])) {
                $_SESSION['admin_id'] = $admin['adm_id'];
                $_SESSION['admin_name'] = $admin['adm_name'];
                $_SESSION['admin_user'] = $admin['adm_user'];
                $_SESSION['admin_role'] = $admin['adm_role'];
            
                $_SESSION['role'] = $admin['adm_role'];
            
                header("Location: admin.php");
                exit();
            }
             else {
                $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
            }
        } else {
            $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
        }
    } catch (Exception $e) {
        $error = "เกิดข้อผิดพลาด: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบแอดมิน</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- สไตล์เพิ่มเติม -->
    <style>
        body {
            background-color: #f8f5f2;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            max-width: 420px;
            margin: 80px auto;
            background-color: #fff9f0;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(90, 60, 30, 0.1);
            border: 1px solid #e0d5c0;
        }

        .login-container h2 {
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
        .btn-yellow {
            background-color:rgb(255, 223, 163);
            color: black;
        }

        .btn-yellow:hover {
            background-color:rgb(255, 223, 163);
        }
        .form-control:focus {
            border-color: #a58463;
            box-shadow: 0 0 0 0.2rem rgba(165, 132, 99, 0.25);
        }

        .error-message {
            color: #a94442;
            background: #fbe6e6;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #ebcccc;
        }
        .back-button {
        margin-top: 20px;
        padding: 10px 20px;
        background-color:rgb(255, 223, 163);
        color: white;
        text-decoration: none;
        font-size: 18px;
            border-radius: 5px;
        }

        .back-button:hover {
            background-color:rgb(255, 252, 175);
        }
        </style>
</head>
<body>

<div class="login-container">
    <h2>เข้าสู่ระบบผู้ดูแล</h2>

    <?php if (!empty($error)) : ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="admin_login.php">
        <div class="mb-3">
            <label for="username" class="form-label">ชื่อผู้ใช้</label>
            <input type="text" class="form-control" id="username" name="username" required autofocus>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">รหัสผ่าน</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-brown">เข้าสู่ระบบ</button>
        </div>
        <div class="mb-3"> </div>
        <div class="d-grid">
        <a href="index.php" class="btn btn-yellow">ไปที่หน้าแรก</a>
        </div>
    </form>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
