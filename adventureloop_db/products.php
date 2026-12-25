<?php
include __DIR__.'/db.php';include __DIR__.'/functions.php';require_admin();
if(isset($_GET['delete'])){$id=(int)$_GET['delete'];$s=mysqli_prepare($conn,"DELETE FROM products WHERE id=?");mysqli_stmt_bind_param($s,'i',$id);mysqli_stmt_execute($s);mysqli_stmt_close($s);flash('success','Product deleted.');redirect('products.php');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 $id=(int)($_POST['id']??0);$image='';
 if($id){$s=mysqli_prepare($conn,"SELECT image FROM products WHERE id=?");mysqli_stmt_bind_param($s,'i',$id);mysqli_stmt_execute($s);$existing=mysqli_fetch_assoc(mysqli_stmt_get_result($s));mysqli_stmt_close($s);$image=$existing['image']??'';}
 if(isset($_FILES['image']) && $_FILES['image']['error']!==UPLOAD_ERR_NO_FILE){
  $file=$_FILES['image'];
  if($file['error']!==UPLOAD_ERR_OK){flash('danger','The product image could not be uploaded.');redirect('products.php');}
  $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
  $finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($file['tmp_name']);
  if(!isset($allowed[$mime]) || $file['size']>5*1024*1024 || getimagesize($file['tmp_name'])===false){flash('danger','Choose a valid JPG, PNG, WEBP, or GIF image up to 5 MB.');redirect('products.php');}
  $filename='product_'.bin2hex(random_bytes(10)).'.'.$allowed[$mime];$destination=dirname(__DIR__).'/image/'.$filename;
  if(!move_uploaded_file($file['tmp_name'],$destination)){flash('danger','The product image could not be saved.');redirect('products.php');}
  $image=APP_URL.'/image/'.$filename;
 }
 $data=[(int)$_POST['category_id'],trim($_POST['name']),trim($_POST['description']),$image,(float)$_POST['daily_price'],(int)$_POST['stock']];
 if($id){$categoryId=$data[0];$name=$data[1];$description=$data[2];$image=$data[3];$dailyPrice=$data[4];$stock=$data[5];$s=mysqli_prepare($conn,"UPDATE products SET category_id=?,name=?,description=?,image=?,daily_price=?,stock=? WHERE id=?");mysqli_stmt_bind_param($s,'isssdii',$categoryId,$name,$description,$image,$dailyPrice,$stock,$id);mysqli_stmt_execute($s);mysqli_stmt_close($s);}
 else{$categoryId=$data[0];$name=$data[1];$description=$data[2];$image=$data[3];$dailyPrice=$data[4];$stock=$data[5];$s=mysqli_prepare($conn,"INSERT INTO products (category_id,name,description,image,daily_price,stock,status,created_at) VALUES (?,?,?,?,?,?,'active',NOW())");mysqli_stmt_bind_param($s,'isssdi',$categoryId,$name,$description,$image,$dailyPrice,$stock);mysqli_stmt_execute($s);mysqli_stmt_close($s);}
 flash('success','Product saved.');redirect('products.php');
}
$edit=null;if(isset($_GET['edit'])){$editId=(int)$_GET['edit'];$s=mysqli_prepare($conn,"SELECT * FROM products WHERE id=?");mysqli_stmt_bind_param($s,'i',$editId);mysqli_stmt_execute($s);$edit=mysqli_fetch_assoc(mysqli_stmt_get_result($s));mysqli_stmt_close($s);}
$result=mysqli_query($conn,"SELECT * FROM categories ORDER BY name");$cats=[];while($row=mysqli_fetch_assoc($result))$cats[]=$row;$result=mysqli_query($conn,"SELECT p.*,c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC");$products=[];while($row=mysqli_fetch_assoc($result))$products[]=$row;
$pageTitle='Manage Products';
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
<section class="page-hero"><div class="container"><div class="eyebrow">ADMINISTRATION</div><h1>Manage products</h1><p>Add and maintain the rental gear collection.</p></div></section><section class="section"><div class="container"><?php show_flash(); ?>
<div class="content-card mb-4"><h4><?= $edit?'Edit product':'Add a product' ?></h4><form method="post" enctype="multipart/form-data" class="row g-3"><input type="hidden" name="id" value="<?= $edit['id']??0 ?>"><div class="col-md-6"><label class="form-label">Product name</label><input class="form-control" name="name" required value="<?= e($edit['name']??'') ?>"></div><div class="col-md-6"><label class="form-label">Category</label><select class="form-select" name="category_id" required><?php foreach($cats as $c): ?><option value="<?= $c['id'] ?>" <?= (($edit['category_id']??'')==$c['id'])?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div><div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="2"><?= e($edit['description']??'') ?></textarea></div><div class="col-md-6"><label class="form-label">Product image</label><input class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" <?= $edit?'':'required' ?>><div class="form-text">JPG, PNG, WEBP, or GIF up to 5 MB.</div></div><div class="col-md-3"><label class="form-label">Daily price (₹)</label><input class="form-control" type="number" min="1" name="daily_price" required value="<?= e($edit['daily_price']??'') ?>"></div><div class="col-md-3"><label class="form-label">Stock</label><input class="form-control" type="number" min="1" name="stock" required value="<?= e($edit['stock']??1) ?>"></div><div class="col-12"><button class="btn btn-forest">Save product</button></div></form></div>
<div class="content-card"><h4>All products</h4><div class="table-responsive"><table class="table"><thead><tr><th>Name</th><th>Category</th><th>Daily price</th><th>Stock</th><th>Actions</th></tr></thead><tbody><?php foreach($products as $p): ?><tr><td><?= e($p['name']) ?></td><td><?= e($p['category_name']??'') ?></td><td><?= money($p['daily_price']) ?></td><td><?= $p['stock'] ?></td><td><a href="?edit=<?= $p['id'] ?>">Edit</a> · <a class="text-danger" data-confirm="Delete this product?" href="?delete=<?= $p['id'] ?>">Delete</a></td></tr><?php endforeach; ?></tbody></table></div></div>
</div></section><?php include __DIR__.'/../INDEX/footer.php'; ?>
