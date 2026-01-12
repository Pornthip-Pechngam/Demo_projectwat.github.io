<?php
include 'config.php'; // ไฟล์เชื่อมต่อฐานข้อมูล

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // เข้ารหัสรหัสผ่าน
    $phone = $_POST['phone'];

    // ตรวจสอบอีเมล, ชื่อผู้ใช้ และเบอร์โทรศัพท์ซ้ำกันหรือไม่
    $checkQuery = "SELECT * FROM users WHERE u_email = ? OR u_user = ? OR u_phone = ?";
    $stmt = $conn->prepare($checkQuery);
    if ($stmt === false) {
        die('Error preparing statement: ' . $conn->error); // หากไม่สามารถเตรียมคำสั่ง SQL ได้
    }
    $stmt->bind_param("sss", $email, $username, $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('อีเมล, ชื่อผู้ใช้ หรือเบอร์โทรศัพท์ถูกใช้ไปแล้ว'); window.history.back();</script>";
    } else {
        // เพิ่มข้อมูลลงในฐานข้อมูล
        $sql = "INSERT INTO users (u_name, u_email, u_user, u_pass, u_phone) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            die('Error preparing statement: ' . $conn->error); // หากไม่สามารถเตรียมคำสั่ง SQL ได้
        }
        $stmt->bind_param("sssss", $name, $email, $username, $password, $phone);

        if ($stmt->execute()) {
            echo "<script>alert('สมัครสมาชิกสำเร็จ'); window.location='u_login.php';</script>";
        } else {
            echo "<script>alert('เกิดข้อผิดพลาด!'); window.history.back();</script>";
        }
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
    <title>สมัครสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('mypic/พื้นหลัง.png') no-repeat center center fixed;
            background-size: cover;
        }
        .card {
            background: rgba(255, 245, 230, 0.9); /* สีโทนอุ่นให้เข้ากับพื้นหลัง */
            border-radius: 10px;
            border: 2px solid #4B2C20; /* เพิ่มเส้นขอบสีทองน้ำตาล */
        }
        .card-header {
            background: #4B2C20; /* สีทองน้ำตาล */
            color: white;
        }
        .btn-success {
            background-color: #b08968; /* สีโทนอุ่นแทนสีเขียว */
            border-color: #b08968;
        }
        .btn-success:hover {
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
                        <h4>สมัครสมาชิก</h4>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label">ชื่อ-นามสกุล</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">อีเมล</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">ชื่อผู้ใช้</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">รหัสผ่าน</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">เบอร์โทรศัพท์</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100 mb-3">สมัครสมาชิก</button>
                            <a href="u_login.php">
                            <button type="button" class="btn btn-secondary w-100">มีบัญชีผู้ใช้อยู่แล้ว?</button>
                            </a>

                        </form>
                        
                        <a href="index.php"><button type="button" class="btn w-100 mt-2">ย้อนกลับ</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
