<?php
include dirname(__DIR__) . '/adventureloop_db/db.php';
include dirname(__DIR__) . '/adventureloop_db/functions.php';
$pending = $_SESSION['pending_register'] ?? null;
if (!$pending)
  redirect('register.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $otp = trim($_POST['otp'] ?? '');
  $email = $pending['email'];
  $s = mysqli_prepare($conn, "SELECT * FROM email_otps WHERE email=? ORDER BY id DESC LIMIT 1");
  mysqli_stmt_bind_param($s, 's', $email);
  mysqli_stmt_execute($s);
  $record = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
  mysqli_stmt_close($s);
  if ($record && strtotime($record['expires_at']) > time() && password_verify($otp, $record['otp'])) {
    $name = $pending['name'];
    $password = $pending['password'];
    $s = mysqli_prepare($conn, "INSERT INTO users (name,email,password,role,google_id,is_verified,created_at) VALUES (?,?,?,'user',NULL,1,NOW())");
    mysqli_stmt_bind_param($s, 'sss', $name, $email, $password);
    mysqli_stmt_execute($s);
    mysqli_stmt_close($s);
    $s = mysqli_prepare($conn, "DELETE FROM email_otps WHERE email=?");
    mysqli_stmt_bind_param($s, 's', $email);
    mysqli_stmt_execute($s);
    mysqli_stmt_close($s);
    unset($_SESSION['pending_register']);
    send_mail($pending['email'], 'Welcome to ADVENTURELOOP', '<h2>Welcome aboard!</h2><p>Your email is verified. Start planning your next trip.</p>');
    flash('success', 'Email verified. You can now log in.');
    redirect('login.php');
  } else
    flash('danger', 'Invalid or expired OTP. Please try again.');
}
$pageTitle = 'Verify Email';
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
          <div class="eyebrow-dark">EMAIL VERIFICATION</div>
          <h2 class="mt-2">Enter your 6-digit OTP</h2>
          <p class="muted">We sent a verification code to <?= e($pending['email']) ?>. It is valid for 10 minutes.</p>
          <?php show_flash(); ?>
          <form method="post"><input class="form-control form-control-lg text-center mb-3" name="otp"
              inputmode="numeric" maxlength="6" placeholder="000000" required><button
              class="btn btn-forest w-100">Verify email</button></form>
        </div>
      </div>
    </section>
    <?php include __DIR__ . '/footer.php'; ?>