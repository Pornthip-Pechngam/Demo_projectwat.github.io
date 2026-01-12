<?php
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_role'])) {
    header("Location: login.php");
    exit();
}
include('config.php');

if (isset($_GET['u_id']) && is_numeric($_GET['u_id'])) {
    $u_id = intval($_GET['u_id']);
} else {
    header("Location: manage_users.php");
    exit();
}
// ดึงข้อมูลสมาชิก
$stmt = $conn->prepare("SELECT u_name, u_email, u_phone FROM users WHERE u_id = ?");
$stmt->bind_param("i", $u_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: manage_users.php");
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();

// อัปเดตข้อมูลสมาชิก
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $u_name = trim($_POST["u_name"]);
    $u_email = trim($_POST["u_email"]);
    $u_phone = trim($_POST["u_phone"]);

    // ใช้ตัวแปรที่ถูกต้องในเงื่อนไขนี้
    if (!empty($u_name) && !empty($u_email) && !empty($u_phone)) {
        $stmt = $conn->prepare("UPDATE users SET u_name = ?, u_email = ?, u_phone = ? WHERE u_id = ?");
        $stmt->bind_param("sssi", $u_name, $u_email, $u_phone, $u_id);

        if ($stmt->execute()) {
            header("Location: manage_users.php");
            exit;
        } else {
            $error = "เกิดข้อผิดพลาดในการบันทึกข้อมูล";
        }

        $stmt->close();
    } else {
        $error = "กรุณากรอกข้อมูลให้ครบถ้วน";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขสมาชิก | วัดอุดมรังสี</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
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
        .btn-back {
            background-color:rgb(244, 232, 200); /* สีทอง */
            color:  #5a2f00;
        }

        .form-label {
            color: #6c4f37; /* น้ำตาล */
        }

        .alert {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* เพิ่มการเคลื่อนไหวให้กับฟอร์ม */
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
<body>

<div class="form-container">
    <h1 class="text-center mb-4">แก้ไขสมาชิก</h1>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post" action="">
        <div class="mb-3">
            <label for="u_name" class="form-label">ชื่อผู้ใช้</label>
            <input type="text" class="form-control" id="u_name" name="u_name" value="<?php echo htmlspecialchars($user['u_name']); ?>" >
        </div>
        <div class="mb-3">
            <label for="u_email" class="form-label">อีเมล</label>
            <input type="u_email" class="form-control" id="u_email" name="u_email" value="<?php echo htmlspecialchars($user['u_email']); ?>" >
        </div>
        <div class="mb-3">
            <label for="u_phone" class="form-label">เบอร์โทรศัพท์</label>
            <input type="text" class="form-control" id="u_phone" name="u_phone" value="<?php echo htmlspecialchars($user['u_phone']); ?>" >
        </div>
        <button type="submit" class="btn btn-custom w-100">บันทึกการเปลี่ยนแปลง</button>       
    </form>
    <div class="mt-3">
        <a href="manage_user.php" class="btn btn-back w-100">ย้อนกลับไปหน้าก่อนหน้า</a>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>