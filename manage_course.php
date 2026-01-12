<?php  
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['admin_role'])) {
    header("Location: login.php");
    exit();
}
include('config.php');

// เพิ่มกิจกรรม
if (isset($_POST['add_course'])) {
    $course_name = $_POST['course_name'];
    $course_detail = $_POST['course_detail'];
    $course_image = $_POST['course_image'];
    $course_period = $_POST['course_period']; // รับค่าที่ผู้ใช้กรอก

    if (isset($_FILES['course_image']) && $_FILES['course_image']['error'] == 0) {
        $img_name = $_FILES['course_image']['name'];
        $img_tmp = $_FILES['course_image']['tmp_name'];

        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($_FILES['course_image']['type'], $allowed_types)) {
            echo "<div class='alert alert-danger'>โปรดเลือกไฟล์รูปภาพประเภท .jpg, .png, หรือ .gif เท่านั้น</div>";
            exit();
        }

        if ($_FILES['course_image']['size'] > 2 * 1024 * 1024) {
            echo "<div class='alert alert-danger'>ไฟล์รูปภาพใหญ่เกินไป (สูงสุด 2MB)</div>";
            exit();
        }

        $success = move_uploaded_file($img_tmp, "mypic/" . $img_name);
        if ($success) {
            $sql = "INSERT INTO course (course_name, course_detail, course_period, course_image) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $course_name, $course_detail, $course_period, $img_name);
            
            if ($stmt->execute()) {
                header("Location: manage_course.php?message=add_success");
                exit();
            } else {
                echo "<div class='alert alert-danger'>เกิดข้อผิดพลาดในการเพิ่มหลักสูตร: " . $stmt->error . "</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>ไม่สามารถอัปโหลดรูปภาพได้</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>กรุณาเลือกไฟล์รูปภาพ</div>";
    }
}

// ลบหลักสูตร
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    $stmt = $conn->prepare("SELECT course_image FROM course WHERE course_id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $img_path = "mypic/" . $row['course_image'];

    $stmt = $conn->prepare("DELETE FROM course WHERE course_id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    if (file_exists($img_path)) {
        unlink($img_path);
    }

    header("Location: manage_course.php?message=delete_success");
    exit;
}

if (isset($_SESSION['แก้ไขข้อมูลสำเร็จ'])) {
    echo '<div class="alert alert-success">' . $_SESSION['แก้ไขข้อมูลสำเร็จ'] . '</div>';
    unset($_SESSION['แก้ไขข้อมูลสำเร็จ']);
}
?>

<script>
function renderFile(event) {
  var r = new FileReader();
  r.onload = function(){
    var preview = document.getElementById('preview');
    preview.src = r.result;
  };
  r.readAsDataURL(event.target.files[0]);
}

function chkNum () {
  if(event.keyCode >=48 && event.keyCode <=57) {
      return true;
  } else { 
      return false;
  }
}

function chkChar() {
  if(event.keyCode >=48 && event.keyCode <=57) {
      return false;
  } else { 
      return true;
  }
}
</script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>📋จัดการหลักสูตร</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            background-color: #fdfaf3;
            padding: 20px;
        }
        .header {
            text-align: center;
            background-color: #5a3722;
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .table {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        th {
            background-color: #d4af37;
            color: #4a2c00;
        }
        tr:hover {
            background-color: #f5e5c0;
        }
        .btn-custom {
            background-color: #c69625;
            color: white;
        }
        .btn-delete {
            background-color: #7b3f00;
            color: white;
        }
        .btn-back {
            background-color: #a87c19;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>จัดการหลักสูตร</h1>
    </div>

    <!-- ฟอร์มเพิ่มหลักสูตร -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">เพิ่มหลักสูตรใหม่</h5>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="course_name" class="form-label">ชื่อหลักสูตร</label>
                    <input type="text" class="form-control" id="course_name" name="course_name" required>
                </div>
                <div class="mb-3">
                    <label for="course_detail" class="form-label">รายละเอียด</label>
                    <input type="text" class="form-control" id="ac_detail" name="course_detail"  required>
                </div>
                <div class="mb-3">
                    <label for="course_period" class="form-label">ระยะเวลา</label>
                    <input type="text" class="form-control" id="course_period" name="course_period" required placeholder="กรอกเป็น เช่น 2 วัน 1 คืน">
                </div>
                <div class="mb-3">
                    <label for="course_image" class="form-label">รูปภาพ</label>
                    <input type="file" class="form-control" name="course_image" accept="image/png, image/gif, image/jpeg" onchange="renderFile(event)" required>
                    <img id="preview" width="100">
                </div>
                <button type="submit" name="add_course" class="btn btn-custom">เพิ่มหลักสูตร</button>
            </form>
        </div>
    </div>

    <!-- แสดงข้อความสำเร็จ -->
    <?php if (isset($_GET['message']) && $_GET['message'] === 'add_success'): ?>
        <div class="alert alert-success">เพิ่มหลักสูตรสำเร็จ!</div>
    <?php endif; ?>

    <!-- ตารางแสดงหลักสูตร -->
    <?php
    $sql = "SELECT * FROM course";
    $result = $conn->query($sql);
    ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ลำดับ</th>
                <th>ชื่อหลักสูตร</th>
                <th>รายละเอียด</th>
                <th>ระยะเวลา</th>
                <th>รูปภาพ</th>
                <th>การจัดการ</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['course_id']; ?></td>
                        <td><?php echo $row['course_name']; ?></td>
                        <td><?php echo $row['course_detail']; ?></td>
                        <td><?php echo $row['course_period']; ?></td>
                        <td>
                            <img src="mypic/<?php echo $row['course_image']; ?>" width="100" alt="รูปกิจกรรม">
                        </td>
                        <td>
                            <a href="course_edit.php?course_id=<?php echo $row['course_id']; ?>" class="btn btn-sm btn-custom">แก้ไข</a>
                            <a href="manage_course.php?delete_id=<?php echo $row['course_id']; ?>" class="btn btn-sm btn-delete" onclick="return confirm('คุณแน่ใจว่าต้องการลบกิจกรรมนี้หรือไม่?');">ลบ</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="admin.php" class="btn btn-back mb-4">ย้อนกลับไปหน้าก่อนหน้า</a>
</div>

</body>
</html>
