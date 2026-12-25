<?php
include dirname(__DIR__).'/adventureloop_db/db.php'; include dirname(__DIR__).'/adventureloop_db/functions.php'; require_login();
if(isset($_GET['remove'])){unset($_SESSION['cart'][(int)$_GET['remove']]);redirect('cart.php');}
$cart=$_SESSION['cart']??[];$items=[];
if($cart){$ids=array_map('intval',array_keys($cart));$result=mysqli_query($conn,"SELECT * FROM products WHERE id IN (".implode(',',$ids).") AND status='active'");while($row=mysqli_fetch_assoc($result))$items[]=$row;}
$pageTitle='Your Rental Cart';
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
<body class="cart-page">
<nav class="navbar navbar-expand-lg navbar-dark site-nav">
 <div class="container">
  <a class="navbar-brand" href="<?= APP_URL ?>/INDEX/index.php"><span class="brand-mark">A</span> ADVENTURE<span class="brand-light">LOOP</span></a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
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
<section class="page-hero"><div class="container"><div class="eyebrow">YOUR ADVENTURE KIT</div><h1>Rental cart</h1><p>Add your dates for each item to check availability and calculate the total.</p></div></section>
<section class="section cart-section"><div class="container"><div class="row g-4"><div class="col-lg-8">
<?php show_flash(); if(!$items): ?><div class="content-card empty-state"><h3>Your cart is waiting for adventure.</h3><p>Add a few items from our rental collection.</p><a class="btn btn-forest" href="services.php">Explore equipment</a></div><?php else: ?>
<form action="check-availability.php" method="post">
<?php foreach($items as $p): ?><div class="content-card mb-3"><div class="cart-line"><img src="<?= e($p['image']?:'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=400') ?>" alt=""><div class="flex-grow-1"><h5 class="mb-1"><?= e($p['name']) ?></h5><div class="price"><?= money($p['daily_price']) ?> <small>/ day</small></div><div class="small muted">Quantity: <?= (int)$cart[$p['id']] ?></div></div><a class="text-danger" href="cart.php?remove=<?= $p['id'] ?>">Remove</a></div>
<div class="row g-3 mt-1"><div class="col-sm-6"><label class="form-label">Pickup date</label><input required type="date" min="<?= date('Y-m-d') ?>" class="form-control" name="start[<?= $p['id'] ?>]"></div><div class="col-sm-6"><label class="form-label">Return date</label><input required type="date" min="<?= date('Y-m-d',strtotime('+1 day')) ?>" class="form-control" name="end[<?= $p['id'] ?>]"></div></div></div><?php endforeach; ?>
<button class="btn btn-forest btn-lg">Check availability & calculate total →</button></form>
<?php endif; ?></div><div class="col-lg-4"><div class="total-box"><h5>How pricing works</h5><p class="muted small">Each product has its own dates and daily rate. Rental days are calculated as return date minus pickup date, with a minimum of one day.</p><div class="d-flex justify-content-between"><span>Payment</span><strong>One combined checkout</strong></div><hr><p class="small muted mb-0">You will only be able to pay when every selected product has enough stock for its requested dates.</p></div></div></div></div></section>
<?php include __DIR__.'/footer.php'; ?>
