<?php
include __DIR__.'/db.php';include __DIR__.'/functions.php';require_admin();
$productCount=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM products"))['total'];
$bookingCount=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM bookings"))['total'];
$userCount=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM users WHERE role='user'"))['total'];
$messageCount=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM contact_messages"))['total'];
$stats=[
 ['fa-solid fa-bag-shopping',$productCount,'Total Products'],
 ['fa-solid fa-calendar-check',$bookingCount,'Total Bookings'],
 ['fa-solid fa-users',$userCount,'Registered Users'],
 ['fa-solid fa-envelope',$messageCount,'Total Messages']
];
$pageTitle='Admin Dashboard';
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
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<link href="<?= APP_URL ?>/INDEX/style.css?v=20261225-site-theme" rel="stylesheet">
</head>
<body class="dashboard-page">
<nav class="navbar navbar-expand-lg navbar-dark site-nav">
 <div class="container">
  <a class="navbar-brand" href="<?= APP_URL ?>/INDEX/index.php"><span class="brand-mark">A</span> ADVENTURE<span class="brand-light">LOOP</span></a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="mainNav">
   <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
    <?php if ($role === 'admin'): ?>
      <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/index.php">Home</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/about.php">About</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/services.php">Explore Gear</a></li><li><a class="nav-link" href="<?= APP_URL ?>/adventureloop_db/dashboard.php">Dashboard</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/contact.php">Contact</a></li>
    <?php elseif ($role === 'user'): ?>
      <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/index.php">Home</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/about.php">About</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/services.php">Services</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/my-orders.php">My Orders</a></li><li><a class="nav-link" href="<?= APP_URL ?>/INDEX/contact.php">Contact</a></li>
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
<section class="page-hero"><div class="container"><div class="eyebrow">MANAGE THE COMMUNITY</div><h1>Admin Dashboard</h1><p>Manage products · Bookings · Users · Messages</p></div></section>
<section class="section section-soft"><div class="container">
<div class="stat-grid mb-4"><?php foreach($stats as $s): ?><div class="stat-card"><div class="stat-icon"><i class="<?= e($s[0]) ?>" aria-hidden="true"></i></div><div class="stat-number"><?= (int)$s[1] ?></div><div class="stat-label"><?= $s[2] ?></div></div><?php endforeach; ?></div>
<div class="manage-grid">
<a class="manage-card" href="products.php"><div class="stat-icon"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></div><h5>Manage Products</h5><p>Add · Edit · Delete</p></a>
<a class="manage-card" href="bookings.php"><div class="stat-icon"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></div><h5>Bookings</h5><p>View · Update status</p></a>
<a class="manage-card" href="users.php"><div class="stat-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></div><h5>Users</h5><p>View registered users</p></a>
<a class="manage-card" href="messages.php"><div class="stat-icon"><i class="fa-solid fa-envelope" aria-hidden="true"></i></div><h5>Messages</h5><p>Customer enquiries</p></a>
</div>
<div class="content-card mt-4"><h5>Recent bookings</h5><div class="table-responsive"><table class="table"><thead><tr><th>Booking</th><th>Customer</th><th>Amount</th><th>Payment</th><th>Status</th></tr></thead><tbody>
<?php $recentResult=mysqli_query($conn,"SELECT b.*,u.name FROM bookings b JOIN users u ON u.id=b.user_id ORDER BY b.id DESC LIMIT 5");$recent=[];while($row=mysqli_fetch_assoc($recentResult))$recent[]=$row;foreach($recent as $r): ?><tr><td><?= e($r['booking_code']) ?></td><td><?= e($r['name']) ?></td><td><?= money($r['total_amount']) ?></td><td><?= e($r['payment_status']) ?></td><td><?= e($r['booking_status']) ?></td></tr><?php endforeach; if(!$recent): ?><tr><td colspan="5" class="muted">No bookings yet.</td></tr><?php endif; ?></tbody></table></div></div>
</div></section>
<?php include __DIR__.'/../INDEX/footer.php'; ?>
