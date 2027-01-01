<?php
include 'db.php';
$success = false;

$plan_type = isset($_GET['plan']) && $_GET['plan'] == 'monthly' ? 'monthly' : 'course';
$course_id = isset($_GET['course']) ? $conn->real_escape_string($_GET['course']) : '';
$item_title = "الاشتراك الشهري الشامل (كل الدورات)";
$amount = "80 شيكل / شهرياً";

if ($plan_type == 'course' && $course_id != '') {
    $res = $conn->query("SELECT title, price FROM courses WHERE id = '$course_id'");
    if ($res && $res->num_rows > 0) {
        $c = $res->fetch_assoc();
        $item_title = "دورة: " . $c['title'];
        $amount = ($c['price'] == 'مجاناً' || $c['price'] == 0) ? 'مجاناً' : $c['price'] . " شيكل";
    }
}

if (isset($_POST['submit_payment'])) {
    $name = $conn->real_escape_string(trim($_POST['student_name']));
    $phone = $conn->real_escape_string(trim($_POST['phone']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $method = $conn->real_escape_string($_POST['payment_method']);
    $ref = $conn->real_escape_string(trim($_POST['reference_no']));

    $sql = "INSERT INTO subscriptions (student_name, phone, email, plan_type, course_id, payment_method, reference_no) 
            VALUES ('$name', '$phone', '$email', '$plan_type', '$course_id', '$method', '$ref')";
    if ($conn->query($sql)) {
        $success = true;
    }
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>إتمام الاشتراك والدفع — أكاديمية مدار تك</title>
<link rel="icon" href="assets/img/logo-navy.png">
<link rel="preconnect" href="https://googleapis.com">
<link rel="preconnect" href="https://gstatic.com" crossorigin>
<link rel="stylesheet" href="https://googleapis.com">
<link rel="stylesheet" href="assets/css/style.css">
<style>
  .checkout-wrap { max-width: 720px; margin: -90px auto 80px; position: relative; z-index: 2; }
  .checkout-card { background: #fff; border: 1px solid var(--line, #e2e8f0); border-radius: 20px; padding: 32px; box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08); }
  .order-summary { background: var(--navy, #0f172a); color: #fff; padding: 20px 24px; border-radius: 14px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 28px; }
  .methods-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 12px; margin: 10px 0 20px; }
  .method-item { border: 2px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; cursor: pointer; display: flex; align-items: center; gap: 10px; font-weight: 600; transition: 0.2s; }
  .method-item:hover { border-color: #94a3b8; }
  .method-item:has(input:checked) { border-color: var(--navy, #0f172a); background: #f8fafc; }
  .pay-instructions { background: #fefce8; border: 1px solid #fde047; padding: 16px 18px; border-radius: 12px; font-size: 14px; line-height: 1.7; margin-bottom: 22px; color: #713f12; }
  .form-group { margin-bottom: 16px; }
  .form-group label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; color: var(--navy, #0f172a); }
  .form-group input { width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 10px; font-family: inherit; font-size: 15px; box-sizing: border-box; }
  .form-group input:focus { outline: none; border-color: var(--navy, #0f172a); }
  .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; }
  .success-state { text-align: center; padding: 24px 10px; }
</style>
</head>
<body data-page="checkout">

<header id="site-header"></header>

<section class="page-hero center" style="padding: 48px 0 130px;">
  <div class="container">
    <div class="crumbs" style="justify-content:center; margin-bottom:10px;">
      <a href="index.html">الرئيسية</a> / <a href="plans.html">الاشتراكات</a> / تأكيد الدفع
    </div>
    <h1>تأكيد الاشتراك والدفع</h1>
    <p>اختر وسيلة الدفع المناسبة وأرسل بيانات الحوالة لتفعيل حسابك فوراً.</p>
  </div>
</section>

<main class="container">
  <div class="checkout-wrap">
    <div class="checkout-card">
      <?php if($success): ?>
        <div class="success-state">
          <div style="width:64px; height:64px; background:#dcfce7; color:#15803d; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:32px; margin-bottom:16px;">✓</div>
          <h2 style="margin:0 0 10px;">تم استلام طلب اشتراكك بنجاح!</h2>
          <p style="color:var(--muted); max-width:480px; margin:0 auto 24px; line-height:1.8;">
            سيقوم فريق أكاديمية مدار تك بمراجعة الحوالة وتفعيل اشتراكك خلال ساعات قليلة وإرسال إشعار لك عبر الواتساب.
          </p>
          <div class="row" style="justify-content:center;">
            <a href="index.html" class="btn btn-navy">العودة للرئيسية</a>
            <a href="courses.html" class="btn btn-outline">تصفّح الدورات</a>
          </div>
        </div>
      <?php else: ?>
        <div class="order-summary">
          <div>
            <small style="color:#94a3b8; display:block; margin-bottom:4px;">الباقة / الدورة المختارة</small>
            <b style="font-size:18px;"><?= htmlspecialchars($item_title) ?></b>
          </div>
          <div style="font-size:22px; font-weight:700; color:var(--lime, #a3e635);">
            <?= htmlspecialchars($amount) ?>
          </div>
        </div>

        <form method="POST">
          <div class="form-group">
            <label>1. اختر وسيلة الدفع المتاحة:</label>
            <div class="methods-grid">
              <label class="method-item">
                <input type="radio" name="payment_method" value="بنك فلسطين" checked onchange="showInfo('bop')">
                <span>بنك فلسطين (تطبيق بنكي)</span>
              </label>
              <label class="method-item">
                <input type="radio" name="payment_method" value="جوال باي" onchange="showInfo('jawwal')">
                <span>محفظة جوال باي Jawwal Pay</span>
              </label>
              <label class="method-item">
                <input type="radio" name="payment_method" value="PayPal" onchange="showInfo('paypal')">
                <span>PayPal (بطاقة دولية)</span>
              </label>
              <label class="method-item">
                <input type="radio" name="payment_method" value="كاش بمقر مدار" onchange="showInfo('cash')">
                <span>دفع نقدي بمقر مدار (خانيونس)</span>
              </label>
            </div>
          </div>

          <div class="pay-instructions" id="pay-info">
            <strong>تعليمات التحويل عبر بنك فلسطين:</strong><br>
            يرجى تحويل المبلغ إلى حساب أكاديمية مدار تك رقم: <b>1234567-001</b> (أو عبر خدمة Friend / صديق على الرقم <b>059XXXXXXX</b>) ثم إدخال رقم المرجع أو اسم المحوّل أدناه.
          </div>

          <div class="form-group">
            <label>الاسم الكامل (كما سيظهر في الشهادة المعتمدة)</label>
            <input type="text" name="student_name" value="<?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>" placeholder="الاسم الرباعي" required>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label>رقم الجوال (واتساب للتواصل)</label>
              <input type="text" name="phone" placeholder="059XXXXXXX" required>
            </div>
            <div class="form-group">
              <label>البريد الإلكتروني</label>
              <input type="email" name="email" placeholder="name@example.com" required>
            </div>
          </div>

          <div class="form-group">
            <label>رقم مرجع الحوالة / رقم الجوال المحوّل منه</label>
            <input type="text" name="reference_no" placeholder="مثال: رقم العملية في جوال باي أو بنكي (أو اكتب 'حضوري' للدفع كاش)" required>
          </div>

          <button type="submit" name="submit_payment" class="btn btn-lime" style="width:100%; justify-content:center; font-size:16px; padding:14px; margin-top:8px;">
            تأكيد وإرسال طلب الاشتراك
          </button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</main>

<footer id="site-footer"></footer>

<script src="api_data.php"></script>
<script src="assets/js/icons.js"></script>
<script src="assets/js/app.js"></script>

<script>
function showInfo(method) {
  const box = document.getElementById('pay-info');
  if (method === 'bop') {
    box.innerHTML = "<strong>تعليمات التحويل عبر بنك فلسطين:</strong><br>يرجى تحويل المبلغ إلى حساب أكاديمية مدار تك رقم: <b>1234567-001</b> (أو عبر خدمة Friend / صديق على الرقم <b>059XXXXXXX</b>) ثم إدخال رقم المرجع أدناه.";
  } else if (method === 'jawwal') {
    box.innerHTML = "<strong>تعليمات الدفع عبر جوال باي (Jawwal Pay):</strong><br>حوّل المبلغ إلى محفظة التاجر رقم: <b>059XXXXXXX</b> باسم (أكاديمية مدار تك)، وأدخل رقم الحركة أدناه.";
  } else if (method === 'paypal') {
    box.innerHTML = "<strong>تعليمات الدفع عبر PayPal:</strong><br>أرسل المبلغ إلى البريد: <b>madartech1@gmail.com</b> ثم أدخل رقم عملية PayPal أدناه.";
  } else if (method === 'cash') {
    box.innerHTML = "<strong>الدفع النقدي المباشر:</strong><br>تفضل بزيارتنا في مقر مدار تك — خانيونس، بجانب المحكمة الشرعية لتسديد الرسوم واستلام وصل التفعيل فوراً.";
  }
}
// تحديد وسيلة الدفع تلقائياً إذا تم اختيارها من صفحة الباقات
const urlMethod = new URLSearchParams(window.location.search).get('method');
if (urlMethod) {
  const radioMap = { bop: 'بنك فلسطين', jawwal: 'جوال باي', paypal: 'PayPal', cash: 'كاش بمقر مدار' };
  const targetRadio = document.querySelector(`input[name="payment_method"][value="${radioMap[urlMethod]}"]`);
  if (targetRadio) {
    targetRadio.checked = true;
    showInfo(urlMethod);
  }
}

</script>
</body>
</html>
