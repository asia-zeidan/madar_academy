<?php
include 'db.php';
$msg = '';
$msg_type = 'error';
$active_tab = 'login';

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.html");
    exit;
}

if (isset($_POST['register'])) {
    $active_tab = 'register';
    $name = $conn->real_escape_string(trim($_POST['name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check && $check->num_rows > 0) {
        $msg = "هذا البريد الإلكتروني مسجل مسبقاً، يمكنك تسجيل الدخول مباشرة.";
    } else {
        if ($conn->query("INSERT INTO users (full_name, email, password) VALUES ('$name', '$email', '$pass')")) {
            $msg = "تم إنشاء حسابك بنجاح! يمكنك تسجيل الدخول الآن.";
            $msg_type = 'success';
            $active_tab = 'login';
        } else {
            $msg = "حدث خطأ أثناء إنشاء الحساب، حاول مرة أخرى.";
        }
    }
}

if (isset($_POST['login'])) {
    $active_tab = 'login';
    $email = $conn->real_escape_string(trim($_POST['email']));
    $res = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if ($res && $res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if (password_verify($_POST['password'], $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            header("Location: index.html");
            exit;
        }
    }
    $msg = "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>بوابة الطلاب — أكاديمية مدار تك</title>
<link rel="icon" href="assets/img/logo-navy.png">
<link rel="preconnect" href="https://googleapis.com">
<link rel="preconnect" href="https://gstatic.com" crossorigin>
<link rel="stylesheet" href="https://googleapis.com">
<link rel="stylesheet" href="assets/css/style.css">
<style>
  .auth-wrap { max-width: 480px; margin: -95px auto 80px; position: relative; z-index: 2; }
  .auth-box { background: #fff; border: 1px solid var(--line, #e2e8f0); border-radius: 22px; padding: 32px; box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08); }
  
  /* تبويبات التبديل */
  .auth-tabs { display: grid; grid-template-columns: 1fr 1fr; background: #f1f5f9; padding: 5px; border-radius: 12px; margin-bottom: 24px; }
  .auth-tab { border: none; background: transparent; padding: 10px; border-radius: 9px; font-family: inherit; font-weight: 700; font-size: 14.5px; color: var(--muted, #64748b); cursor: pointer; transition: 0.2s; }
  .auth-tab.active { background: #fff; color: var(--navy, #0f172a); box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06); }

  .auth-panel { display: none; }
  .auth-panel.active { display: block; animation: fadeIn 0.2s ease; }
  @keyframes fadeIn { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: translateY(0); } }

  .field-group { margin-bottom: 16px; }
  .field-group label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px; color: var(--navy, #0f172a); }
  .input-wrap { position: relative; }
  .field-group input { width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 11px; font-family: inherit; font-size: 15px; box-sizing: border-box; transition: 0.2s; }
  .field-group input:focus { outline: none; border-color: var(--navy, #0f172a); box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.06); }
  
  .toggle-pass { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--muted, #64748b); font-size: 12.5px; font-weight: 600; cursor: pointer; font-family: inherit; }
  .toggle-pass:hover { color: var(--navy, #0f172a); }

  .auth-alert { padding: 13px 16px; border-radius: 12px; margin-bottom: 20px; font-weight: 600; font-size: 14px; line-height: 1.6; }
  .auth-alert.success { background: #ecfdf5; color: #15803d; border: 1px solid #86efac; }
  .auth-alert.error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

  .auth-footer-note { text-align: center; margin-top: 20px; padding-top: 16px; border-top: 1px solid #f1f5f9; font-size: 13.5px; color: var(--muted, #64748b); }
</style>
</head>
<body data-page="auth">

<header id="site-header"></header>

<section class="page-hero center" style="padding: 48px 0 135px;">
  <div class="container">
    <div class="crumbs" style="justify-content:center; margin-bottom:10px;"><a href="index.html">الرئيسية</a> / بوابة المتدربين</div>
    <h1>أهلاً بك في مدار تك</h1>
    <p>سجّل دخولك لمتابعة دوراتك، تسليم مشاريعك، والوصول لشهاداتك المعتمدة.</p>
  </div>
</section>

<main class="container">
  <div class="auth-wrap">
    <div class="auth-box">
      
      <?php if($msg !== ''): ?>
        <div class="auth-alert <?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
      <?php endif; ?>

      <!-- أزرار التبديل بين الدخول والتسجيل -->
      <div class="auth-tabs">
        <button type="button" class="auth-tab <?= $active_tab === 'login' ? 'active' : '' ?>" onclick="switchAuth('login', this)">تسجيل الدخول</button>
        <button type="button" class="auth-tab <?= $active_tab === 'register' ? 'active' : '' ?>" onclick="switchAuth('register', this)">حساب جديد</button>
      </div>

      <!-- نموذج تسجيل الدخول -->
      <div id="panel-login" class="auth-panel <?= $active_tab === 'login' ? 'active' : '' ?>">
        <form method="POST">
          <div class="field-group">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" dir="ltr" style="text-align:right;" placeholder="name@example.com" required>
          </div>
          <div class="field-group">
            <label>كلمة المرور</label>
            <div class="input-wrap">
              <input type="password" id="login-pass" name="password" placeholder="أدخل كلمة المرور" required>
              <button type="button" class="toggle-pass" onclick="togglePass('login-pass', this)">إظهار</button>
            </div>
          </div>
          <button type="submit" name="login" class="btn btn-navy" style="width:100%; justify-content:center; padding:13px; font-size:15.5px; margin-top:6px;">
            دخول إلى حسابي ←
          </button>
        </form>
        <div class="auth-footer-note">
          ما عندك حساب؟ <a href="#" onclick="switchAuth('register', document.querySelectorAll('.auth-tab')[1]); return false;" style="color:var(--navy); font-weight:700;">أنشئ حساباً مجانياً الآن</a>
        </div>
      </div>

      <!-- نموذج إنشاء حساب جديد -->
      <div id="panel-register" class="auth-panel <?= $active_tab === 'register' ? 'active' : '' ?>">
        <form method="POST">
          <div class="field-group">
            <label>الاسم الرباعي (كما سيُطبع على الشهادة المعتمدة)</label>
            <input type="text" name="name" placeholder="مثال: آسيا محمود زيدان" required>
          </div>
          <div class="field-group">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" dir="ltr" style="text-align:right;" placeholder="name@example.com" required>
          </div>
          <div class="field-group">
            <label>كلمة المرور</label>
            <div class="input-wrap">
              <input type="password" id="reg-pass" name="password" placeholder="اختر كلمة مرور قوية (6 أحرف فأكثر)" minlength="6" required>
              <button type="button" class="toggle-pass" onclick="togglePass('reg-pass', this)">إظهار</button>
            </div>
          </div>
          <button type="submit" name="register" class="btn btn-lime" style="width:100%; justify-content:center; padding:13px; font-size:15.5px; margin-top:6px;">
            إنشاء حسابي المجاني
          </button>
        </form>
        <div class="auth-footer-note">
          مسجّل مسبقاً؟ <a href="#" onclick="switchAuth('login', document.querySelectorAll('.auth-tab')[0]); return false;" style="color:var(--navy); font-weight:700;">سجّل دخولك من هنا</a>
        </div>
      </div>

    </div>
  </div>
</main>

<footer id="site-footer"></footer>

<script src="api_data.php"></script>
<script src="assets/js/icons.js"></script>
<script src="assets/js/app.js"></script>

<script>
function switchAuth(tab, btn) {
  document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.auth-panel').forEach(p => p.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('panel-' + tab).classList.add('active');
}

function togglePass(inputId, btn) {
  const input = document.getElementById(inputId);
  if (input.type === 'password') {
    input.type = 'text';
    btn.textContent = 'إخفاء';
  } else {
    input.type = 'password';
    btn.textContent = 'إظهار';
  }
}
</script>
</body>
</html>
