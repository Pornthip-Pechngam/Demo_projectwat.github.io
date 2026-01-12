<?php
include 'config.php'; // เชื่อมต่อฐานข้อมูล

// ดึงข้อมูลใบประกาศทั้งหมด พร้อมข้อมูลที่เกี่ยวข้อง
$sql = "SELECT 
            c.cer_id, c.cer_date, c.cer_status, c.cer_image,
            u.u_name, u.u_email,
            co.course_name,
            a.ac_name
        FROM certificate c
        INNER JOIN users u ON c.u_id = u.u_id
        INNER JOIN course co ON c.course_id = co.course_id
        INNER JOIN activity a ON c.ac_id = a.ac_id
        ORDER BY c.cer_date DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ข้อมูลใบประกาศนียบัตร</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #fdf8f0;
            font-family: 'Sarabun', sans-serif;
        }

        .table thead {
            background-color: #d4af37;
            color: #fff;
        }

        .btn-gold {
            background-color: #d4af37;
            color: white;
            border: none;
        }

        .btn-gold:hover {
            background-color: #b9952d;
            color: white;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #fffdf5;
        }

        h3 {
            color: #b48a16;
            font-weight: bold;
        }

        .table td, .table th {
            vertical-align: middle;
        }

    </style>

</head>
<body>
<div class="container mt-5">
    <h3 class="mb-4 text-center">ข้อมูลการดาวน์โหลดใบประกาศ</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-warning text-center">
            <tr>
                <th>cer_id</th>
                <th>ชื่อผู้ใช้</th>
                <th>อีเมล</th>
                <th>คอร์ส</th>
                <th>กิจกรรม</th>
                <th>วันที่ออกใบประกาศ</th>
                <th>สถานะ</th>
                <th>ใบประกาศ</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>{$row['cer_id']}</td>";
                echo "<td>{$row['u_name']}</td>";
                echo "<td>{$row['u_email']}</td>";
                echo "<td>{$row['course_name']}</td>";
                echo "<td>{$row['ac_name']}</td>";
                echo "<td class='text-center'>" . date("d/m/Y", strtotime($row['cer_date'])) . "</td>";
                echo "<td class='text-center'>" . ($row['cer_status'] == "เสร็จสมบูรณ์" ? "<span class='text-success'>สำเร็จ</span>" : "<span class='text-danger'>ยังไม่สำเร็จ</span>") . "</td>";
                
                if (!empty($row['cer_image'])) {
                    echo "<td class='text-center'><a href='{$row['cer_image']}' target='_blank' class='btn btn-primary btn-sm'>ดูใบประกาศ</a></td>";
                } else {
                    echo "<td class='text-center text-muted'>ไม่มีไฟล์</td>";
                }

                echo "</tr>";
                
            }
            ?>
        </tbody>
    </table>

    <div class="d-flex justify-content-between">
        <a href="admin.php" class="btn btn-secondary">⬅ ย้อนกลับ</a>
        
    </div>

</div>
</body>
</html>
