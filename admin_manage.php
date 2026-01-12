<?php
session_start();
require 'config.php';

if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_role'])) {
    header("Location: login.php");
    exit();
}

$myRole = $_SESSION['admin_role'];
$myId = $_SESSION['admin_id'];

// ดึงข้อมูลแอดมินทั้งหมด
$result = $conn->query("SELECT * FROM admins ORDER BY adm_id ASC");
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>จัดการแอดมิน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f5f0;
            /* พื้นหลังสีครีม */
        }

        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            /* มิติให้กับ card */
        }

        .table th {
            background-color: #d19d6a;
            /* สีทองอ่อน */
            color: white;
        }

        .table td {
            background-color: #fff9e6;
            /* สีพื้นหลังของแถว */
        }

        .btn-custom {
            background-color: #8d6e63;
            /* สีน้ำตาลอ่อน */
            color: white;
        }

        .btn-custom:hover {
            background-color: #6f4f42;
            /* สีน้ำตาลเข้มขึ้นเมื่อ hover */
        }
    </style>
</head>

<body>
    <div class="container mt-5" style="max-width: 950px;">

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h2 class="text-center mb-4" style="color: #5d4037;">รายชื่อแอดมินทั้งหมด</h2>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="text-white" style="background-color: #a97457;">
                        <tr>
                            <th>ลำดับ</th>
                            <th>ชื่อ</th>
                            <th>ชื่อผู้ใช้</th>
                            <th>อีเมล</th>
                            <th>เบอร์โทร</th>
                            <th>ตำแหน่ง</th>
                            <th class="text-center">การจัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        while ($row = $result->fetch_assoc()):
                            $isMyself = $row['adm_id'] == $myId;
                        ?>
                            <tr style="background-color: #fdf8f3;">
                                <td><?= $i++ ?></td>
                                <td><?= htmlspecialchars($row['adm_name']) ?></td>
                                <td><?= htmlspecialchars($row['adm_user']) ?></td>
                                <td><?= htmlspecialchars($row['adm_email']) ?></td>
                                <td><?= htmlspecialchars($row['adm_phone']) ?></td>
                                <td><?= htmlspecialchars($row['adm_role']) ?></td>
                                <td class="text-center">
                                    <a href="admin_edit.php?id=<?= $row['adm_id'] ?>" class="btn btn-sm btn-outline-warning me-1">แก้ไข</a>
                                    <?php if ($myRole === 'superadmin' && !$isMyself): ?>
                                        <a href="admin_delete.php?id=<?= $row['adm_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('ยืนยันการลบแอดมินคนนี้หรือไม่?')">ลบ</a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-secondary" disabled>ลบ</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-between">
                <a href="admin_login.php" class="btn btn-sm btn-secondary">ย้อนกลับ</a>
            </div>
        </div>

        <!-- ปุ่มเพิ่มแอดมินลอยมุมขวาล่าง -->
        <a href="add_admin.php" class="btn btn-outline-secondary"
            style="position: fixed; bottom: 20px; right: 20px; z-index: 1000; padding: 10px 16px; border-radius: 8px;">
            เพิ่มแอดมิน
        </a>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>