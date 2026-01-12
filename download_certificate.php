<?php
session_start();
include 'config.php';

require_once('TCPDF-main/tcpdf.php'); // อย่าลืมเปลี่ยน path ให้ถูกต้อง

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('กรุณาเข้าสู่ระบบก่อน'); window.location.href='u_login.php';</script>";
    exit();
}

// ตรวจสอบว่ามีการส่ง b_id มาหรือไม่
if (!isset($_GET['b_id'])) {
    echo "<script>alert('ไม่พบข้อมูลใบจอง'); window.location.href='u_profile.php';</script>";
    exit();
}

$b_id = $_GET['b_id'];
$user_id = $_SESSION['user_id'];

// ดึงข้อมูลการจองและกิจกรรม
$sql = "SELECT b.*, a.ac_id, a.ac_name, a.ac_startdate, a.ac_enddate, c.course_id, c.course_name, u.u_name 
        FROM booking b
        JOIN activity a ON b.ac_id = a.ac_id
        JOIN course c ON a.course_id = c.course_id
        JOIN users u ON b.u_id = u.u_id
        WHERE b.b_id = ? AND b.u_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $b_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<script>alert('ไม่พบข้อมูลใบจองนี้'); window.location.href='u_profile.php';</script>";
    exit();
}

// ✅ ดึงค่า ac_id และ course_id มาเก็บในตัวแปร เพื่อใช้ต่อ
$activity_id = $data['ac_id'];
$course_id = $data['course_id'];

function formatDateThai($dateStr) {
    $months = [
        "", "มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน",
        "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม"
    ];
    $timestamp = strtotime($dateStr);
    $day = date("j", $timestamp);
    $month = $months[date("n", $timestamp)];
    $year = date("Y", $timestamp) + 543;
    return "$day $month $year";
}

// กำหนดค่าให้ตัวแปร start และ end
$start = formatDateThai($data['ac_startdate']);
$end = formatDateThai($data['ac_enddate']);


// สร้างใบประกาศนียบัตรด้วย TCPDF (A5 แนวนอน)
$pdf = new TCPDF('L', 'mm', 'A5', true, 'UTF-8', false);
$pdf->SetMargins(0, 0, 0); // ไม่มีขอบ
$pdf->SetAutoPageBreak(false, 0); // ไม่ตัดอัตโนมัติ

$pdf->AddPage();

// ใส่ภาพพื้นหลัง (แนะนำให้ใช้ขนาดพอดีกับ A5 แนวนอน เช่น 210x148 มม.)
$pdf->Image('2.png', 0, 0, 210, 148, '', '', '', false, 0, '', false, false, 0);

$pdf->setPageMark(); // ตั้ง marker ให้ TCPDF รู้ว่าเนื้อหาจะเริ่มหลังภาพ

// ตั้งค่าฟอนต์ (แนะนำให้มีฟอนต์ thsarabunnew.ttf ในระบบด้วย)
$pdf->SetFont('thsarabunnew', '', 17);

$cer_date = date('Y-m-d');

// เนื้อหาใบประกาศ
$html = '
<style>
    h1 { font-size: 30pt; margin: 0; line-height: 0.5; }
    h2 { font-size: 25pt; margin: 0; font-weight: bold; line-height: 0.5; }
    p { font-size: 16pt; margin: 2px 0; line-height: 0.1; }
    .signature p { font-size: 14pt; margin: 1px 0; line-height: 0.5; }
</style>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr><td height="60"></td></tr>
    <tr>
        <td align="center">
            <h3>วัดอุดมรังสี</h3>
            <h3>ขอมอบเกียรติบัตรฉบับนี้เพื่อแสดงว่า</h3>
            <h1>' . htmlspecialchars($data['u_name']) . '</h1>
            <p>ได้เข้าร่วมกิจกรรม “' . htmlspecialchars($data['ac_name']) . '”</p>
            <p>ในหลักสูตร “' . htmlspecialchars($data['course_name']) . '”</p>
            <p>ระหว่างวันที่ ' . $start . ' ถึง ' . $end . '</p>
            <p>ขอให้เจริญด้วยอายุวรรณะ สุขะ พละ เจริญในธรรมเป็นนิตย์ยิ่งเทอญ</p>
            <p>ให้ไว้ ณ วันที่ ' . formatDateThai($cer_date) . '</p>
            <p></p>
            <p></p>
            
                <p>ลายเซ็น..........................................</p>
                <p>พระครูอุดมปัญญาธร</p>
                <p>เจ้าอาวาสวัดอุดมรังสี</p>
          
        </td>
    </tr>
</table>
';






// ใส่ HTML ลง PDF
$pdf->writeHTML($html, true, false, true, false, '');

// ✅ ตั้งชื่อไฟล์แบบไม่ซ้ำกัน
$filename = "certificate_" . $user_id . "_" . $activity_id . "_" . date("Ymd_His") . ".pdf";
$filepath = __DIR__ . "/certificates/" . $filename;

// ✅ บันทึกไฟล์ลงในโฟลเดอร์
$pdf->Output($filepath, 'F');

// ✅ เพิ่มข้อมูลลงตาราง certificate

$cer_status = 'เสร็จสมบูรณ์';
$cer_image = "certificates/" . $filename;

$check = $conn->prepare("SELECT * FROM certificate WHERE u_id = ? AND ac_id = ?");
$check->bind_param("ii", $user_id, $activity_id);
$check->execute();
$check_result = $check->get_result();

if ($check_result->num_rows == 0) {
    $insert = $conn->prepare("INSERT INTO certificate (u_id, course_id, ac_id, cer_date, cer_status, cer_image)
                              VALUES (?, ?, ?, ?, ?, ?)");
    $insert->bind_param("iiisss", $user_id, $course_id, $activity_id, $cer_date, $cer_status, $cer_image);
    $insert->execute();
}

// ✅ ให้ดาวน์โหลดไฟล์ทันที
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
readfile($filepath);
exit();
?>

exit();
?>
