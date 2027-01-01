<?php
header('Content-Type: application/javascript; charset=utf-8');
include '../../db.php';

// 1. جلب الدورات من MySQL
$courses = [];
$res = $conn->query("SELECT * FROM courses");
while($row = $res->fetch_assoc()) {
    $courses[] = [
        'id' => $row['id'],
        'icon' => $row['icon'],
        'theme' => $row['theme'],
        'title' => $row['title'],
        'category' => $row['category'],
        'level' => $row['level'],
        'type' => $row['type'],
        'code' => $row['code'],
        'price' => $row['price'],
        'hours' => $row['hours'],
        'schedule' => $row['schedule'],
        'mode' => $row['mode'],
        'videos' => $row['videos'],
        'trainer' => $row['trainer'],
        'image' => $row['image'],
        'partner' => $row['partner'],
        'summary' => $row['summary'],
        'learn' => json_decode($row['learn'], true) ?? [],
        'video' => $row['video'],
        'units' => json_decode($row['units'], true) ?? []
    ];
}

// 2. جلب الشهادات من MySQL
$certs = [];
$c_res = $conn->query("SELECT * FROM certificates");
while($c = $c_res->fetch_assoc()) {
    $certs[$c['cert_code']] = [
        'name' => $c['student_name'],
        'course' => $c['course_title'],
        'hours' => $c['hours'],
        'date' => $c['issue_date']
    ];
}

// 3. بناء كائن window.MADAR الكامل
$madarData = [
    'site' => [
        'name' => 'أكاديمية مدار تك',
        'address' => 'خانيونس، بجانب المحكمة الشرعية',
        'instagram' => 'https://www.instagram.com/madar_tech0/',
        'linkedin' => 'https://www.linkedin.com/company/madartech/',
        'facebook' => 'https://www.facebook.com/people/Madar-Tech/61585329973287/',
        'whatsapp' => 'https://wa.me',
        'monthlyPrice' => '80',
        'currency' => 'شيكل'
    ],
    'categories' => [
        ['id' => 'web', 'icon3d' => 'frontend', 'icon' => '</>', 'name' => 'برمجة الويب', 'desc' => 'Front-End، Back-End وFull Stack من الصفر للاحتراف.'],
        ['id' => 'ai', 'icon3d' => 'robot', 'icon' => 'AI', 'name' => 'الذكاء الاصطناعي', 'desc' => 'أدوات AI عملية للشغل والتعليم والإنتاجية.'],
        ['id' => 'design', 'icon3d' => 'uxui', 'icon' => 'UX', 'name' => 'التصميم', 'desc' => 'تصميم واجهات وتجربة مستخدم ببرامج احترافية.'],
        ['id' => 'freelance', 'icon3d' => 'coin', 'icon' => '$', 'name' => 'العمل الحر', 'desc' => 'كيف تبني بورتفوليو وتلاقي أول عميل أونلاين.'],
        ['id' => 'meetups', 'icon3d' => 'architecture', 'icon' => '{ }', 'name' => 'لقاءات مسجّلة', 'desc' => 'تسجيلات لقاءات مدار المفتوحة على Zoom وMeet.']
    ],
    'courses' => $courses,
    'certificates' => (object)$certs
];
?>
window.MADAR = <?= json_encode($madarData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>;
