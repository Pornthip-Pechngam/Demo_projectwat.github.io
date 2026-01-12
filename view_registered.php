<?php
session_start();
include('config.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['ac_id'])) {
    echo "ไม่พบกิจกรรมที่ต้องการดูข้อมูล";
    exit();
}

$ac_id = intval($_GET['ac_id']);

$sql = "SELECT users.u_name, users.u_email, users.u_phone, booking.b_date 
        FROM booking 
        INNER JOIN users ON booking.u_id = users.u_id 
        WHERE booking.ac_id = ? AND booking.b_status = 'การจองเสร็จสิ้น'
        ORDER BY booking.b_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $ac_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>รายชื่อผู้ลงทะเบียน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #fff8e1;
            font-family: 'Sarabun', sans-serif;
        }

        .container {
            margin-top: 50px;
        }

        h2 {
            margin-bottom: 30px;
            color: #8d6e63;
            text-align: center;
        }

        .card {
            background-color: #ffffff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(173, 143, 120, 0.2);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: #ffe0b2;
            color: #5d4037;
            font-weight: bold;
            text-align: center;
            padding: 15px;
        }

        .card-body {
            padding: 15px;
        }

        .table {
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(173, 143, 120, 0.2);
        }

        .table thead {
            background-color: #d7ccc8;
        }

        .table thead th {
            color: #5d4037;
            text-align: center;
        }

        .btn-back {
            background-color: #ffe0b2;
            color: #5d4037;
            border: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .btn-back:hover {
            background-color: #ffcc80;
            color: #5d4037;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>📋 รายชื่อผู้ลงทะเบียน</h2>

        <div class="d-flex justify-content-start mb-4">
            <a href="manage_activity.php" class="btn btn-back">⬅️ กลับไปหน้าหลัก</a>
        </div>

        <div class="card">
            <div class="card-header">
                รายชื่อผู้ที่ลงทะเบียนในกิจกรรม
            </div>
            <div class="card-body">
                <table class="table table-striped table-hover">
                    <thead style="background-color: #ffe0b2;">
                        <tr style="color: #5d4037; text-align: center;">
                            <th>ชื่อ</th>
                            <th>อีเมล</th>
                            <th>เบอร์โทร</th>
                            <th>วันที่ลงทะเบียน</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['u_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['u_email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['u_phone']); ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($row['b_date'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4">ยังไม่มีผู้ลงทะเบียน</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
