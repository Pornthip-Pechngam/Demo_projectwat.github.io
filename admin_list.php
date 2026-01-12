<?php
session_start();
require 'config.php';

// เช็คสิทธิ์ superadmin ก่อน
if (!isset($_SESSION['admin_role']) || $_SESSION['admin_role'] !== 'superadmin') {
    header("Location: admin_login.php");
    exit();
}

// อัปเดต role ถ้ามีการส่งฟอร์ม
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_role'])) {
    $admin_id = $_POST['admin_id'];
    $new_role = $_POST['role'];

    // ห้ามแก้ role ของตัวเอง
    if ($_SESSION['admin_id'] != $admin_id) {
        $stmt = $conn->prepare("UPDATE admins SET adm_role = ? WHERE adm_id = ?");
        $stmt->bind_param("si", $new_role, $admin_id);
        $stmt->execute();
    }
}

// ดึงรายชื่อแอดมินทั้งหมด
$result = $conn->query("SELECT * FROM admins");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการสิทธิ์แอดมิน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f3f0;
            font-family: 'Arial', sans-serif;
        }

        .container {
            margin-top: 60px;
            background-color: #fffaf1;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        h2 {
            color: #5a3e2b;
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 600;
        }

        .table {
            background-color: #ffffff;
            border: 1px solid #e0d5c0;
        }

        .table th, .table td {
            vertical-align: middle;
        }

        .btn-brown {
            background-color: #7b5e45;
            color: white;
            border-radius: 25px;
            padding: 8px 15px;
        }

        .btn-brown:hover {
            background-color: #5a3e2b;
        }

        .form-select {
            min-width: 150px;
            font-size: 14px;
            background-color: #f4e0c3;
            border: 1px solid #7b5e45;
        }

        .text-muted {
            font-size: 14px;
            color: #b0b0b0;
        }

        .table-striped tbody tr:nth-child(odd) {
            background-color: #f9f6f1;
        }

        .form-group {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>จัดการสิทธิ์แอดมิน</h2>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ชื่อ</th>
                <th>ชื่อผู้ใช้</th>
                <th>อีเมล</th>
                <th>สิทธิ์</th>
                <th>เปลี่ยนสิทธิ์</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['adm_name']) ?></td>
                    <td><?= htmlspecialchars($row['adm_user']) ?></td>
                    <td><?= htmlspecialchars($row['adm_email']) ?></td>
                    <td><?= htmlspecialchars($row['adm_role']) ?></td>
                    <td>
                        <?php if ($_SESSION['admin_id'] != $row['adm_id']): ?>
                            <form method="POST" class="d-flex align-items-center gap-2">
                                <input type="hidden" name="admin_id" value="<?= $row['adm_id'] ?>">
                                <select name="role" class="form-select form-select-sm">
                                    <option value="admin" <?= $row['adm_role'] == 'admin' ? 'selected' : '' ?>>admin</option>
                                    <option value="superadmin" <?= $row['adm_role'] == 'superadmin' ? 'selected' : '' ?>>superadmin</option>
                                </select>
                                <button type="submit" name="update_role" class="btn btn-sm btn-brown">อัปเดต</button>
                            </form>
                        <?php else: ?>
                            <span class="text-muted">ไม่สามารถแก้ไขตัวเองได้</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile ?>
        </tbody>
    </table>
</div>
</body>
</html>
