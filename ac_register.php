<?php   
// เชื่อมต่อฐานข้อมูล
include 'config.php';

// ตรวจสอบว่าได้รับค่า ac_id จาก URL หรือไม่
if (isset($_GET['ac_id'])) {
    $ac_id = $_GET['ac_id'];
    
    // ตรวจสอบว่า user ได้ลงชื่อเข้าใช้หรือยัง
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header("Location: u_login.php");
        exit();
    }

    // คิวรีข้อมูลกิจกรรม
    $query = "SELECT * FROM activity WHERE ac_id = ?";
    $stmt = $conn->prepare($query);
    if ($stmt === false) {
        die('Error in preparing query: ' . $conn->error); // แสดงข้อผิดพลาดหากคำสั่งเตรียมล้มเหลว
    }

    $stmt->bind_param("i", $ac_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // ตรวจสอบว่ามีกิจกรรมตามที่ระบุ
    if ($result->num_rows > 0) {
        $activity = $result->fetch_assoc();

        // ตรวจสอบว่าไม่ให้ลงทะเบียนหากกิจกรรมเต็มหรือหมดเขต
        if ($activity['ac_capacity'] == $activity['ac_registered']) {
            echo "<p>กิจกรรมเต็มแล้ว</p>";
            exit();
        }
        if ($activity['ac_enddate'] < date('Y-m-d')) {
            echo "<p>หมดเขตการสมัครแล้ว</p>";
            exit();
        }

        // ตรวจสอบการลงทะเบียนของผู้ใช้ในกิจกรรมนี้
        $user_id = $_SESSION['user_id']; // ผู้ใช้งานที่ลงทะเบียน
        $check_booking_query = "SELECT * FROM booking WHERE u_id = ? AND ac_id = ?";
        $stmt_check = $conn->prepare($check_booking_query);
        if ($stmt_check === false) {
            die('Error in preparing query: ' . $conn->error); // แสดงข้อผิดพลาดหากคำสั่งเตรียมล้มเหลว
        }

        $stmt_check->bind_param("ii", $user_id, $ac_id);
        $stmt_check->execute();
        $booking_result = $stmt_check->get_result();
        
        if ($booking_result->num_rows > 0) {


            echo '
    <div class="alert alert-warning text-center" role="alert" 
        style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
            padding: 100px; font-size: 2.5rem; z-index: 9999;
            width: 90%; max-width: 1000px; border-radius: 30px; 
            box-shadow: 0 0 30px rgba(0,0,0,0.5); font-weight: bold;">
        <h1 class="alert-heading mb-4" style="font-size: 4rem;">🚨คุณได้ลงทะเบียนไว้แล้ว🚨</h1>
        <hr style="border-top: 5px solid white;">
        <p class="mb-3">ระบบกำลังนำคุณกลับไปยังหน้าหลักใน <span id="countdown">3</span> วิ...</p>
    </div>

    <script>
        let timeLeft = 3;
        const countdownEl = document.getElementById("countdown");
        const countdownInterval = setInterval(() => {
            timeLeft--;
            countdownEl.textContent = timeLeft;
            if (timeLeft <= 0) {
                clearInterval(countdownInterval);
            }
        }, 1000);
    </script>
';
header("refresh:3;url=index.php");



        }

        // การลงทะเบียนของผู้ใช้
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // คิวรีเพื่อเพิ่มการลงทะเบียน
            $insert_query = "INSERT INTO booking (u_id, ac_id, b_status, b_date) VALUES (?, ?, 'การจองเสร็จสิ้น', NOW())";
            $stmt = $conn->prepare($insert_query);
            if ($stmt === false) {
                die('Error in preparing query: ' . $conn->error); // แสดงข้อผิดพลาดหากคำสั่งเตรียมล้มเหลว
            }

            $stmt->bind_param("ii", $user_id, $ac_id); // Binding ค่า u_id (ผู้ใช้) และ ac_id (กิจกรรม)
            if ($stmt->execute()) { // หากการลงทะเบียนสำเร็จ
                // เพิ่มจำนวนผู้ที่ลงทะเบียน
                $update_query = "UPDATE activity SET ac_registered = ac_registered + 1 WHERE ac_id = ?";
                $stmt = $conn->prepare($update_query);
                if ($stmt === false) {
                    die('Error in preparing query: ' . $conn->error); // แสดงข้อผิดพลาดหากคำสั่งเตรียมล้มเหลว
                }

                $stmt->bind_param("i", $ac_id); // Binding ค่า ac_id (กิจกรรม)
                $stmt->execute();
                
                echo ' 
                    <div class="alert alert-success text-center" role="alert" 
                        style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
                            padding: 100px; font-size: 2.5rem; z-index: 9999;
                            width: 90%; max-width: 1000px; border-radius: 30px; 
                            box-shadow: 0 0 30px rgba(0,0,0,0.5);">
                        <h1 class="alert-heading mb-4" style="font-size: 4rem;">✅ ลงทะเบียนสำเร็จ!</h1>
                        <hr style="border-top: 5px solid white;">
                        <p class="mb-0">🙏 ขอขอบคุณที่ลงทะเบียนเข้าร่วมกิจกรรมกับเรา</p>
                        <p class="mb-0">ระบบกำลังนำคุณกลับไปยังหน้าหลักใน <span id="countdown">3</span> วิ...</p>
                    </div>

                    <script>
                        let timeLeft = 3;
                        const countdownEl = document.getElementById("countdown");
                        const countdownInterval = setInterval(() => {
                            timeLeft--;
                            countdownEl.textContent = timeLeft;
                            if (timeLeft <= 0) {
                                clearInterval(countdownInterval);
                                window.location.href = "index.php"; // เปลี่ยนหน้าเมื่อถึงเวลา
                            }
                        }, 1000);
                    </script>
                ';


            } else {
                echo "<p>เกิดข้อผิดพลาดในการลงทะเบียน</p>";
            }
        }
    } else {
        echo "<p>ไม่พบกิจกรรม</p>";
    }
} else {
    echo "<p>ไม่พบกิจกรรมที่คุณต้องการลงทะเบียน</p>";
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลงทะเบียนกิจกรรม</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('mypic/พื้นหลัง.png');
            background-size: cover;
            background-position: center;
            color: #fff;
            font-family: 'Sarabun', sans-serif;
        }
        .container {
            background-color: rgba(101, 67, 33, 0.8);
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
        }
        h2 {
            color: #ffd700;
            font-family: 'Sarabun', sans-serif;
            font-size: 3rem;
            margin-bottom: 30px;
        }
        .btn-success {
            background-color: #8d6e63;
            border-color: #8d6e63;
            padding: 15px 25px;
            font-size: 1.2rem;
            font-weight: bold;
            border-radius: 50px;
        }
        .btn-success:hover {
            background-color: #7f5f47;
            border-color: #7f5f47;
        }
    </style>
