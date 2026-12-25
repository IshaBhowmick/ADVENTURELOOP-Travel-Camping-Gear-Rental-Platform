<?php
include dirname(__DIR__) . '/adventureloop_db/db.php';
include dirname(__DIR__) . '/adventureloop_db/functions.php';
$pageTitle = 'Explore Rental Gear';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $id = (int) $_POST['product_id'];
    $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
    $stmt = mysqli_prepare($conn, "SELECT id, stock FROM products WHERE id=? AND status='active'");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    $cartQuantity = (int) ($_SESSION['cart'][$id] ?? 0);
    if (!$product) {
        flash('danger', 'This product is not available.');
    } elseif ((int) $product['stock'] <= 0) {
        flash('danger', 'This product is currently out of stock.');
    } elseif ($quantity > (int) $product['stock'] - $cartQuantity) {
        flash('danger', 'The requested quantity exceeds the available stock.');
    } else {
        $_SESSION['cart'][$id] = $cartQuantity + $quantity;
        flash('success', 'Added to your rental cart.');
    }
    redirect('services.php');
}
$result = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
$categories = [];
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}
$sql = "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.status='active'";
$params = [];
if (!empty($_GET['category'])) {
    $sql .= " AND p.category_id=?";
    $params[] = (int) $_GET['category'];
}
if (!empty($_GET['q'])) {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = '%' . $_GET['q'] . '%';
    $params[] = '%' . $_GET['q'] . '%';
}
$sql .= " ORDER BY p.created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
if (count($params) === 1) {
    mysqli_stmt_bind_param($stmt, 'i', $params[0]);
} elseif (count($params) === 2) {
    mysqli_stmt_bind_param($stmt, 'ss', $params[0], $params[1]);
} elseif (count($params) === 3) {
    mysqli_stmt_bind_param($stmt, 'iss', $params[0], $params[1], $params[2]);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}
mysqli_stmt_close($stmt);
$productsByCategory = [];
foreach ($products as $product) {
    $categoryId = (int) ($product['category_id'] ?? 0);
    $categoryName = $product['category_name'] ?: 'Outdoor gear';
    if (!isset($productsByCategory[$categoryId])) {
        $productsByCategory[$categoryId] = [
            'name' => $categoryName,
            'products' => []
        ];
    }
    $productsByCategory[$categoryId]['products'][] = $product;
}
uasort($productsByCategory, fn($a, $b) => strcasecmp($a['name'], $b['name']));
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

<body class="explore-page">
    <nav class="navbar navbar-expand-lg navbar-dark site-nav">
        <div class="container">
            <a class="navbar-brand" href="<?= APP_URL ?>/INDEX/index.php"><span class="brand-mark">A</span>
                ADVENTURE<span class="brand-light">LOOP</span></a>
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
        <section class="about-hero explore-hero">
            <div class="container">
                <div class="about-hero-content">
                    <div class="about-eyebrow">EXPLORE THE COLLECTION</div>
                    <h1>Gear up for your <br><em> next adventure.</em></h1>
                    <p>
                        Discover trusted outdoor equipment for every trail, campsite, and journey.
                        Choose your gear, select your dates, and book with confidence.
                    </p>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container">
                <?php show_flash(); ?>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <form class="d-flex gap-2 flex-wrap" method="get"><input class="form-control" name="q"
                            value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search tents, bags, gear..."><select
                            class="form-select" name="category">
                            <option value="">All categories</option><?php foreach ($categories as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= (($_GET['category'] ?? '') == $c['id']) ? 'selected' : '' ?>>
                                    <?= e($c['name']) ?>
                                </option><?php endforeach; ?>
                        </select><button class="btn btn-forest">Search</button></form><a class="btn btn-lime"
                        href="cart.php">Rental cart (<?= array_sum($_SESSION['cart'] ?? []) ?>) →</a>
                </div>
                <?php foreach ($productsByCategory as $categoryId => $category): ?>
                    <section class="explore-category-section">
                        <div class="explore-category-heading">
                            <div>
                                <span>EXPLORE COLLECTION</span>
                                <h2><?= e($category['name']) ?></h2>
                            </div>
                            <?php if (empty($_GET['category']) && count($category['products']) > 5): ?>
                                <a href="services.php?category=<?= $categoryId ?>">View all</a>
                            <?php endif; ?>
                        </div>
                        <div class="explore-category-grid">
                            <?php
                            $displayProducts = !empty($_GET['category'])
                                ? $category['products']
                                : array_slice($category['products'], 0, 5);
                            ?>
                            <?php foreach ($displayProducts as $p): ?>
                                <?php $inStock = (int) $p['stock'] > 0; ?>
                                <article class="product-card explore-product-card">
                                    <div class="explore-product-image">
                                        <img class="product-img"
                                            src="<?= e($p['image'] ?: 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=700') ?>"
                                            alt="<?= e($p['name']) ?>">
                                        <?php if (!$inStock): ?>
                                            <span class="explore-out-of-stock">OUT OF STOCK</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="product-body">
                                        <div class="product-category"><?= e($p['category_name'] ?? 'Outdoor gear') ?></div>
                                        <h5><?= e($p['name']) ?></h5>
                                        <div class="explore-product-price"><?= money($p['daily_price']) ?>
                                            <small>/ day</small>
                                        </div>
                                        <a class="explore-view-button"
                                            href="product-details.php?id=<?= (int) $p['id'] ?>">VIEW</a>
                                        <form method="post" class="explore-cart-form">
                                            <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                            <input type="number" name="quantity" class="form-control"
                                                min="1" max="<?= max(1, (int) $p['stock']) ?>" value="1"
                                                <?= $inStock ? '' : 'disabled' ?> aria-label="Quantity">
                                            <button class="btn btn-forest" name="add_to_cart"
                                                <?= $inStock ? '' : 'disabled' ?>>
                                                <?= $inStock ? 'RENT NOW' : 'UNAVAILABLE' ?>
                                            </button>
                                        </form>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
                <?php if (!$products): ?>
                    <div class="empty-state">No equipment found. Try another search.</div>
                <?php endif; ?>
            </div>
        </section>

    </main>
    <?php include __DIR__.'/footer.php'; ?>
    <script src="<?= APP_URL ?>/INDEX/app.js"></script>
</body>

</html>