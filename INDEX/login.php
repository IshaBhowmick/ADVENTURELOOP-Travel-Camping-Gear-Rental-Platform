<?php
include dirname(__DIR__) . '/adventureloop_db/db.php';
include dirname(__DIR__) . '/adventureloop_db/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = strtolower(trim($_POST['email'] ?? ''));
  $password = $_POST['password'] ?? '';
  $role = $_POST['role'] ?? 'user';
  $s = mysqli_prepare($conn, "SELECT * FROM users WHERE email=? AND role=? AND is_verified=1");
  mysqli_stmt_bind_param($s, 'ss', $email, $role);
  mysqli_stmt_execute($s);
  $u = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
  mysqli_stmt_close($s);
  if ($u && password_verify($password, $u['password'])) {
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => $u['id'], 'name' => $u['name'], 'email' => $u['email'], 'role' => $u['role']];
    redirect($role === 'admin' ? APP_URL . '/adventureloop_db/dashboard.php' : APP_URL . '/INDEX/index.php');
  }
  flash('danger', 'Login details are incorrect, or your account is not verified.');
}
$pageTitle = 'Login';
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

<body class="login-page">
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
            <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/services.php">Explore Gear</a></li>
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
          <div class="eyebrow-dark">WELCOME BACK</div>
          <h2 class="mt-2">Login to ADVENTURELOOP</h2>
          <p class="muted">Choose your account type and continue.</p><?php show_flash(); ?>
          <form method="post">
            <div class="mb-3"><label class="form-label">Login type</label><select class="form-select" name="role">
                <option value="user">User login</option>
                <option value="admin">Admin login</option>
              </select></div>
            <div class="mb-3"><label class="form-label">Email address</label><input class="form-control" type="email"
                name="email" required></div>
            <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password"
                name="password" required></div><button class="btn btn-forest w-100">Login</button>
          </form>
          <div class="text-center small mt-4">New to ADVENTURELOOP? <a href="register.php">Create an account</a></div>
        </div>
      </div>
    </section>
    <?php include __DIR__ . '/footer.php'; ?>