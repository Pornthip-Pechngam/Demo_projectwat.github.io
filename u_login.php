<?php
include 'config.php'; // ไฟล์เชื่อมต่อฐานข้อมูล

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ตรวจสอบว่ามีชื่อผู้ใช้นี้ในระบบหรือไม่
    $sql = "SELECT * FROM users WHERE u_user = ? OR u_email = ?"; // เปลี่ยนจาก 'user' เป็น 'users'
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        // แสดงข้อผิดพลาดหากคำสั่ง SQL ผิดพลาด
        die('SQL Error: ' . $conn->error);
    }

    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['u_pass'])) {
            // ตั้งค่า session
            $_SESSION['user_id'] = $row['u_id'];
            $_SESSION['user_name'] = $row['u_name'];
            echo "<script>alert('เข้าสู่ระบบสำเร็จ'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('ไม่พบบัญชีผู้ใช้นี้'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}



?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('mypic/พื้นหลัง.png') no-repeat center center fixed;
            background-size: cover;
        }
        .card {
            background: rgba(255, 245, 230, 0.9);
            border-radius: 10px;
            border: 2px solid #4B2C20;
        }
        .card-header {
            background: #4B2C20;
            color: white;
        }
        .btn-primary {
            background-color: #b08968;
            border-color: #b08968;
        }
        .btn-primary:hover {
            background-color: #8f5e36;
            border-color: #8f5e36;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-white text-center">
                        <h4>เข้าสู่ระบบ</h4>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label">ชื่อผู้ใช้</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">รหัสผ่าน</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <br>
                            <button type="submit" class="btn btn-primary w-100">เข้าสู่ระบบ</button>
                        </form>
                        <br>
                        <a href="u_register.php">
                            <button type="button" class="btn btn-secondary w-100">คุณยังไม่ได้เป็นสมาชิกใช่ไหม?</button>
                            </a>
                        <!-- <a href="u_register.php"><button type="button" class="btn w-100 mt-2">คุณยังไม่ได้เป็นสมาชิกใช่ไหม?</button></a><br> -->
                        
                        <a href="index.php"><button type="button" class="btn w-100 mt-2">ย้อนกลับ</button></a>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</body>
</html>
