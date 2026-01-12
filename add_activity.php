<?php
session_start();
include('config.php');

// ถ้ากดปุ่มบันทึก
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ac_name = $_POST['ac_name'];
    $ac_detail = $_POST['ac_detail'];
    $ac_capacity = intval($_POST['ac_capacity']);
    $ac_startdate = $_POST['ac_startdate'];
    $ac_enddate = $_POST['ac_enddate'];
    $course_id = $_POST['course_id'];

    if (isset($_FILES['ac_image']) && $_FILES['ac_image']['error'] == 0) {
        $image_name = basename($_FILES["ac_image"]["name"]);
        $target_dir = "uploads/";
        $target_file = $target_dir . time() . "_" . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($imageFileType, $allowed_types)) {
            $error = "ไฟล์รูปภาพต้องเป็นนามสกุล JPG, JPEG, PNG หรือ GIF เท่านั้นค่ะ";
        } else {
            move_uploaded_file($_FILES["ac_image"]["tmp_name"], $target_file);
        }
    } else {
        $error = "กรุณาเลือกรูปภาพค่ะ";
    }

    if (empty($ac_name) || empty($ac_detail) || empty($ac_capacity) || empty($ac_startdate) || empty($ac_enddate) || empty($course_id) || empty($target_file)) {
        $error = "กรุณากรอกข้อมูลให้ครบทุกช่องค่ะ";
    } else if (strtotime($ac_enddate) < strtotime($ac_startdate)) {
        $error = "วันที่สิ้นสุดต้องไม่น้อยกว่าวันเริ่มกิจกรรมค่ะ";
    } else {
        $stmt = $conn->prepare("INSERT INTO activity (ac_name, ac_detail, ac_capacity, ac_startdate, ac_enddate, course_id, ac_image) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssissis", $ac_name, $ac_detail, $ac_capacity, $ac_startdate, $ac_enddate, $course_id, $target_file);

        if ($stmt->execute()) {
            header("Location: manage_activity.php?msg=add_success");
            exit();
        } else {
            $error = "เกิดข้อผิดพลาดในการบันทึก กรุณาลองใหม่ค่ะ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>เพิ่มกิจกรรมใหม่</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #fff8e1;
            /* สีพื้นเหลืองอ่อน */
            font-family: 'Sarabun', sans-serif;
        }

        .container {
            margin-top: 50px;
            max-width: 700px;
        }

        .card {
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(251, 192, 45, 0.4);
            padding: 20px;
            border: 1px solid #ffecb3;
        }

        h1 {
            color: #f9a825;
            /* เหลืองเข้ม */
            margin-bottom: 20px;
        }

        label {
            color: #795548;
            /* น้ำตาลนิดๆ */
            font-weight: 600;
        }
        .btn-secondary {
            background-color: #ffe082;
            border: none;
            color: #5d4037;
        }

        .btn-secondary:hover {
            background-color: #ffca28;
            color: #fff;
        }

        .btn-success {
            background-color: #ffe0b2;
            /* ครีมอมเหลือง */
            color: #5d4037;
            border: none;
            font-weight: bold;
            padding: 8px 16px;
            /* ปรับขนาดปุ่มให้เหมือน a */
            font-size: 16px;
            border-radius: 5px;
            text-decoration: none;
            /* สำหรับป้องกันเส้นใต้ของ a */
        }

        .btn-success:hover {
            background-color: #ffcc80;
            color: #5d4037;
        }

        /* ทำให้ปุ่ม button กับ a กดแล้วรู้สึกเหมือนกัน */
        .btn-success:focus {
            box-shadow: none;
            outline: none;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card">
            <h1 class="text-center">เพิ่มกิจกรรมใหม่</h1>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="add_activity.php" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="ac_name" class="form-label">ชื่อกิจกรรม</label>
                    <input type="text" class="form-control" id="ac_name" name="ac_name" required>
                </div>

                <div class="mb-3">
                    <label for="ac_detail" class="form-label">รายละเอียดกิจกรรม</label>
                    <textarea class="form-control" id="ac_detail" name="ac_detail" rows="4" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="ac_capacity" class="form-label">จำนวนผู้เข้าร่วม (รับทั้งหมด)</label>
                    <input type="number" class="form-control" id="ac_capacity" name="ac_capacity" min="1" required>
                </div>

                <div class="mb-3">
                    <label for="ac_startdate" class="form-label">วันที่เริ่มกิจกรรม</label>
                    <input type="date" class="form-control" id="ac_startdate" name="ac_startdate" required onchange="checkDate()">
                </div>

                <div class="mb-3">
                    <label for="ac_enddate" class="form-label">วันที่สิ้นสุดกิจกรรม</label>
                    <input type="date" class="form-control" id="ac_enddate" name="ac_enddate" required onchange="checkDate()">
                </div>

                <div class="mb-3">
                    <label for="course_id" class="form-label">ชื่อหลักสูตร</label>
                    <select name="course_id" class="form-control" required>
                        <option value="">-- กรุณาเลือกหลักสูตร --</option>
                        <?php
                        $course_sql = "SELECT * FROM course";
                        $course_result = $conn->query($course_sql);
                        while ($row = $course_result->fetch_assoc()) {
                            echo "<option value='{$row['course_id']}'>{$row['course_name']} ({$row['course_detail']})</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="ac_image" class="form-label">รูปภาพ</label>
                    <input type="file" class="form-control" name="ac_image" id="ac_image" accept="image/png, image/gif, image/jpeg" onchange="renderFile(event)" required>
                    <img id="preview" width="100" style="margin-top:10px;">
                </div>

                <div class="d-flex justify-content-between">
                    <a href="manage_activity.php" class="btn btn-secondary">กลับ</a>
                    <button type="submit" class="btn btn-success">บันทึกกิจกรรม</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ฟังก์ชันเช็กวันที่ฝั่ง client
        function checkDate() {
            const startDate = document.getElementById('ac_startdate').value;
            const endDate = document.getElementById('ac_enddate').value;

            if (startDate && endDate) {
                if (endDate < startDate) {
                    alert("❗ วันที่สิ้นสุดต้องไม่น้อยกว่าวันเริ่มกิจกรรมค่ะ");
                    document.getElementById('ac_enddate').value = "";
                }
            }
        }

        // แสดง preview รูปที่เลือก
        function renderFile(event) {
            const output = document.getElementById('preview');
            output.src = URL.createObjectURL(event.target.files[0]);
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>