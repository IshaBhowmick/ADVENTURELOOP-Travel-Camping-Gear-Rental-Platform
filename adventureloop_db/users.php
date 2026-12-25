<?php
include __DIR__.'/db.php';include __DIR__.'/functions.php';require_admin();
$result=mysqli_query($conn,"SELECT id,name,email,role,is_verified,created_at FROM users ORDER BY id DESC");$users=[];while($row=mysqli_fetch_assoc($result))$users[]=$row;
$pageTitle='Users';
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
<section class="page-hero"><div class="container"><div class="eyebrow">COMMUNITY</div><h1>Registered users</h1><p>View ADVENTURELOOP account members.</p></div></section><section class="section"><div class="container"><div class="content-card"><div class="table-responsive"><table class="table"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Verified</th><th>Joined</th></tr></thead><tbody><?php foreach($users as $u): ?><tr><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= $u['is_verified']?'Yes':'No' ?></td><td><?= e($u['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div></div></div></section>
<?php include __DIR__.'/../INDEX/footer.php'; ?>
