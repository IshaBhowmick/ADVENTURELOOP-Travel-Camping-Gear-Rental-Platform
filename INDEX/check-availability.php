<?php
include dirname(__DIR__) . '/adventureloop_db/db.php';
include dirname(__DIR__) . '/adventureloop_db/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST')
  redirect('cart.php');
$cart = $_SESSION['cart'] ?? [];
$starts = $_POST['start'] ?? [];
$ends = $_POST['end'] ?? [];
$rows = [];
$allAvailable = true;
$total = 0;
foreach ($cart as $id => $qty) {
  $start = $starts[$id] ?? '';
  $end = $ends[$id] ?? '';
  if (!$start || !$end || strtotime($start) === false || strtotime($end) === false || $end <= $start) {
    $allAvailable = false;
    flash('danger', 'Please choose valid pickup and return dates for every product.');
    redirect('cart.php');
  }
  $s = mysqli_prepare($conn, "SELECT * FROM products WHERE id=? AND status='active'");
  mysqli_stmt_bind_param($s, 'i', $id);
  mysqli_stmt_execute($s);
  $p = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
  mysqli_stmt_close($s);
  if (!$p)
    continue;
  $days = rental_days($start, $end);
  $available = product_available($conn, (int) $id, $start, $end, (int) $qty);
  $line = (float) $p['daily_price'] * $days * (int) $qty;
  $total += $line;
  $rows[] = ['product' => $p, 'quantity' => $qty, 'start' => $start, 'end' => $end, 'days' => $days, 'line' => $line, 'available' => $available];
  if (!$available)
    $allAvailable = false;
}
$_SESSION['rental_quote'] = $rows;
$_SESSION['rental_quote_total'] = $total;
$pageTitle = 'Availability Results';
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
    <section class="page-hero">
      <div class="container">
        <div class="eyebrow">DATE & STOCK CHECK</div>
        <h1>Availability results</h1>
        <p>We checked the requested dates for every item in your cart.</p>
      </div>
    </section>
    <section class="section">
      <div class="container">
        <div class="content-card">
          <?php foreach ($rows as $r): ?>
            <div class="cart-line"><img
                src="<?= e($r['product']['image'] ?: 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=400') ?>"
                alt="">
              <div class="flex-grow-1">
                <h5><?= e($r['product']['name']) ?></h5>
                <div class="small muted"><?= e($r['start']) ?> to <?= e($r['end']) ?> · <?= $r['days'] ?> days · Qty
                  <?= $r['quantity'] ?></div><strong><?= money($r['line']) ?></strong>
              </div><span
                class="badge <?= $r['available'] ? 'bg-success' : 'bg-danger' ?>"><?= $r['available'] ? 'Available' : 'Not available' ?></span>
            </div><?php endforeach; ?>
          <div class="d-flex justify-content-between align-items-center mt-4">
            <h5>Combined total</h5>
            <h3><?= money($total) ?></h3>
          </div>
          <?php if ($allAvailable && $rows): ?>
            <form action="../razor_pay/create-payment.php" method="post" class="mt-3"><button
                class="btn btn-forest btn-lg">Continue to Razorpay payment →</button></form><?php else: ?>
            <div class="alert alert-warning mt-3">One or more products are unavailable for the selected dates. Remove
              unavailable items or choose different dates. Payment is disabled.</div><a class="btn btn-forest"
              href="cart.php">Change dates</a><?php endif; ?>
        </div>
      </div>
    </section>
    <?php include __DIR__ . '/footer.php'; ?>