<?php
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_role'])) {
    header("Location: login.php");
    exit();
}

// เชื่อมต่อฐานข้อมูล
include('config.php');
// ลบข้อมูลการจอง
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // ลบข้อมูลการจอง
    $delete_sql = "DELETE FROM booking WHERE b_id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_bookings.php?success=delete");
    exit;
}

// ดึงข้อมูลการจองทั้งหมด
// $sql = "SELECT b.id, b.user_name, b.user_contact, b.b_date, a.ac_name 
//         FROM booking b
//         JOIN activity a ON b.ac_id = a.ac_id
//         ORDER BY b._date ASC";
$sql= "SELECT * FROM booking,users,activity WHERE booking.u_id = users.u_id AND booking.ac_id = activity.ac_id"; //เชื่อม3ตาราง
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการการจอง | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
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
            border: 1px solid #e0c097; /* สีทอง */
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            background-color: #fff5e1; /* สีครีม */
        }
        .card-header {
            background-color: #f9e6cf; /* สีครีมเข้ม */
            color: #5a2f00; /* สีน้ำตาล */
            text-align: center;
        }
        .table-hover tbody tr:hover {
            background-color: #f9e6cf; /* สีครีมเมื่อ hover */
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
            background-color:rgb(238, 209, 111);
            color: white;
        }
        .btn-edit:hover {
            background-color: #b38b29;
        }
        .btn-back {
            background-color:rgb(244, 232, 200); /* สีทอง */
            color:  #5a2f00;
        }
        .btn-back:hover {
            background-color: #d4a437; /* สีทองอ่อน */
        }
        .alert {
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
   
</head>

<body >
    <div class="container animate__animated animate__fadeIn">
        <br>
        <h1 class="header mb-4">📋จัดการการจอง</h1>
     
        
        <?php if (isset($_GET['success']) && $_GET['success'] == 'delete'): ?>
            <div class="alert alert-success animate__animated animate__flash">ลบการจองสำเร็จ!</div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"> รายการการจอง</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ชื่อผู้จอง</th>
                            <th>ข้อมูลติดต่อ</th>
                            <th>สถานะการจอง</th>
                            <th>วันที่จอง</th>
                            <th>กิจกรรม</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['b_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['u_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['u_phone']); ?></td>
                                    <td><?php echo htmlspecialchars($row['b_status']); ?></td>
                                    <td><?php echo htmlspecialchars($row['b_date']); ?></td>
                                    <td><?php echo htmlspecialchars($row['ac_name']); ?></td>
                                    <td>
                                        <a href="bookings_edit.php?id=<?php echo $row['b_id']; ?>" class="btn btn-edit btn-sm">แก้ไข</a>
                                        <a href="manage_bookings.php?delete_id=<?php echo $row['b_id']; ?>" 
                                           class="btn btn-delete btn-sm" 
                                           onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบการจองนี้?');">ลบ</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">ไม่มีข้อมูลการจอง</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ปุ่มย้อนกลับไปหน้าก่อนหน้า -->
        <a href="admin.php" class="btn btn-back mt-4">ย้อนกลับไปหน้าก่อนหน้า</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