</head>
<body>
    <div class="container mt-5">

    <div class="text-end mt-4">
        <a href="u_booking.php?course_id=<?php echo $activity['course_id']; ?>" class="btn btn-secondary">⬅ ย้อนกลับ</a>
    </div>


        <h2 class="text-center">ยืนยันลงทะเบียนเข้าร่วมกิจกรรม</h2>
        
        <!-- แสดงข้อมูลกิจกรรม -->
        <div class="mb-4 text-center">
            <img src="mypic/<?php echo $activity['ac_image']; ?>" alt="<?php echo $activity['ac_name']; ?>" class="img-fluid mb-3" style="max-width: 500px; border-radius: 15px;">
            <h3><?php echo $activity['ac_name']; ?></h3>
            <p><strong>วันที่เริ่ม:</strong> <?php echo $activity['ac_startdate']; ?></p>
            <p><strong>วันที่สิ้นสุด:</strong> <?php echo $activity['ac_enddate']; ?></p>
            <p><strong>รายละเอียด:</strong> <?php echo $activity['ac_detail']; ?></p>
            <p><strong>ระยะเวลา:</strong> <?php echo $activity['ac_period']; ?></p>
        </div>
        
        <!-- ฟอร์มลงทะเบียน -->
        <form method="POST" class="text-center">
            <button type="submit" class="btn btn-success">ลงทะเบียนเข้าร่วมกิจกรรม</button>
        </form>

        
    </div>
</body>
</html>
