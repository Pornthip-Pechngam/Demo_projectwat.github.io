<?php
session_start();
// if (!isset($_SESSION["ad_login"]) || $_SESSION["ad_login"] !== true) {
//     header("Location: ad_login.php");
//     exit;
// }

include('config.php');

// ตรวจสอบการเชื่อมต่อฐานข้อมูล
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);  // ถ้าไม่สามารถเชื่อมต่อได้
}

// ตรวจสอบว่ามี ID ถูกส่งมาหรือไม่
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_bookings.php");
    exit;
}

$b_id = intval($_GET['id']);
$error = "";

// แก้ไขคำสั่ง SQL เพื่อให้ตรงกับคอลัมน์ที่ใช้ในการระบุ ID
$sql = "SELECT b.ac_id, a.ac_name, u.u_name, u.u_phone, b.b_date, b.b_status
        FROM booking b
        JOIN users u ON b.u_id = u.u_id
        JOIN activity a ON b.ac_id = a.ac_id
        WHERE b.b_id = ?";

  // เปลี่ยน 'b.booking_id' เป็นคอลัมน์ที่ใช้จริงในตาราง booking

  



$stmt = $conn->prepare($sql); // เตรียมคำสั่ง SQL

// ตรวจสอบการเตรียมคำสั่ง SQL
if ($stmt === false) {
    die('MySQL prepare error: ' . $conn->error);  // แสดงข้อผิดพลาดถ้าเตรียมคำสั่ง SQL ไม่ได้
}

$stmt->bind_param("i", $b_id); // ผูกตัวแปรกับคำสั่ง SQL

// ตรวจสอบการ bind_param
if (!$stmt->bind_param("i", $b_id)) {
    die('Error binding parameters: ' . $stmt->error);  // ถ้ามีข้อผิดพลาดในการ bind parameters
}

$stmt->execute(); // รันคำสั่ง

if (!$stmt->execute()) {
    die('Execute error: ' . $stmt->error);  // ถ้าการ execute มีข้อผิดพลาด
}


$result = $stmt->get_result(); // รับผลลัพธ์จากการรันคำสั่ง SQL

if ($result->num_rows !== 1) {
    header("Location: manage_bookings.php");
    exit;
}

$booking = $result->fetch_assoc(); // ดึงข้อมูลเป็น associative array

$old_ac_id = $booking['ac_id']; // ดึง ac_id เดิม

$stmt->close();

// ดึงสถานะเดิมก่อนอัปเดต
$stmt = $conn->prepare("SELECT b_status FROM booking WHERE b_id = ?");
$stmt->bind_param("i", $b_id);
$stmt->execute();
$result = $stmt->get_result();
$oldStatusRow = $result->fetch_assoc();
$old_status = $oldStatusRow['b_status'];
$stmt->close();




