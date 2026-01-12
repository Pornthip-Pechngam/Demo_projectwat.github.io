<?php
session_start();

// เชื่อมต่อฐานข้อมูล
include('config.php');

// กำหนดค่าผิดพลาดเริ่มต้น
$error = "";  // เพิ่มบรรทัดนี้เพื่อป้องกันการแจ้งเตือนเรื่องตัวแปรที่ยังไม่ถูกกำหนดค่า

// ตรวจสอบการส่งข้อมูล
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $adm_user = trim($_POST["adm_user"]);
    $adm_pass = trim($_POST["adm_pass"]);

    // เตรียมคำสั่ง SQL เพื่อป้องกัน SQL Injection
    if ($stmt = $conn->prepare("SELECT adm_id, adm_pass FROM tb_admin WHERE adm_user = ?")) {
        $stmt->bind_param("s", $adm_user);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($adm_id, $hashed_password);
            $stmt->fetch();

            // ตรวจสอบรหัสผ่าน
            if (password_verify($adm_pass, $hashed_password)) {
                // บันทึกสถานะการเข้าสู่ระบบใน session
                $_SESSION["adm_id"] = $adm_id;
                $_SESSION["adm_user"] = $adm_user;

                // ย้ายไปหน้าหลักของ admin (admin dashboard)
                header("Location: admin.php");
                exit;
            } else {
                $error = "รหัสผ่านไม่ถูกต้อง";
            }
        } else {
            $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
        }

        $stmt->close();
    } else {
        $error = "ไม่สามารถเชื่อมต่อกับฐานข้อมูลได้";
    }
}

// ปิดการเชื่อมต่อหลังจากใช้เสร็จ
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="mystyle.css">
</head>
<body class="body-background">
    
    <div class="container mt-5">
        <!-- ฟอร์มเข้าสู่ระบบ -->
        <form action="ad_login.php" method="POST">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header text-white text-center">
                            <h4>เข้าสู่ระบบ</h4>
                        </div>
                        <div class="card-body">
                            <!-- แสดงข้อความผิดพลาดถ้ามี -->
                            <?php if ($error) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
                            <div class="mb-3">
                                <label class="form-label">ชื่อผู้ใช้หรืออีเมล</label>
                                <input type="text" name="adm_user" class="form-control" value="<?php echo htmlspecialchars($adm_user ?? '', ENT_QUOTES); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">รหัสผ่าน</label>
                                <input type="password" name="adm_pass" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">เข้าสู่ระบบ</button>
                            <a href="index.php" class="btn w-100 mt-2">ย้อนกลับ</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</body>
</html>