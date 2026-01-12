<?php
include 'config.php';

// ตัวแปรค้นหา
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter_active = isset($_GET['filter_active']) ? true : false;

// SQL ดึงกิจกรรม
$sql = "
    SELECT a.*, 
           (SELECT COUNT(*) FROM booking b WHERE b.ac_id = a.ac_id) AS total_registered
    FROM activity a
    WHERE 1
";

if (!empty($search)) {
    $search_safe = $conn->real_escape_string($search);
    $sql .= " AND a.ac_name LIKE '%$search_safe%'";
}

if ($filter_active) {
    $today = date('Y-m-d');
    $sql .= " AND a.ac_enddate >= '$today'";
}

$sql .= " ORDER BY a.ac_startdate DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>จัดการกิจกรรม</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
        }

        .body-background {
            background: url('mypic/พื้นหลัง2.png') no-repeat center center fixed;
            background-size: cover;
        }

        .header {
            text-align: center;
            background-color: #5a3722;
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .card {
            border: 1px solid #e0c097;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            background-color: #fff5e1;
            padding: 20px;
        }

        .card-header {
            background-color: #f9e6cf;
            color: #5a2f00;
            text-align: center;
            padding: 10px;
            font-size: 1.5rem;
            border-radius: 10px 10px 0 0;
        }

        .table-hover tbody tr:hover {
            background-color: #f9e6cf;
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn-delete {
            background-color: #7b3f00;
            color: white;
        }

        .btn-delete:hover {
            background-color: #5a2f00;
        }

        .btn-edit {
            background-color: rgb(238, 209, 111);
            color: white;
        }

        .btn-edit:hover {
            background-color: #b38b29;
        }

        .btn-back {
            background-color: rgb(244, 232, 200);
            color: #5a2f00;
        }

        .btn-back:hover {
            background-color: #d4a437;
        }

        .btn-success {
            background-color: rgb(238, 209, 111);
            border: none;
            color: #5a2f00;
            font-weight: bold;
        }

        .btn-success:hover {
            background-color: #d4a437;
            color: white;
        }

        .btn-info {
            background-color: #f9e6cf;
            color: #5a2f00;
            border: none;
            font-weight: bold;
        }

        .btn-info:hover {
            background-color: #f3d2a0;
        }

        .form-check-label {
            color: #5d4037;
        }

        .search-form {
            margin-bottom: 20px;
        }

        .table-dark {
            background-color: #d7ccc8;
        }

        .table-dark th {
            color: #5d4037;
        }
    </style>
</head>

<body class="body-background">

    <div class="container mt-5">
        <div class="header">
            <h1>📋 จัดการกิจกรรม</h1>
        </div>

        <div class="card">
            <div class="card-header">
                รายการกิจกรรม
            </div>
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <form class="d-flex search-form" method="get" action="manage_activity.php">
                        <input class="form-control me-2" type="search" name="search" placeholder="ค้นหาชื่อกิจกรรม..." value="<?= htmlspecialchars($search) ?>">
                        <div class="form-check form-switch me-2">
                            <input class="form-check-input" type="checkbox" id="filter_active" name="filter_active" <?= $filter_active ? 'checked' : '' ?>>
                            <label class="form-check-label" for="filter_active">เฉพาะกิจกรรมที่ยังไม่หมดเขต</label>
                        </div>
                        <button class="btn btn-back" type="submit">ค้นหา</button>
                    </form>

                    <a href="add_activity.php" class="btn btn-success">➕ เพิ่มกิจกรรมใหม่</a>
                </div>

                <table class="table table-striped table-hover text-center">
                    <thead style="background-color: #f9e6cf; color: #5a2f00;">
                        <tr>
                            <th>ลำดับ</th>
                            <th>ชื่อกิจกรรม</th>
                            <th>วันที่เริ่ม</th>
                            <th>วันที่สิ้นสุด</th>
                            <th>ลงทะเบียน/รับทั้งหมด</th>
                            <th>ตัวเลือก</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            $index = 1;
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>{$index}</td>";
                                echo "<td>" . htmlspecialchars($row['ac_name']) . "</td>";
                                echo "<td>" . date('d/m/Y', strtotime($row['ac_startdate'])) . "</td>";
                                echo "<td>" . date('d/m/Y', strtotime($row['ac_enddate'])) . "</td>";
                                echo "<td>{$row['total_registered']} / {$row['ac_capacity']}</td>";
                                echo "<td>
                                <a href='view_registered.php?ac_id={$row['ac_id']}' class='btn btn-info btn-sm mb-1'>👥 ดูผู้ลงทะเบียน</a>
                                <a href='activity_edit.php?ac_id={$row['ac_id']}' class='btn btn-edit btn-sm mb-1'>✏️ แก้ไข</a>
                                <a href='activity_delete.php?ac_id={$row['ac_id']}' class='btn btn-delete btn-sm' onclick=\"return confirm('ยืนยันการลบกิจกรรมนี้?')\">🗑️ ลบ</a>
                              </td>";
                                echo "</tr>";
                                $index++;
                            }
                        } else {
                            echo "<tr><td colspan='6'>ไม่พบกิจกรรมที่ค้นหา</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>

            </div>
        </div>
        <a href="admin.php" class="btn btn-back mt-4">ย้อนกลับไปหน้าก่อนหน้า</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                        <br><br><br>
</body>

</html>