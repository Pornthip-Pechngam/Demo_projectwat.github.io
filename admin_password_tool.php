<?php
// admin_password_tool.php
session_start();
require '../config.php';

// ตรวจสอบสิทธิ์ผู้ดูแลระบบ
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'superadmin') {
    header("Location: ../login.php");
    exit();
}

// ส่วนตรวจสอบรหัสผ่าน
$sql = "SELECT adm_id, adm_user, adm_pass FROM admins";
$result = $conn->query($sql);


?>

<!DOCTYPE html>
<html>
<head>
    <title>เครื่องมือตรวจสอบรหัสผ่าน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>เครื่องมือตรวจสอบรหัสผ่านผู้ดูแล</h2>
        
        <div class="alert alert-warning mt-3">
            <strong>คำเตือน:</strong> เครื่องมือนี้สำหรับผู้ดูแลระบบเท่านั้น
        </div>

        <table class="table table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Password Hash</th>
                    <th>Format</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['adm_id'] ?></td>
                    <td><?= htmlspecialchars($row['adm_user']) ?></td>
                    <td class="text-truncate" style="max-width: 200px;">
                        <?= htmlspecialchars(substr($row['adm_pass'], 0, 30)) ?>...
                    </td>
                    <td>
                        <?= (password_get_info($row['adm_pass'])['algo'] !== 0) ? 
                            '<span class="badge bg-success">Hashed</span>' : 
                            '<span class="badge bg-danger">Plain Text</span>' ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="card mt-4">
            <div class="card-header bg-primary text-white">
                รีเซ็ตรหัสผ่าน
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">เลือกผู้ใช้</label>
                        <select name="user_id" class="form-select" required>
                            <?php
                            $result->data_seek(0);
                            while ($row = $result->fetch_assoc()): ?>
                            <option value="<?= $row['adm_id'] ?>">
                                <?= htmlspecialchars($row['adm_user']) ?> (ID: <?= $row['adm_id'] ?>)
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">รหัสผ่านใหม่</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <button type="submit" name="reset" class="btn btn-danger">
                        รีเซ็ตรหัสผ่าน
                    </button>
                </form>

                <?php
                if (isset($_POST['reset'])) {
                    $user_id = $_POST['user_id'];
                    $new_password = $_POST['new_password'];
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    
                    $stmt = $conn->prepare("UPDATE admins SET adm_pass = ? WHERE adm_id = ?");
                    $stmt->bind_param("si", $hashed_password, $user_id);
                    
                    if ($stmt->execute()) {
                        echo '<div class="alert alert-success mt-3">รีเซ็ตรหัสผ่านสำเร็จ</div>';
                    } else {
                        echo '<div class="alert alert-danger mt-3">เกิดข้อผิดพลาด: ' . $conn->error . '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>