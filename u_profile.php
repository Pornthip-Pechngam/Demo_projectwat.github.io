<?php  
session_start();
include 'config.php';

// ตรวจสอบว่าผู้ใช้ล็อกอินหรือไม่
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('คุณต้องเข้าสู่ระบบก่อน'); window.location.href='u_login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

// ดึงข้อมูลผู้ใช้จากฐานข้อมูล
$sql = "SELECT * FROM users WHERE u_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "<script>alert('ไม่พบข้อมูลผู้ใช้'); window.location.href='index.php';</script>";
    exit();
}

// ดึงข้อมูลกิจกรรมที่ผู้ใช้จอง
$booking_sql = "SELECT * FROM booking b
                JOIN activity a ON b.ac_id = a.ac_id
                JOIN course c ON a.course_id = c.course_id
                WHERE b.u_id = ?";
$booking_stmt = $conn->prepare($booking_sql);
$booking_stmt->bind_param("i", $user_id);
$booking_stmt->execute();
$booking_result = $booking_stmt->get_result();

// ตรวจสอบการอัปเดตข้อมูล
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['cancel_booking'])) {
        $b_id = $_POST['b_id']; // รหัสการจอง
        $ac_id = $_POST['ac_id']; // รหัสกิจกรรมที่ผู้ใช้จอง

        // เริ่ม Transaction
        $conn->begin_transaction();

        try {
            // ลบการจองจากฐานข้อมูล
            $cancel_sql = "DELETE FROM booking WHERE b_id = ?";
            $cancel_stmt = $conn->prepare($cancel_sql);
            $cancel_stmt->bind_param("i", $b_id);
            $cancel_stmt->execute();

            // ลดจำนวนการลงทะเบียนในตาราง activity
            $update_query = "UPDATE activity SET ac_registered = GREATEST(ac_registered - 1, 0) WHERE ac_id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("i", $ac_id);
            $stmt->execute();

            // ยืนยันการเปลี่ยนแปลง
            $conn->commit();

            echo "<script>alert('ยกเลิกการสมัครกิจกรรมเรียบร้อยแล้ว'); window.location.href='u_profile.php';</script>";
        } catch (Exception $e) {
            $conn->rollback(); // ยกเลิกการเปลี่ยนแปลงหากเกิดข้อผิดพลาด
            echo "<script>alert('เกิดข้อผิดพลาดในการยกเลิกการสมัคร');</script>";
        }
    }

    // โค้ดอัปเดตโปรไฟล์
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $new_password = !empty($_POST['password']) ? $_POST['password'] : null;

    // ตรวจสอบรูปแบบอีเมล
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('อีเมลไม่ถูกต้อง');</script>";
        exit();
    }

    // ตรวจสอบรูปแบบเบอร์โทรศัพท์
    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        echo "<script>alert('เบอร์โทรศัพท์ไม่ถูกต้อง');</script>";
        exit();
    }

    if ($name !== $user['u_name'] || $email !== $user['u_email'] || $phone !== $user['u_phone'] || $new_password) {
        if ($new_password) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_sql = "UPDATE users SET u_name = ?, u_email = ?, u_phone = ?, u_pass = ? WHERE u_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("ssssi", $name, $email, $phone, $hashed_password, $user_id);
        } else {
            $update_sql = "UPDATE users SET u_name = ?, u_email = ?, u_phone = ? WHERE u_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("sssi", $name, $email, $phone, $user_id);
        }

        if ($update_stmt->execute()) {
            echo "<script>alert('อัปเดตข้อมูลสำเร็จ'); window.location.href='u_profile.php';</script>";
        } else {
            echo "<script>alert('เกิดข้อผิดพลาดในการอัปเดต');</script>";
        }
    } else {
        echo "<script>alert('ไม่มีการเปลี่ยนแปลงข้อมูล');</script>";
    }
}
?>