// อัปเดตข้อมูลการจอง
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ac_id = intval($_POST["ac_id"]);
    $u_name = trim($_POST["u_name"]);
    $u_phone = trim($_POST["u_phone"]);
    $b_date = trim($_POST["b_date"]);
    $b_status = trim($_POST["b_status"]);

    if (!empty($ac_id) && !empty($u_name) && !empty($u_phone) && !empty($b_date)) {

    // 🔽 ใส่ logic นี้ก่อนอัปเดต booking
    if ($old_ac_id != $ac_id && $old_status === 'การจองเสร็จสิ้น') {
        $stmt2 = $conn->prepare("UPDATE activity SET ac_registered = ac_registered - 1 WHERE ac_id = ?");
        $stmt2->bind_param("i", $old_ac_id);
        $stmt2->execute();
        $stmt2->close();

        $stmt2 = $conn->prepare("UPDATE activity SET ac_registered = ac_registered + 1 WHERE ac_id = ?");
        $stmt2->bind_param("i", $ac_id);
        $stmt2->execute();
        $stmt2->close();
    }

    if ($old_status !== 'ยกเลิกการสมัคร' && $b_status === 'ยกเลิกการสมัคร') {
        $stmt2 = $conn->prepare("UPDATE activity SET ac_registered = ac_registered - 1 WHERE ac_id = ?");
        $stmt2->bind_param("i", $ac_id);
        $stmt2->execute();
        $stmt2->close();
    }

    if ($old_status === 'ยกเลิกการสมัคร' && $b_status === 'การจองเสร็จสิ้น') {
        $stmt2 = $conn->prepare("UPDATE activity SET ac_registered = ac_registered + 1 WHERE ac_id = ?");
        $stmt2->bind_param("i", $ac_id);
        $stmt2->execute();
        $stmt2->close();
    }

        // อัปเดตตาราง booking เฉพาะที่จำเป็น
        $stmt = $conn->prepare("UPDATE booking SET ac_id = ?, b_status = ?, b_date = ? WHERE b_id = ?");
        if ($stmt === false) {
            die('Prepare failed: ' . $conn->error);
        }

        $stmt->bind_param("issi", $ac_id, $b_status, $b_date, $b_id);

        // if ($old_status !== 'ยกเลิกการสมัคร' && $b_status === 'ยกเลิกการสมัคร') {
        //     $stmt2 = $conn->prepare("UPDATE activity SET ac_registered = ac_registered - 1 WHERE ac_id = ?");
        //     $stmt2->bind_param("i", $ac_id);
        //     $stmt2->execute();
        //     $stmt2->close();
        // }
        
        
        // if ($old_status === 'ยกเลิกการสมัคร' && $b_status === 'การจองเสร็จสิ้น') {
        //     $stmt2 = $conn->prepare("UPDATE activity SET ac_registered = ac_registered + 1 WHERE ac_id = ?");
        //     $stmt2->bind_param("i", $ac_id);
        //     $stmt2->execute();
        //     $stmt2->close();
        // }
        
        

        if ($stmt->execute()) {
            // อัปเดตข้อมูลในตาราง users แยกต่างหาก (ใช้ subquery ดึง u_id ก่อนก็ได้ ถ้จำเป็น)
            $stmt->close();

            // ดึง u_id จากการจองนี้
            $stmt = $conn->prepare("SELECT u_id FROM booking WHERE b_id = ?");
            $stmt->bind_param("i", $b_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $u_id = $user['u_id'];
            $stmt->close();

            // อัปเดตชื่อและเบอร์โทรใน users table
            $stmt = $conn->prepare("UPDATE users SET u_name = ?, u_phone = ? WHERE u_id = ?");
            $stmt->bind_param("ssi", $u_name, $u_phone, $u_id);
            $stmt->execute();
            $stmt->close();

            
            

            header("Location: manage_bookings.php");
            exit;
        } else {
            $error = "เกิดข้อผิดพลาดในการบันทึกข้อมูล";
        }

    } else {
        $error = "กรุณากรอกข้อมูลให้ครบถ้วน";
    }
}

// echo "<pre>"; print_r($booking); echo "</pre>";

// ดึงข้อมูล ac_id, b_date, b_status ทั้งหมดไว้ก่อน
// $bookingMap = [];
// $result = $conn->query("SELECT ac_id, b_date, b_status FROM booking ORDER BY b_date DESC");

// while ($row = $result->fetch_assoc()) {
//     // ถ้า ac_id ยังไม่ถูกเก็บ ให้เก็บไว้ (เอาอันล่าสุดเท่านั้น)
//     if (!isset($bookingMap[$row['ac_id']])) {
//         $bookingMap[$row['ac_id']] = [
//             'b_date' => $row['b_date'],
//             'b_status' => $row['b_status']
//         ];
//     }
// }

