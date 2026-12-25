<?php
include __DIR__.'/db.php';include __DIR__.'/functions.php';require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){$id=(int)$_POST['id'];$status=$_POST['status'];if(in_array($status,['confirmed','cancelled','completed','pending'],true)){$s=mysqli_prepare($conn,"UPDATE bookings SET booking_status=? WHERE id=?");mysqli_stmt_bind_param($s,'si',$status,$id);mysqli_stmt_execute($s);mysqli_stmt_close($s);flash('success','Booking status updated.');}redirect('bookings.php');}
$result=mysqli_query($conn,"SELECT b.*,u.name,u.email FROM bookings b JOIN users u ON u.id=b.user_id ORDER BY b.id DESC");$rows=[];while($row=mysqli_fetch_assoc($result))$rows[]=$row;
$pageTitle='Manage Bookings';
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
<section class="page-hero"><div class="container"><div class="eyebrow">ADMINISTRATION</div><h1>Bookings</h1><p>Review customer rentals and update booking status.</p></div></section><section class="section"><div class="container"><div class="content-card"><div class="table-responsive"><table class="table"><thead><tr><th>Reference</th><th>Customer</th><th>Amount</th><th>Payment</th><th>Booking status</th><th>Update</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= e($r['booking_code']) ?></td><td><?= e($r['name']) ?><div class="small muted"><?= e($r['email']) ?></div></td><td><?= money($r['total_amount']) ?></td><td><?= e($r['payment_status']) ?></td><td><?= e($r['booking_status']) ?></td><td><form method="post" class="d-flex gap-2"><input type="hidden" name="id" value="<?= $r['id'] ?>"><select class="form-select form-select-sm" name="status"><?php foreach(['pending','confirmed','cancelled','completed'] as $st): ?><option <?= $r['booking_status']===$st?'selected':'' ?>><?= $st ?></option><?php endforeach; ?></select><button class="btn btn-sm btn-forest">Save</button></form></td></tr><?php endforeach; ?></tbody></table></div></div></div></section>
<?php include __DIR__.'/../INDEX/footer.php'; ?>
