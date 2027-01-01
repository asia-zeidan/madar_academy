<?php
include 'db.php';

$msg = '';
$msg_type = 'ok';
$active_tab = $_GET['tab'] ?? 'add-course';

// حماية لوحة الإدارة
if (isset($_POST['admin_pass']) && hash_equals('Madar@2026', (string)$_POST['admin_pass'])) {
    $_SESSION['is_admin'] = true;
}

$is_db_admin = false;
if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $uRes = $conn->query("SELECT role FROM users WHERE id = $uid");
    if ($uRes && $uRow = $uRes->fetch_assoc()) {
        $is_db_admin = ($uRow['role'] === 'admin');
    }
}

if (!isset($_SESSION['is_admin']) && !$is_db_admin) {
    ?>
    <!doctype html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>دخول الإدارة - أكاديمية مدار تك</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
        <header id="site-header"></header>
        <section class="page-hero center">
            <div class="container">
                <h1>لوحة تحكم الإدارة</h1>
                <p>منطقة مخصصة لمشرفي أكاديمية مدار تك فقط.</p>
            </div>
        </section>
        <main class="container section" style="max-width:440px;">
            <form method="POST" style="background:#fff; padding:28px; border-radius:16px; border:1px solid #e2e8f0;">
                <label style="display:block; font-weight:700; margin-bottom:8px;">كلمة مرور الإدارة</label>
                <input type="password" name="admin_pass" required style="width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:10px; margin-bottom:16px; box-sizing:border-box;">
                <button type="submit" class="btn btn-navy" style="width:100%; justify-content:center;">دخول اللوحة</button>
            </form>
        </main>
        <footer id="site-footer"></footer>
        <script src="api_data.php"></script>
        <script src="assets/js/icons.js"></script>
        <script src="assets/js/app.js"></script>
    </body>
    </html>
    <?php
    exit;
}

// التأكد من الأعمدة الإضافية
$conn->query("ALTER TABLE courses ADD COLUMN IF NOT EXISTS level VARCHAR(50) DEFAULT 'مبتدئ'");
$conn->query("ALTER TABLE courses ADD COLUMN IF NOT EXISTS instructor VARCHAR(255)");
$conn->query("ALTER TABLE courses ADD COLUMN IF NOT EXISTS trainer_bio TEXT");
$conn->query("ALTER TABLE courses ADD COLUMN IF NOT EXISTS summary TEXT");
$conn->query("ALTER TABLE courses ADD COLUMN IF NOT EXISTS learn JSON");
$conn->query("ALTER TABLE courses ADD COLUMN IF NOT EXISTS units JSON");
$conn->query("ALTER TABLE courses ADD COLUMN IF NOT EXISTS image VARCHAR(255) DEFAULT 'assets/img/fullstack.jpg'");
$conn->query("ALTER TABLE certificates ADD COLUMN IF NOT EXISTS hours VARCHAR(50) DEFAULT 'معتمدة'");

