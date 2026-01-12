<?php 
include 'config.php';

if (isset($_GET['ac_id'])) {
    $ac_id = intval($_GET['ac_id']); // ป้องกัน SQL Injection ด้วยการแปลงเป็นตัวเลข

    // ลบข้อมูลใน booking ที่อ้างอิงถึง ac_id ก่อน
    $sql_booking = "DELETE FROM booking WHERE ac_id = ?";
    $stmt_booking = $conn->prepare($sql_booking);
    $stmt_booking->bind_param("i", $ac_id);
    $stmt_booking->execute();

    // SQL ลบกิจกรรม
    $sql_activity = "DELETE FROM activity WHERE ac_id = ?";
    $stmt_activity = $conn->prepare($sql_activity);
    $stmt_activity->bind_param("i", $ac_id);

    if ($stmt_activity->execute()) {
        // ลบสำเร็จ แสดง alert และเด้งกลับ
        echo "<script>
                alert('✅ ลบกิจกรรมสำเร็จ');
                window.location.href = 'manage_activity.php';
              </script>";
        exit();
    } else {
        // ถ้ามีข้อผิดพลาดในการลบ
        echo "<script>
                alert('❌ เกิดข้อผิดพลาดในการลบกิจกรรม');
                window.location.href = 'manage_activity.php';
              </script>";
        exit();
    }
} else {
    // ถ้าไม่มี ac_id ส่งมา
    echo "<script>
            alert('❌ ไม่พบกิจกรรมที่ต้องการลบ');
            window.location.href = 'manage_activity.php';
          </script>";
    exit();
}

$conn->close();
?>
