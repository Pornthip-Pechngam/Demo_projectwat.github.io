<?php
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_role'])) {
    header("Location: login.php");
    exit();
}
include('config.php');

// ฟังก์ชันลบสมาชิก (ไม่มีรูปภาพ)
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // ป้องกันการลบบัญชีของตนเอง
    if ($_SESSION['admin_id'] == $delete_id) {
        $error = "ไม่สามารถลบบัญชีของคุณเองได้!";
    } else {
        $stmt = $conn->prepare("DELETE FROM users WHERE u_id = ?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            header("Location: manage_users.php");
            exit();
        } else {
            $error = "เกิดข้อผิดพลาดในการลบสมาชิก";
        }
        $stmt->close();
    }
}

// ดึงข้อมูลสมาชิกทั้งหมด
$sql = "SELECT u_id, u_name, u_email, u_phone FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการสมาชิก | วัดอุดมรังสี</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #fdfaf3;
            padding: 20px;
        }
        .header {
            text-align: center;
            background-color: #d4af37;
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        table {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-in-out;
        }
        th {
            background-color: #d4af37;
            color: #4a2c00;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f5e5c0;
            transition: background-color 0.3s ease-in-out;
        }
        .btn-delete {
            background-color: #7b3f00;
            color: white;
        }
        .btn-delete:hover {
            background-color: #5a2f00;
        }
        .btn-edit {
            background-color: #d4af37;
            color: white;
        }
        .btn-edit:hover {
            background-color: #b38b29;
        }
        .btn-back {
            background-color: #a87c19;
            color: white;
        }
        .btn-back:hover {
            background-color: #c69625;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="header">
            <h1>จัดการสมาชิก - วัดอุดมรังสี</h1>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center"><?php echo $error; ?></div>
        <?php endif; ?>

        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>ลำดับ</th>
                    <th>ชื่อผู้ใช้</th>
                    <th>อีเมล</th>
                    <th>เบอร์โทรศัพท์</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['u_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['u_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['u_email']); ?></td>
                            <td><?php echo htmlspecialchars($row['u_phone']); ?></td>
                            <td>
                                <a href="user_edit.php?u_id=<?php echo $row['u_id']; ?>" class="btn btn-edit btn-sm">แก้ไข</a>
                                <a href="manage_users.php?delete_id=<?php echo $row['u_id']; ?>" class="btn btn-delete btn-sm" onclick="return confirm('คุณแน่ใจว่าต้องการลบสมาชิกนี้หรือไม่?');">ลบ</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">ไม่มีข้อมูลสมาชิก</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="admin.php" class="btn btn-back mb-4">ย้อนกลับไปหน้าก่อนหน้า</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
