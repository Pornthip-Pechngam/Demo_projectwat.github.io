<?php 
session_start();
header("Cache-Control: no-cache, must-revalidate");

if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_role'])) {
    header("Location: login.php");
    exit();
}
include('config.php');

if (isset($_GET['ac_id']) && is_numeric($_GET['ac_id'])) {
    $ac_id = intval($_GET['ac_id']);
} else {
    header("Location: manage_activity.php");
    exit();
}

$stmt = $conn->prepare("SELECT ac_name, ac_startdate, ac_enddate, ac_period, ac_detail, ac_image FROM activity WHERE ac_id = ?");
$stmt->bind_param("i", $ac_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: activity_edit.php");
    exit;
}

$activity = $result->fetch_assoc();
$stmt->close();

$error = "";
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ac_name = trim($_POST["ac_name"]);
    $ac_startdate = trim($_POST["ac_startdate"]);
    $ac_enddate = trim($_POST["ac_enddate"]);
    $ac_period = trim($_POST["ac_period"]);
    $ac_detail = trim($_POST["ac_detail"]);
    $image_error = ""; // Error for image upload

    // File upload handling
    if (isset($_FILES['ac_image']) && $_FILES['ac_image']['error'] == 0) {
        $image_tmp_name = $_FILES['ac_image']['tmp_name'];
        $image_name = basename($_FILES['ac_image']['name']);
        $image_extension = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $valid_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($image_extension, $valid_extensions)) {
            // Generate new file name to prevent conflicts
            $new_image_name = uniqid('ac_image_', true) . '.' . $image_extension;
            $target_directory = 'mypic/' . $new_image_name;

            // Delete old image if it exists
            if (!empty($activity['ac_image']) && file_exists('mypic/' . $activity['ac_image'])) {
                unlink('mypic/' . $activity['ac_image']); // Delete old image
            }

            // Move the uploaded file to the target directory
            if (move_uploaded_file($image_tmp_name, $target_directory)) {
                $ac_image = $new_image_name; // Set new image name
            } else {
                $image_error = "ไม่สามารถอัปโหลดรูปภาพได้";
            }
        } else {
            $image_error = "รูปภาพที่อัปโหลดไม่รองรับประเภทไฟล์";
        }
    } else {
        $ac_image = $activity['ac_image']; // Keep existing image if no new one is uploaded
    }

    if (!empty($ac_name) && !empty($ac_startdate) && !empty($ac_enddate) && !empty($ac_period) && !empty($ac_detail)) {
        $stmt = $conn->prepare("UPDATE activity SET ac_name = ?, ac_startdate = ?, ac_enddate = ?, ac_period = ?, ac_detail = ?, ac_image = ? WHERE ac_id = ?");
        $stmt->bind_param("ssssssi", $ac_name, $ac_startdate, $ac_enddate, $ac_period, $ac_detail, $ac_image, $ac_id);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "อัปเดตกิจกรรมเรียบร้อยแล้ว";
            header("Location: manage_activity.php");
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
    <title>แก้ไขกิจกรรม: <?php echo htmlspecialchars($activity['ac_name']); ?> | วัดอุดมรังสี</title>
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
            background: #fdf1e4;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-out;
        }

        .btn-custom {
            background-color: #f1c40f;
            color: white;
            font-weight: bold;
        }

        .btn-custom:hover {
            background-color: #e67e22;
        }

        .btn-back {
            background-color: rgb(244, 232, 200);
            color: #5a2f00;
        }

        .btn-back:hover {
            background-color: #d4a437;
        }

        .form-label {
            color: #6c4f37;
        }

        .alert {
            background-color: #f8d7da;
            color: #721c24;
        }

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
    <h1 class="text-center mb-4">แก้ไขกิจกรรม</h1>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if (!empty($image_error)): ?>
        <div class="alert alert-danger"><?php echo $image_error; ?></div>
    <?php endif; ?>
    <form method="post" action="" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="ac_name" class="form-label">ชื่อกิจกรรม</label>
            <input type="text" class="form-control" id="ac_name" name="ac_name" value="<?php echo htmlspecialchars($activity['ac_name']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="ac_startdate" class="form-label">วันที่เริ่มต้น</label>
            <input type="date" class="form-control" id="ac_startdate" name="ac_startdate" value="<?php echo htmlspecialchars($activity['ac_startdate']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="ac_enddate" class="form-label">วันที่สิ้นสุด</label>
            <input type="date" class="form-control" id="ac_enddate" name="ac_enddate" value="<?php echo htmlspecialchars($activity['ac_enddate']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="ac_period" class="form-label">ระยะเวลา (วัน)</label>
            <input type="text" class="form-control" id="ac_period" name="ac_period" value="<?php echo htmlspecialchars($activity['ac_period']); ?>" readonly required>
        </div>
        <div class="mb-3">
            <label for="ac_detail" class="form-label">คำอธิบาย</label>
            <textarea class="form-control" id="ac_detail" name="ac_detail" required><?php echo htmlspecialchars($activity['ac_detail']); ?></textarea>
        </div>
        <div class="mb-3">
            <label for="ac_image" class="form-label">อัปโหลดรูปภาพ</label>
            <input type="file" class="form-control" id="ac_image" name="ac_image">
            <?php if (!empty($activity['ac_image'])): ?>
                <div class="mt-2">
                    <img src="mypic/<?php echo htmlspecialchars($activity['ac_image']); ?>" alt="Current Image" width="100">
                    <p>รูปภาพปัจจุบัน</p>
                </div>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-custom w-100">บันทึกการเปลี่ยนแปลง</button>
    </form>
    <div class="mt-3">
        <a href="manage_activity.php" class="btn btn-back w-100">ย้อนกลับไปหน้าก่อนหน้า</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