// إضافة دورة
if (isset($_POST['add_course'])) {
    $active_tab = 'manage-courses';

    $title = $conn->real_escape_string(trim($_POST['title']));
    $category = $conn->real_escape_string($_POST['category']);
    $level = $conn->real_escape_string($_POST['level']);
    $type = $conn->real_escape_string($_POST['type']);
    $price = $type === 'free' ? 0 : (float)($_POST['price'] ?? 0);
    $hours = $conn->real_escape_string(trim($_POST['hours']));
    $lessons_count = max(0, (int)($_POST['lessons_count'] ?? 12));
    $instructor = $conn->real_escape_string(trim($_POST['instructor']));
    $trainer_bio = $conn->real_escape_string(trim($_POST['trainer_bio'] ?? ''));
    $summary = $conn->real_escape_string(trim($_POST['summary'] ?? ''));
    $image = $conn->real_escape_string($_POST['image'] ?? 'assets/img/fullstack.jpg');

    $learn_lines = array_values(array_filter(array_map('trim', explode("\n", $_POST['learn'] ?? ''))));
    $learn_json = $conn->real_escape_string(json_encode($learn_lines, JSON_UNESCAPED_UNICODE));

    $units_array = [];
    foreach (array_filter(array_map('trim', explode("\n", $_POST['units'] ?? ''))) as $unit_title) {
        $units_array[] = [
            'title' => $unit_title,
            'lessons' => [
                ['مقدمة المحور والأساسيات', '15:00', 'free'],
                ['تطبيق عملي ومشروع المحور', 'مهمة', 'task']
            ]
        ];
    }
    $units_json = $conn->real_escape_string(json_encode($units_array, JSON_UNESCAPED_UNICODE));

    $sql = "INSERT INTO courses
        (title, category, instructor, hours, lessons_count, price, type, level, trainer_bio, summary, learn, units, image)
        VALUES
        ('$title', '$category', '$instructor', '$hours', $lessons_count, $price, '$type', '$level', '$trainer_bio', '$summary', '$learn_json', '$units_json', '$image')";

    if ($conn->query($sql)) {
        $msg = 'تم نشر الدورة بنجاح وستظهر فوراً في الموقع!';
    } else {
        $msg = 'خطأ في الإضافة: ' . $conn->error;
        $msg_type = 'bad';
    }
}

// حذف دورة
if (isset($_GET['delete_course'])) {
    $active_tab = 'manage-courses';
    $del_id = (int)$_GET['delete_course'];
    if ($del_id > 0 && $conn->query("DELETE FROM courses WHERE id = $del_id")) {
        $msg = 'تم حذف الدورة من الموقع بنجاح!';
    } else {
        $msg = 'تعذر حذف الدورة.';
        $msg_type = 'bad';
    }
}

// إصدار شهادة
if (isset($_POST['issue_cert'])) {
    $active_tab = 'certificates';
    $student_name = $conn->real_escape_string(trim($_POST['student_name']));
    $course_title = $conn->real_escape_string(trim($_POST['course_title']));
    $hours = $conn->real_escape_string(trim($_POST['cert_hours']));
    $issue_date = date('Y-m-d');
    $cert_code = 'MDR-2027-' . strtoupper(substr(md5(uniqid('', true)), 0, 6));

    $sql = "INSERT INTO certificates (cert_code, student_name, course_title, hours, issue_date)
            VALUES ('$cert_code', '$student_name', '$course_title', '$hours', '$issue_date')";

    if ($conn->query($sql)) {
        $msg = "تم إصدار الشهادة بنجاح! الرقم التسلسلي: <strong dir=\"ltr\">$cert_code</strong>";
    } else {
        $msg = 'خطأ في إصدار الشهادة: ' . $conn->error;
        $msg_type = 'bad';
    }
}

// تفعيل اشتراك
if (isset($_GET['approve_sub'])) {
    $active_tab = 'subscriptions';
    $sub_id = (int)$_GET['approve_sub'];
    if ($sub_id > 0 && $conn->query("UPDATE subscriptions SET status = 'مفعّل' WHERE id = $sub_id")) {
        $msg = 'تم تفعيل اشتراك الطالب بنجاح!';
    } else {
        $msg = 'تعذر تفعيل الاشتراك.';
        $msg_type = 'bad';
    }
}

