<?php
session_start();

// ถ้ายังไม่ได้ login ส่งกลับไปหน้า login
if ($_SESSION['admin_role'] !== 'admin' && $_SESSION['admin_role'] !== 'superadmin') {
    header("Location: admin_login.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | วัดอุดมรังสี</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="mystyle.css">
</head>

<body class="body-background"> 
    <!-- Header Section -->
    <section class="header-section py-4">
        <div class="container position-relative text-white">
            <!-- Admin Name + Logout Button on Top Right -->
            <div class="position-absolute top-0 end-0 pe-3 pt-2 d-flex align-items-center">
                <span class="me-3 text-white">👤: <strong><?= $_SESSION['admin_name']; ?></strong></span>
                <a href="admin_logout.php" class="btn btn-danger btn-sm">ออกจากระบบ</a>
            </div>

            <!-- Centered Title and Welcome Message -->
            <div class="text-center">
                <h1 class="text-white">Admin Panel</h1>
                <p class="text-white">ยินดีต้อนรับสู่แดชบอร์ดของ <strong>วัดอุดมรังสี</strong></p>
            </div>
        </div>
    </section>



    <!-- Dashboard Section -->
    <section class="admin-dashboard">
        <div class="container">
            <div class="row g-4">
                        <div class="col-lg-4 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">จัดการหลักสูตร</h5>
                                    <p class="card-text">เพิ่ม แก้ไข หรือลบหลักสูตรต่างๆ</p>
                                    <a href="manage_course.php" class="btn btn-custom">ไปที่หน้าจัดการ</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">จัดการกิจกรรม</h5>
                                    <p class="card-text">เพิ่ม แก้ไข หรือลบกิจกรรมต่างๆ ที่จะจัดขึ้นที่วัด</p>
                                    <a href="manage_activity.php" class="btn btn-custom">ไปที่หน้าจัดการ</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">ตรวจสอบข้อมูลการดาวน์โหลด</h5>
                                    <p class="card-text">ดูข้อมูลการดาวน์โหลดใบประกาศของสมาชิกในเว็บไซต์</p>
                                    <a href="admin_certificates.php" class="btn btn-custom">ไปที่หน้าจัดการ</a>
                                </div>
                            </div>
                        </div>
                        <?php if ($_SESSION['role'] === 'admin') { ?><div class="col-lg-2 col-md-6"></div>   <?php } ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">จัดการการจอง</h5>
                                    <p class="card-text">ดูหรือแก้ไขการจองคิวปฏิบัติธรรม</p>
                                    <a href="manage_bookings.php" class="btn btn-custom">ไปที่หน้าจัดการ</a>
                                </div>
                            </div>
                        </div>           
                      
                        <div class="col-lg-4 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">จัดการข้อมูลสมาชิก</h5>
                                    <p class="card-text">ดูข้อมูลสมาชิกและจัดการการเข้าถึงของสมาชิกในเว็บไซต์</p>
                                    <a href="manage_users.php" class="btn btn-custom">ไปที่หน้าจัดการ</a>
                                </div>
                            </div>
                        </div>
                    <?php if ($_SESSION['role'] === 'superadmin') { ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">จัดการข้อมูลแอดมิน</h5>
                                    <p class="card-text">ดูหรือแก้ไข ข้อมูลแอดมิน</p>
                                    <a href="manage_admin.php" class="btn btn-custom">ไปที่หน้าจัดการ</a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="col-lg-2 col-md-6"></div>

                </div>
        </div>
    </section>
</body>

</html>