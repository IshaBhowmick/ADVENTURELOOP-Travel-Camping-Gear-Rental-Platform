<?php
include dirname(__DIR__).'/adventureloop_db/db.php';include dirname(__DIR__).'/adventureloop_db/functions.php';require_login();
$id=(int)($_GET['id']??0);$userId=(int)current_user()['id'];$s=mysqli_prepare($conn,"SELECT * FROM bookings WHERE id=? AND user_id=?");mysqli_stmt_bind_param($s,'ii',$id,$userId);mysqli_stmt_execute($s);$booking=mysqli_fetch_assoc(mysqli_stmt_get_result($s));mysqli_stmt_close($s);if(!$booking)redirect('my-orders.php');
$s=mysqli_prepare($conn,"SELECT bi.*,p.name,p.image FROM booking_items bi JOIN products p ON p.id=bi.product_id WHERE bi.booking_id=?");mysqli_stmt_bind_param($s,'i',$id);mysqli_stmt_execute($s);$result=mysqli_stmt_get_result($s);$items=[];while($row=mysqli_fetch_assoc($result))$items[]=$row;mysqli_stmt_close($s);
$pageTitle='Booking Details';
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
<body>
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
<section class="page-hero"><div class="container"><div class="eyebrow">BOOKING DETAILS</div><h1><?= e($booking['booking_code']) ?></h1><p><?= e(ucfirst($booking['booking_status'])) ?> · <?= e(ucfirst($booking['payment_status'])) ?></p></div></section>
<section class="section"><div class="container"><div class="content-card"><h4>Rental items</h4><?php foreach($items as $it): ?><div class="cart-line"><img src="<?= e($it['image']) ?>" alt=""><div class="flex-grow-1"><h5><?= e($it['name']) ?></h5><p class="small muted mb-1"><?= e($it['start_date']) ?> to <?= e($it['end_date']) ?> · <?= $it['days'] ?> days · Qty <?= $it['quantity'] ?></p><strong><?= money($it['line_total']) ?></strong></div></div><?php endforeach; ?><div class="text-end mt-4"><h4>Total: <?= money($booking['total_amount']) ?></h4></div></div></div></section>
<?php include __DIR__.'/footer.php'; ?>