$subs = $conn->query("SELECT * FROM subscriptions ORDER BY id DESC");
$certs_list = $conn->query("SELECT * FROM certificates ORDER BY issue_date DESC");
$courses_list = $conn->query("SELECT title FROM courses");
$all_courses_manage = $conn->query("SELECT id, title, category, instructor, price, type FROM courses ORDER BY id DESC");
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>لوحة تحكم الإدارة - أكاديمية مدار تك</title>
    <link rel="icon" href="assets/img/logo-navy.png">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .admin-wrap { max-width: 960px; margin: -75px auto 80px; position: relative; z-index: 2; }
        .admin-tabs { display: flex; gap: 10px; flex-wrap: wrap; background: #fff; padding: 12px; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 8px 24px rgba(15,23,42,.06); margin-bottom: 24px; }
        .tab-btn { flex: 1; min-width: 170px; padding: 12px 16px; border-radius: 12px; border: 1px solid transparent; background: #f8fafc; color: var(--navy,#0f172a); font-family: inherit; font-weight: 700; cursor: pointer; }
        .tab-btn.active { background: var(--navy,#0f172a); color: #fff; }
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }
        .admin-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 30px; box-shadow: 0 10px 28px rgba(15,23,42,.05); }
        .admin-card h3 { margin: 0 0 20px; font-size: 21px; border-bottom: 1px solid #f1f5f9; padding-bottom: 14px; }
        .f-group { margin-bottom: 16px; }
        .f-group label { display: block; font-weight: 600; margin-bottom: 6px; }
        .f-group input, .f-group select, .f-group textarea { width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-family: inherit; box-sizing: border-box; background: #fff; }
        .f-group textarea { height: 85px; resize: vertical; }
        .f-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .f-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }
        @media (max-width:700px) { .f-row-2,.f-row-3 { grid-template-columns: 1fr; } }
        .alert-box { padding: 15px 20px; border-radius: 12px; margin-bottom: 20px; font-weight: 600; }
        .alert-ok { background: #ecfdf5; color: #15803d; border: 1px solid #86efac; }
        .alert-bad { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .admin-table th { background: #f8fafc; padding: 12px 10px; border-bottom: 1px solid #e2e8f0; text-align: right; }
        .admin-table td { padding: 13px 10px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .pill-ok { background: #dcfce7; color: #15803d; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .pill-wait { background: #fef3c7; color: #b45309; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        code.cert-id { background: #f1f5f9; padding: 4px 10px; border-radius: 6px; font-family: monospace; }
        .btn-del { background: #fee2e2; color: #dc2626; padding: 6px 14px; border-radius: 8px; text-decoration: none; }
    </style>
</head>
<body data-page="admin">
<header id="site-header"></header>

<section class="page-hero" style="padding:44px 0 120px;">
    <div class="container">
        <div class="crumbs"><a href="index.html">الرئيسية</a> / لوحة الإدارة</div>
        <h1>لوحة تحكم أكاديمية مدار تك</h1>
        <p>إدارة الدورات والشهادات واشتراكات المتدربين.</p>
    </div>
</section>

<main class="container admin-wrap">
    <?php if ($msg !== ''): ?>
        <div class="alert-box <?= $msg_type === 'ok' ? 'alert-ok' : 'alert-bad' ?>"><?= $msg ?></div>
    <?php endif; ?>

    <div class="admin-tabs">
        <button type="button" class="tab-btn <?= $active_tab === 'add-course' ? 'active' : '' ?>" onclick="switchTab('add-course',this)">إضافة دورة جديدة</button>
        <button type="button" class="tab-btn <?= $active_tab === 'manage-courses' ? 'active' : '' ?>" onclick="switchTab('manage-courses',this)">إدارة الدورات</button>
        <button type="button" class="tab-btn <?= $active_tab === 'certificates' ? 'active' : '' ?>" onclick="switchTab('certificates',this)">إصدار الشهادات</button>
        <button type="button" class="tab-btn <?= $active_tab === 'subscriptions' ? 'active' : '' ?>" onclick="switchTab('subscriptions',this)">طلبات الاشتراك</button>
    </div>

    <div class="tab-panel <?= $active_tab === 'add-course' ? 'active' : '' ?>" id="tab-add-course">
        <div class="admin-card">
            <h3>إضافة دورة تدريبية جديدة</h3>
            <form method="POST">
                <div class="f-group">
                    <label>عنوان الدورة</label>
                    <input type="text" name="title" required>
                </div>
                <div class="f-row-2">
                    <div class="f-group">
                        <label>المسار</label>
                        <select name="category">
                            <option value="برمجة الويب">برمجة الويب</option>
                            <option value="الذكاء الاصطناعي">الذكاء الاصطناعي</option>
                            <option value="التصميم">التصميم</option>
                            <option value="العمل الحر">العمل الحر</option>
                            <option value="لقاءات مسجّلة">لقاءات مسجّلة</option>
                        </select>
                    </div>
                    <div class="f-group">
                        <label>المستوى</label>
                        <select name="level">
                            <option value="مبتدئ">مبتدئ</option>
                            <option value="متوسط">متوسط</option>
                            <option value="متقدم">متقدم</option>
                        </select>
                    </div>
                </div>
                <div class="f-row-2">
                    <div class="f-group">
                        <label>النوع</label>
                        <select name="type">
                            <option value="paid">مدفوعة</option>
                            <option value="free">مجانية</option>
                        </select>
                    </div>
                    <div class="f-group">
                        <label>السعر (شيكل)</label>
                        <input type="number" name="price" min="0" step="0.01" value="0">
                    </div>
                </div>
                <div class="f-row-3">
                    <div class="f-group">
                        <label>المدة</label>
                        <input type="text" name="hours" placeholder="30 ساعة" required>
                    </div>
                    <div class="f-group">
                        <label>عدد الدروس</label>
                        <input type="number" name="lessons_count" min="0" value="12">
                    </div>
                    <div class="f-group">
                        <label>اسم المدرّب</label>
                        <input type="text" name="instructor" required>
                    </div>
                </div>
                <div class="f-group">
                    <label>صورة الدورة</label>
                    <select name="image">
                        <option value="assets/img/fullstack.jpg">صورة البرمجة</option>
                        <option value="assets/img/trainees-women.jpg">صورة المتدربات</option>
                        <option value="assets/img/design.jpg">صورة التصميم</option>
                        <option value="assets/img/frontend.jpg">صورة Front-End</option>
                        <option value="assets/img/meeting-room.jpg">صورة مساحة مدار</option>
                    </select>
                </div>
                <div class="f-group">
                    <label>نبذة عن المدرّب</label>
                    <textarea name="trainer_bio"></textarea>
                </div>
                <div class="f-group">
                    <label>وصف الدورة</label>
                    <textarea name="summary" required></textarea>
                </div>
                <div class="f-group">
                    <label>ماذا ستتعلم؟ (نقطة في كل سطر)</label>
                    <textarea name="learn" placeholder="بناء واجهات متجاوبة&#10;استخدام JavaScript&#10;ربط الواجهة بواجهة API"></textarea>
                </div>
                <div class="f-group">
                    <label>محاور الدورة (محور في كل سطر)</label>
                    <textarea name="units" placeholder="أساسيات HTML وCSS&#10;JavaScript المتقدم&#10;مشروع تطبيق متكامل"></textarea>
                </div>
                <button type="submit" name="add_course" class="btn btn-lime" style="width:100%; justify-content:center;">حفظ ونشر الدورة</button>
            </form>
        </div>
    </div>

    <div class="tab-panel <?= $active_tab === 'manage-courses' ? 'active' : '' ?>" id="tab-manage-courses">
        <div class="admin-card">
            <h3>الدورات المنشورة</h3>
            <?php if ($all_courses_manage && $all_courses_manage->num_rows > 0): ?>
                <table class="admin-table">
                    <thead><tr><th>العنوان</th><th>المسار</th><th>المدرّب</th><th>السعر</th><th>إجراء</th></tr></thead>
                    <tbody>
                    <?php while ($c = $all_courses_manage->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['title']) ?></td>
                            <td><?= htmlspecialchars($c['category']) ?></td>
                            <td><?= htmlspecialchars($c['instructor'] ?? 'فريق مدار تك') ?></td>
                            <td><?= $c['type'] === 'free' || (float)$c['price'] === 0.0 ? 'مجاناً' : htmlspecialchars($c['price']) . ' شيكل' ?></td>
                            <td><a class="btn-del" href="admin.php?delete_course=<?= (int)$c['id'] ?>" onclick="return confirm('هل تريد حذف هذه الدورة؟')">حذف</a></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>لا توجد دورات منشورة حالياً.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="tab-panel <?= $active_tab === 'certificates' ? 'active' : '' ?>" id="tab-certificates">
        <div class="admin-card">
            <h3>إصدار شهادة معتمدة (P.T.A)</h3>
            <form method="POST">
                <div class="f-group">
                    <label>اسم المتدرب الرباعي</label>
                    <input type="text" name="student_name" required>
                </div>
                <div class="f-group">
                    <label>اسم الدورة التدريبية</label>
                    <input type="text" name="course_title" list="course-titles" required>
                    <datalist id="course-titles">
                        <?php if ($courses_list): while ($course = $courses_list->fetch_assoc()):
                            ?>
                            <option value="<?= htmlspecialchars($course['title']) ?>"></option>
                        <?php endwhile; endif; ?>
                    </datalist>
                </div>
                <div class="f-group">
                    <label>عدد الساعات التدريبية</label>
                    <input type="text" name="cert_hours" placeholder="40 ساعة" required>
                </div>
                <button type="submit" name="issue_cert" class="btn btn-navy" style="width:100%; justify-content:center;">إصدار الشهادة وتوليد رمز التحقق</button>
            </form>

            <?php if ($certs_list && $certs_list->num_rows > 0): ?>
                <h3 style="margin-top:30px;">سجل الشهادات</h3>
                <table class="admin-table">
                    <thead><tr><th>الرقم التسلسلي</th><th>المتدرب</th><th>الدورة</th><th>الساعات</th><th>التاريخ</th></tr></thead>
                    <tbody>
                    <?php while ($cert = $certs_list->fetch_assoc()): ?>
                        <tr>
                            <td><code class="cert-id"><?= htmlspecialchars($cert['cert_code']) ?></code></td>
                            <td><?= htmlspecialchars($cert['student_name']) ?></td>
                            <td><?= htmlspecialchars($cert['course_title']) ?></td>
                            <td><?= htmlspecialchars($cert['hours'] ?? 'معتمدة') ?></td>
                            <td><?= htmlspecialchars($cert['issue_date']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="margin-top:20px;">لم يتم إصدار أي شهادات بعد.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="tab-panel <?= $active_tab === 'subscriptions' ? 'active' : '' ?>" id="tab-subscriptions">
        <div class="admin-card">
            <h3>طلبات الاشتراك والدفع الواردة</h3>
            <?php if ($subs && $subs->num_rows > 0): ?>
                <table class="admin-table">
                    <thead><tr><th>المتدرب</th><th>الجوال</th><th>الباقة / الدورة</th><th>الوسيلة والمرجع</th><th>الحالة</th></tr></thead>
                    <tbody>
                    <?php while ($sub = $subs->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($sub['student_name']) ?><br><small><?= htmlspecialchars($sub['email']) ?></small></td>
                            <td><?= htmlspecialchars($sub['phone']) ?></td>
                            <td><?= $sub['plan_type'] === 'monthly' ? 'اشتراك شهري شامل' : htmlspecialchars($sub['course_id']) ?></td>
                            <td><?= htmlspecialchars($sub['payment_method']) ?><br><small>مرجع: <?= htmlspecialchars($sub['reference_no']) ?></small></td>
                            <td>
                                <?php if ($sub['status'] === 'مفعّل'): ?>
                                    <span class="pill-ok">مفعّل</span>
                                <?php else: ?>
                                    <span class="pill-wait">بانتظار التفعيل</span><br>
                                    <a class="btn btn-outline" style="margin-top:8px;padding:6px 10px;" href="admin.php?approve_sub=<?= (int)$sub['id'] ?>">تفعيل</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>لا توجد طلبات اشتراك جديدة حالياً.</p>
            <?php endif; ?>
        </div>
    </div>
</main>

<footer id="site-footer"></footer>
<script src="api_data.php"></script>
<script src="assets/js/icons.js"></script>
<script src="assets/js/app.js"></script>
<script>
function switchTab(tabId, button) {
    document.querySelectorAll('.tab-btn').forEach(item => item.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(panel => panel.classList.remove('active'));
    button.classList.add('active');
    document.getElementById('tab-' + tabId).classList.add('active');
}
</script>
</body>
</html>
