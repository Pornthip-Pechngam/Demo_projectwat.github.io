<?php
$current_date = date('Y-m-d');

$activities = [
    [
        'ac_id' => 1,
        'ac_name' => 'ปฏิบัติธรรม 2 วัน 1 คืน',
        'ac_detail' => 'หลักสูตรสำหรับผู้เริ่มต้น ฝึกสติและสมาธิ',
        'ac_startdate' => '2025-03-10',
        'ac_enddate' => '2025-03-11',
        'ac_capacity' => 50,
        'ac_registered' => 20,
        'ac_image' => 'activity1.jpg'
    ],
    [  
            'ac_id' => 2,
            'ac_name' => 'ปฏิบัติธรรมวันอาทิตย์',
            'ac_detail' => 'เหมาะสำหรับผู้เริ่มต้น',
            'ac_startdate' => '2025-03-20',
            'ac_enddate' => '2025-03-20',
            'ac_capacity' => 40,
            'ac_registered' => 15,
        'ac_image' => 'activity2.jpg'
    ],
    [
            'ac_id' => 3,
            'ac_name' => 'คอร์สเจริญสติ 3 วัน',
            'ac_detail' => 'ฝึกสติแบบเข้มข้น',
            'ac_startdate' => '2025-04-01',
            'ac_enddate' => '2025-04-03',
            'ac_capacity' => 30,
            'ac_registered' => 30,
            'ac_image' => 'activity3.jpg'
        ]
];

$already_registered = false;
