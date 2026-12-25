<?php
include dirname(__DIR__).'/adventureloop_db/db.php';include dirname(__DIR__).'/adventureloop_db/functions.php';require_login();
$userId=(int)current_user()['id'];$s=mysqli_prepare($conn,"SELECT b.*, COUNT(bi.id) AS item_count FROM bookings b LEFT JOIN booking_items bi ON bi.booking_id=b.id WHERE b.user_id=? GROUP BY b.id ORDER BY b.created_at DESC");mysqli_stmt_bind_param($s,'i',$userId);mysqli_stmt_execute($s);$result=mysqli_stmt_get_result($s);$orders=[];while($row=mysqli_fetch_assoc($result))$orders[]=$row;mysqli_stmt_close($s);
$pageTitle='My Orders';
$role = current_user()['role'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= APP_URL ?>/INDEX/style.css?v=20261225-site-theme" rel="stylesheet">
</head>
<body class="my-orders-page">
<nav class="navbar navbar-expand-lg navbar-dark site-nav">
 <div class="container">
  <a class="navbar-brand" href="<?= APP_URL ?>/INDEX/index.php"><span class="brand-mark">A</span> ADVENTURE<span class="brand-light">LOOP</span></a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="mainNav">
   <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
    <?php if ($role === 'admin'): ?>
      <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/index.php">Home</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/about.php">About</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/services.php">Services</a></li><li><a class="nav-link" href="<?= APP_URL ?>/adventureloop_db/dashboard.php">Dashboard</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/contact.php">Contact</a></li>
    <?php elseif ($role === 'user'): ?>
      <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/index.php">Home</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/about.php">About</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/services.php">Explore Gear</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/my-orders.php">My Orders</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/contact.php">Contact</a></li>
    <?php else: ?>
      <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/index.php">Home</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/about.php">About</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/services.php">Explore Gear</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/contact.php">Contact</a></li>
    <?php endif; ?>
    <?php if (is_logged_in()): ?>
      <li class="nav-item"><span class="nav-user">Hi, <?= e(current_user()['name']) ?></span></li><li><a class="btn btn-nav-outline" href="<?= APP_URL ?>/INDEX/logout.php">Logout</a></li>
    <?php else: ?>
      <li><a class="btn btn-nav-outline" href="<?= APP_URL ?>/INDEX/login.php">Login</a></li><li><a class="btn btn-lime" href="<?= APP_URL ?>/INDEX/register.php">Get Started</a></li>
    <?php endif; ?>
   </ul>
  </div>
 </div>
</nav>
<main>
<section class="page-hero"><div class="container"><div class="eyebrow">YOUR RENTAL HISTORY</div><h1>My orders</h1><p>Keep track of your upcoming adventures and past rentals.</p></div></section>
<section class="section my-orders-section"><div class="container"><?php show_flash(); ?><div class="content-card my-orders-card"><div class="table-responsive"><table class="table my-orders-table"><thead><tr><th>Booking</th><th>Date</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Details</th></tr></thead><tbody>
<?php foreach($orders as $o): ?><tr><td><?= e($o['booking_code']) ?></td><td><?= e(date('d M Y',strtotime($o['created_at']))) ?></td><td><?= (int)$o['item_count'] ?> item(s)</td><td><?= money($o['total_amount']) ?></td><td><?= e(ucfirst($o['payment_status'])) ?></td><td><span class="badge-soft"><?= e(ucfirst($o['booking_status'])) ?></span></td><td><a href="order-details.php?id=<?= $o['id'] ?>">View</a></td></tr><?php endforeach; ?>
<?php if(!$orders): ?><tr><td colspan="7" class="text-center muted py-5">No bookings yet. Your next adventure is waiting.</td></tr><?php endif; ?></tbody></table></div><a href="services.php" class="btn btn-forest my-orders-button">Explore equipment</a></div></div></section>
<?php include __DIR__.'/footer.php'; ?>
