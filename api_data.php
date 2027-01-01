<?php
include 'db.php';
header('Content-Type: application/javascript; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

// تحويل اسم المسار العربي إلى المعرّف الذي يقرأه التصميم
$catMap = [
    'برمجة الويب' => 'web',
    'الذكاء الاصطناعي' => 'ai',
    'التصميم' => 'design',
    'العمل الحر' => 'freelance',
    'لقاءات مسجّلة' => 'meetups'
];

$courses = [];
$res = $conn->query("SELECT * FROM courses ORDER BY id DESC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $rawCat = $row['category'] ?? 'web';
        $catId = $catMap[$rawCat] ?? $rawCat;
        $type = $row['type'] ?? 'paid';
        $rawPrice = $row['price'] ?? 0;
        $priceText = ($type === 'free' || $rawPrice == 0 || $rawPrice === 'مجاناً') ? 'مجاناً' : $rawPrice . ' شيكل';

        // قراءة المحاور والدروس أو إنشاء محور افتراضي إذا كانت فارغة
        $units = isset($row['units']) ? json_decode($row['units'], true) : null;
        if (!is_array($units) || empty($units)) {
            $units = [[
                'title' => 'محتوى الدورة التدريبية',
                'lessons' => [
                    ['الدرس الأول: مقدمة وأساسيات الدورة', '15:00', 'free'],
                    ['تطبيق عملي ومشروع الدورة', 'مهمة', 'task']
                ]
            ]];
        }

        // قراءة قائمة "ماذا ستتعلم"
        $learn = isset($row['learn']) ? json_decode($row['learn'], true) : null;
        if (!is_array($learn) || empty($learn)) {
            $learn = ['تطبيق عملي ومشاريع حقيقية بإشراف مدربين مختصين', 'الحصول على شهادة معتمدة من أكاديمية مدار تك'];
        }

        $courses[] = [
            'id' => (string)$row['id'],
            'icon' => $row['icon'] ?? ($catId === 'design' ? 'uxui' : ($catId === 'ai' ? 'ai-teachers' : 'fullstack')),
            'theme' => $row['theme'] ?? ($type === 'free' ? 'lime' : 'navy'),
            'title' => $row['title'],
            'category' => $catId,
            'level' => $row['level'] ?? 'مبتدئ',
            'type' => $type,
            'price' => $priceText,
            'oldPrice' => '',
            'hours' => $row['hours'] ?? '20 ساعة',
            'schedule' => $row['schedule'] ?? '3 لقاءات أسبوعياً',
            'mode' => $row['mode'] ?? 'حضوري + أونلاين',
            'videos' => $row['videos'] ?? (($row['lessons_count'] ?? 12) . ' فيديو'),
            'trainer' => $row['trainer'] ?? ($row['instructor'] ?? 'فريق مدار تك'),
            'image' => $row['image'] ?? ($catId === 'design' ? 'assets/img/design.jpg' : 'assets/img/fullstack.jpg'),
            'partner' => $row['partner'] ?? '',
            'summary' => $row['summary'] ?? 'دورة تدريبية عملية متكاملة من أكاديمية مدار للتدريب.',
            'learn' => $learn,
            'video' => $row['video'] ?? ($row['video_url'] ?? ''),
            'units' => $units
        ];
    }
}

$certs = [];
$c_res = $conn->query("SELECT * FROM certificates");
if ($c_res) {
    while ($c = $c_res->fetch_assoc()) {
        $certs[$c['cert_code']] = [
            'name' => $c['student_name'],
            'course' => $c['course_title'],
            'hours' => $c['hours'] ?? 'معتمدة',
            'date' => $c['issue_date']
        ];
    }
}
$userRole = 'student';
if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $uRes = $conn->query("SELECT role FROM users WHERE id = $uid");
    if ($uRes && $uRow = $uRes->fetch_assoc()) {
        $userRole = $uRow['role'];
    }
}

$madarData = [
    

'user' => [
    'loggedIn' => isset($_SESSION['user_id']),
    'name' => $_SESSION['user_name'] ?? '',
    'isAdmin' => ($userRole === 'admin')
],
    'site' => [
        'name' => 'أكاديمية مدار تك',
        'address' => 'خانيونس، بجانب المحكمة الشرعية',
        'instagram' => 'https://instagram.com',
        'linkedin' => 'https://linkedin.com',
        'facebook' => 'https://facebook.com',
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
