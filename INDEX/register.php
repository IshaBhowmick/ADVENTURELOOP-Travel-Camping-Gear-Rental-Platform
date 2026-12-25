<?php
include dirname(__DIR__) . '/adventureloop_db/db.php';
include dirname(__DIR__) . '/adventureloop_db/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
  $name = trim($_POST['name'] ?? '');
  $email = strtolower(trim($_POST['email'] ?? ''));
  $password = $_POST['password'] ?? '';
  if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
    flash('danger', 'Enter valid details. Password must be at least 8 characters.');
    redirect('register.php');
  }
  $s = mysqli_prepare($conn, "SELECT id FROM users WHERE email=?");
  mysqli_stmt_bind_param($s, 's', $email);
  mysqli_stmt_execute($s);
  $result = mysqli_stmt_get_result($s);
  if (mysqli_num_rows($result) > 0) {
    mysqli_stmt_close($s);
    flash('danger', 'This email is already registered.');
    redirect('register.php');
  }
  mysqli_stmt_close($s);
  $otp = (string) random_int(100000, 999999);
  $_SESSION['pending_register'] = ['name' => $name, 'email' => $email, 'password' => password_hash($password, PASSWORD_DEFAULT)];
  $otpHash = password_hash($otp, PASSWORD_DEFAULT);
  $s = mysqli_prepare($conn, "INSERT INTO email_otps (email,otp,expires_at,created_at) VALUES (?,?,DATE_ADD(NOW(), INTERVAL 10 MINUTE),NOW())");
  mysqli_stmt_bind_param($s, 'ss', $email, $otpHash);
  mysqli_stmt_execute($s);
  mysqli_stmt_close($s);
  if (send_mail($email, 'Your ADVENTURELOOP verification code', '<h2>Verify your email</h2><p>Your OTP is <strong style="font-size:25px">' . $otp . '</strong></p><p>It expires in 10 minutes.</p>'))
    redirect('verify-otp.php');
  flash('danger', 'Email could not be sent. Check SMTP settings.');
  redirect('register.php');
}
$pageTitle = 'Create Account';
$role = current_user()['role'] ?? '';
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap"
    rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= APP_URL ?>/INDEX/style.css?v=20261225-site-theme" rel="stylesheet">
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark site-nav">
    <div class="container">
      <a class="navbar-brand" href="<?= APP_URL ?>/INDEX/index.php"><span class="brand-mark">A</span> ADVENTURE<span
          class="brand-light">LOOP</span></a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainNav"><span
          class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
          <?php if ($role === 'admin'): ?>
            <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/index.php">Home</a></li>
            <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/about.php">About</a></li>
            <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/services.php">Services</a></li>
            <li><a class="nav-link" href="<?= APP_URL ?>/adventureloop_db/dashboard.php">Dashboard</a></li>
            <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/contact.php">Contact</a></li>
          <?php elseif ($role === 'user'): ?>
            <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/index.php">Home</a></li>
            <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/about.php">About</a></li>
            <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/services.php">Explore Gear</a></li>
            <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/my-orders.php">My Orders</a></li>
            <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/contact.php">Contact</a></li>
          <?php else: ?>
            <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/index.php">Home</a></li>
            <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/about.php">About</a></li>
            <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/services.php">Explore Gear</a></li>
            <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/contact.php">Contact</a></li>
          <?php endif; ?>
          <?php if (is_logged_in()): ?>
            <li class="nav-item"><span class="nav-user">Hi, <?= e(current_user()['name']) ?></span></li>
            <li><a class="btn btn-nav-outline" href="<?= APP_URL ?>/INDEX/logout.php">Logout</a></li>
          <?php else: ?>
            <li><a class="btn btn-nav-outline" href="<?= APP_URL ?>/INDEX/login.php">Login</a></li>
            <li><a class="btn btn-lime" href="<?= APP_URL ?>/INDEX/register.php">Get Started</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
  <main>
    <section class="auth-wrap">
      <div class="container">
        <div class="auth-card">
          <div class="eyebrow-dark">JOIN THE COMMUNITY</div>
          <h2 class="mt-2">Create your account</h2>
          <p class="muted">One account for every upcoming adventure.</p><?php show_flash(); ?>
          <form method="post">
            <div class="mb-3"><label class="form-label">Full name</label><input class="form-control" name="name"
                required></div>
            <div class="mb-3"><label class="form-label">Email address</label><input class="form-control" type="email"
                name="email" required></div>
            <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password"
                name="password" minlength="8" required></div><button class="btn btn-forest w-100"
              name="register">Register with email & verify OTP</button>
          </form>
          <div class="text-center my-3 muted small">OR </div>
          <div id="g_id_onload" data-client_id="<?= e(GOOGLE_CLIENT_ID) ?>" data-callback="handleGoogle"
            data-auto_prompt="false"></div>
          <div class="g_id_signin" data-type="standard" data-shape="pill" data-theme="outline" data-text="continue_with"
            data-size="large" data-width="400"></div>
          <p class="text-center small mt-4">Already registered? <a href="login.php">Login</a></p>
        </div>
      </div>
    </section>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script>
      function handleGoogle(response) { fetch('google-login.php', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'credential=' + encodeURIComponent(response.credential) }).then(r => r.json()).then(d => { if (d.success) location.href = 'index.php'; else alert(d.message || 'Google sign-in failed'); }); }
    </script>
    <?php include __DIR__ . '/footer.php'; ?>