// ดึงกิจกรรมทั้งหมด
$activities = [];
$result = $conn->query("SELECT ac_id, ac_name FROM activity ORDER BY ac_startdate DESC");
while ($row = $result->fetch_assoc()) {
    $activities[] = $row;
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขการจอง | วัดอุดมรังสี</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="mystyle.css"></link>
    <style>
        .body-background {
            background: url('mypic/พื้นหลัง2.png') no-repeat center center fixed;
            background-size: cover;
        }
        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #f9f9f9;
            padding: 20px;
            color: #3c3c3c;
        }

        .form-container {
            max-width: 600px;
            margin: auto;
            background: #fdf1e4; /* สีครีม */
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-out;
        }

        .btn-custom {
            background-color: #f1c40f; /* สีทอง */
            color: white;
            font-weight: bold;
        }

        .btn-custom:hover {
            background-color: #e67e22; /* น้ำตาล */
        }

        h1 {
            color: #6c4f37; /* น้ำตาล */
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .form-label {
            color: #6c4f37; /* น้ำตาล */
        }
        .btn-back {
            background-color:rgb(244, 232, 200); /* สีทอง */
            color:  #5a2f00;
        }
        .btn-back:hover {
            background-color: #d4a437; /* สีทองอ่อน */
        }

        .alert {
            background-color: #f8d7da;
            color: #721c24;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body >

<div class="form-container">
    <h1 class="text-center mb-4">แก้ไขการจอง</h1>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post" action="">
    <div class="mb-3">
    <label for="ac_id" class="form-label">กิจกรรม</label>
    <select class="form-control" id="ac_id" name="ac_id" required>
        <?php foreach ($activities as $activity): ?>
            <option value="<?= $activity['ac_id']; ?>" 
                <?= $activity['ac_id'] == $booking['ac_id'] ? 'selected' : '' ?>>
                <?= $activity['ac_id']; ?> - <?= htmlspecialchars($activity['ac_name']); ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

        <div class="mb-3">
            <label for="u_name" class="form-label">ชื่อผู้จอง</label>
            <input type="text" class="form-control" id="u_name" name="u_name" value="<?php echo htmlspecialchars($booking['u_name']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="u_phone" class="form-label">ข้อมูลติดต่อ</label>
            <input type="text" class="form-control" id="u_phone" name="u_phone" value="<?php echo htmlspecialchars($booking['u_phone']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="b_date" class="form-label">วันที่จอง</label>
            <input type="date" class="form-control" id="b_date" name="b_date"
                value="<?php echo htmlspecialchars(substr($booking['b_date'], 0, 10)); ?>" required>
        </div>

        <div class="mb-3">
            <label for="b_status" class="form-label">สถานะการจอง</label>
            <select class="form-control" id="b_status" name="b_status" required>
                <option value="การจองเสร็จสิ้น" <?php if ($booking['b_status'] == 'การจองเสร็จสิ้น') echo 'selected'; ?>>การจองเสร็จสิ้น</option>
                <option value="ยกเลิกการสมัคร" <?php if ($booking['b_status'] == 'ยกเลิกการสมัคร') echo 'selected'; ?>>ยกเลิกการสมัคร</option>
            </select>
        </div>



        
        <button type="submit" class="btn btn-custom w-100">บันทึกการเปลี่ยนแปลง</button>
        <div class="mb-3">   </div>
        <a href="manage_bookings.php" class="btn btn-back w-100">ย้อนกลับไปหน้าก่อนหน้า</a>
    </form> 
</div>
<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<!-- <script>
    // นำข้อมูลจาก PHP มาใส่ใน JavaScript
    const bookingData = <?php echo json_encode($bookingMap); ?>;

    document.getElementById('ac_id').addEventListener('change', function () {
        const acId = this.value;
        if (bookingData[acId]) {
            const bDate = bookingData[acId].b_date;
            const bStatus = bookingData[acId].b_status;

            // ตั้งค่า value ของฟิลด์
            document.getElementById('b_date').value = bDate.substring(0, 10); // ตัดเวลาออก
            document.getElementById('b_status').value = bStatus;
        }
    });
</script> -->

    
</body>
</html>