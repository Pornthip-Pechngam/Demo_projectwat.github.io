<?php 
session_start();
header("Cache-Control: no-cache, must-revalidate");

if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_role'])) {
    header("Location: login.php");
    exit();
}
include('config.php');

if (isset($_GET['course_id']) && is_numeric($_GET['course_id'])) {
    $course_id = intval($_GET['course_id']);
} else {
    header("Location: manage_course.php");
    exit();
}

// ดึงข้อมูลหลักสูตร
$stmt = $conn->prepare("SELECT course_name, course_period, course_detail, course_image FROM course WHERE course_id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: course_edit.php");
    exit;
}

$course = $result->fetch_assoc();
$stmt->close();

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_name = trim($_POST["course_name"]);
    $course_period = trim($_POST["course_period"]);
    $course_detail = trim($_POST["course_detail"]);
    
    $img_name = $course['course_image']; // ใช้ชื่อภาพเดิมหากไม่ได้อัปโหลดใหม่

    // ตรวจสอบการอัปโหลดรูปภาพใหม่
    if (isset($_FILES['course_image']) && $_FILES['course_image']['error'] == 0) {
        $img_tmp = $_FILES['course_image']['tmp_name'];
        $img_name = $_FILES['course_image']['name'];

        // ลบรูปภาพเดิมหากมีการอัปโหลดใหม่
        $img_path = "mypic/" . $course['course_image'];
        if (file_exists($img_path)) {
            unlink($img_path);
        }

        // ตรวจสอบประเภทไฟล์
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($_FILES['course_image']['type'], $allowed_types)) {
            $error = "โปรดเลือกไฟล์รูปภาพประเภท .jpg, .png, หรือ .gif เท่านั้น";
        }

        // ขนาดไฟล์ไม่เกิน 2MB
        if ($_FILES['course_image']['size'] > 2 * 1024 * 1024) {
            $error = "ไฟล์รูปภาพใหญ่เกินไป (สูงสุด 2MB)";
        }

        // ย้ายไฟล์ไปที่โฟลเดอร์ mypic
        if ($error == "") {
            move_uploaded_file($img_tmp, "mypic/" . $img_name);
        }
    }

    // อัปเดตข้อมูลหลักสูตร
    if (empty($error) && !empty($course_name) && !empty($course_period) && !empty($course_detail)) {
        $stmt = $conn->prepare("UPDATE course SET course_name = ?, course_period = ?, course_detail = ?, course_image = ? WHERE course_id = ?");
        $stmt->bind_param("ssssi", $course_name, $course_period, $course_detail, $img_name, $course_id);

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "อัปเดตกิจกรรมเรียบร้อยแล้ว";
            header("Location: manage_course.php");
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
    <title>แก้ไขกิจกรรม: <?php echo htmlspecialchars($course['course_name']); ?> | วัดอุดมรังสี</title>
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
    <h1 class="text-center mb-4">แก้ไขหลักสูตร</h1>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="course_name" class="form-label">ชื่อกิจกรรม</label>
            <input type="text" class="form-control" id="course_name" name="course_name" value="<?php echo htmlspecialchars($course['course_name']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="course_period" class="form-label">ระยะเวลา (วัน)</label>
            <input type="text" class="form-control" id="course_period" name="course_period" value="<?php echo htmlspecialchars($course['course_period']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="course_detail" class="form-label">คำอธิบาย</label>
            <textarea class="form-control" id="course_detail" name="course_detail" required><?php echo htmlspecialchars($course['course_detail']); ?></textarea>
        </div>
        
        <div class="mb-3">
            <label for="course_image" class="form-label">รูปภาพ</label>
            <input type="file" class="form-control" name="course_image" id="course_image" accept="image/png, image/gif, image/jpeg" onchange="previewImage(event)">
        </div>
        
        <!-- ตัวอย่างรูปภาพ -->
        <div class="mb-3">
            <label class="form-label">ตัวอย่างรูปภาพ</label>
            <img id="image_preview" src="mypic/<?php echo htmlspecialchars($course['course_image']); ?>" alt="Image preview" class="img-thumbnail" style="max-width: 200px;">
        </div>

        <button type="submit" class="btn btn-custom w-100">บันทึกการเปลี่ยนแปลง</button>
    </form>
    <div class="mt-3">
        <a href="manage_course.php" class="btn btn-back w-100">ย้อนกลับไปหน้าก่อนหน้า</a>
    </div>
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const reader = new FileReader();
        
        // เมื่อโหลดไฟล์เสร็จแล้วให้แสดงตัวอย่าง
        reader.onload = function(e) {
            const preview = document.getElementById('image_preview');
            preview.src = e.target.result;
            preview.style.display = 'block'; // แสดงรูปภาพ
        };
        
        // อ่านไฟล์ที่เลือก
        if (file) {
            reader.readAsDataURL(file);
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