<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรไฟล์ของฉัน</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-image: url('mypic/พื้นหลัง.png');
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center;
            font-family: 'Sarabun', sans-serif;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            border: 2px solid #d4af37; /* สีทอง */
        }

        h2, h3 {
            color: #6e4b1f; /* น้ำตาลทอง */
        }

        label {
            color: #6e4b1f;
            font-weight: bold;
        }

        .btn-primary {
            background-color: #6e4b1f;
            border: none;
        }

        .btn-primary:hover {
            background-color:rgb(150, 102, 43);
        }

        .btn-danger {
            background-color: #a94442;
            border: none;
        }

        .btn-danger:hover {
            background-color: #922d2d;
        }

        /* .btn-secondary {
            background-color: #6e4b1f;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #5a3b14;
        } */

        table {
            background-color: white;
        }

        th {
            background-color: #f5e6c3;
            color: #6e4b1f;
        }

        td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-lg p-4">
        
            <h2 class="mb-4 text-center">โปรไฟล์ของฉัน</h2>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">ชื่อ</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['u_name']); ?>" required placeholder="กรอกชื่อของคุณ">
                </div>
                <div class="mb-3">
                    <label class="form-label">อีเมล</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['u_email']); ?>" required placeholder="กรอกอีเมลของคุณ">
                </div>
                <div class="mb-3">
                    <label class="form-label">เบอร์โทรศัพท์</label>
                    <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['u_phone']); ?>" required placeholder="กรอกเบอร์โทรศัพท์ของคุณ">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">รหัสผ่านใหม่ (หากต้องการเปลี่ยน)</label>
                    <input type="password" name="password" class="form-control" placeholder="กรอกรหัสผ่านใหม่ (หากต้องการเปลี่ยน)">
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">บันทึกการเปลี่ยนแปลง</button>
                    
                </div>
            </form>

            <hr>

            <h3 class="text-center">กิจกรรมที่ฉันเข้าร่วม</h3>
            <table class="table table-bordered mt-4">
                <thead>
                    <tr>
                        <th>ชื่อกิจกรรม</th>
                        <th>หลักสูตร</th>
                        <th>วันที่เริ่มต้น</th>
                        <th>วันที่สิ้นสุด</th>
                        <th>สถานะการจอง</th>
                        <th>สถานะการเรียน</th>
                        <th>การจัดการ</th>
                    </tr>
                </thead>

<tbody>
    <?php while ($booking = $booking_result->fetch_assoc()): ?>
    <?php
        $current_date = date("Y-m-d");
        $start_date = $booking['ac_startdate'];
        $end_date = $booking['ac_enddate'];

        if ($current_date < $start_date) {
            $learning_status = "รอการเรียน";
        } elseif ($current_date >= $start_date && $current_date <= $end_date) {
            $learning_status = "กำลังเรียน";
        } else {
            $learning_status = "จบหลักสูตร";
        }
    ?>
    <tr>
        <td><?php echo htmlspecialchars($booking['ac_name']); ?></td>
        <td><?php echo htmlspecialchars($booking['course_name']); ?></td>
        <td><?php echo date('d/m/Y', strtotime($start_date)); ?></td>
        <td><?php echo date('d/m/Y', strtotime($end_date)); ?></td>
        <td><?php echo htmlspecialchars($booking['b_status']); ?></td>
        <td><?php echo $learning_status; ?></td>
        <td>
            <?php if ($booking['b_status'] === "ยกเลิกการสมัคร"): ?>
                <span class="text-danger">แอดมินได้ทำการยกเลิกการสมัครให้ท่านแล้ว</span>

            <?php elseif ($learning_status === "รอการเรียน"): ?>

                <!-- ปุ่มยกเลิกการสมัคร -->
                <form method="POST" onsubmit="return confirmCancel()">
                    <input type="hidden" name="b_id" value="<?php echo $booking['b_id']; ?>">
                    <input type="hidden" name="ac_id" value="<?php echo $booking['ac_id']; ?>">
                    <button type="submit" name="cancel_booking" class="btn btn-danger">ยกเลิกการสมัคร</button>
                </form>
                
            <?php elseif ($learning_status === "กำลังเรียน"): ?>
                <span class="text-warning">สถานะกำลังเรียน</span>
            <?php elseif ($learning_status === "จบหลักสูตร"): ?>
                <a href="download_certificate.php?b_id=<?php echo $booking['b_id']; ?>" class="btn btn-success btn-sm">ดาวน์โหลดใบประกาศนียบัตร</a>
            <?php endif; ?>
        </td>

    </tr>
    <?php endwhile; ?>
</tbody>



<!-- เพิ่ม JavaScript -->
<script>
    function confirmCancel() {
        return confirm("คุณแน่ใจหรือไม่ว่าต้องการยกเลิกการสมัครกิจกรรมนี้?");
    }
</script>

            </table>
            <a href="index.php" class="btn btn-secondary">⬅ ย้อนกลับ</a>
        </div>
        
    </div>
</body>
</html>
