<?php
include dirname(__DIR__) . '/adventureloop_db/db.php';
include dirname(__DIR__) . '/adventureloop_db/functions.php';

$productId = (int) ($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn,
    "SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.id = ? AND p.status = 'active'"
);
mysqli_stmt_bind_param($stmt, 'i', $productId);
mysqli_stmt_execute($stmt);
$product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$product) {
    http_response_code(404);
}

$pageTitle = $product ? $product['name'] : 'Product Not Found';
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/INDEX/style.css?v=20261225-site-theme" rel="stylesheet">
</head>
<body class="explore-page product-detail-page">
    <nav class="navbar navbar-expand-lg navbar-dark site-nav">
        <div class="container">
            <a class="navbar-brand" href="<?= APP_URL ?>/INDEX/index.php"><span class="brand-mark">A</span>
                ADVENTURE<span class="brand-light">LOOP</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/index.php">Home</a></li>
                    <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/about.php">About</a></li>
                    <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/services.php">Explore Gear</a></li>
                    <li><a class="nav-link" href="<?= APP_URL ?>/INDEX/contact.php">Contact</a></li>
                    <?php if (is_logged_in()): ?>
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
        <section class="section product-detail-section">
            <div class="container">
                <?php if (!$product): ?>
                    <div class="empty-state">
                        <h1>Product not found</h1>
                        <p>This item is no longer available.</p>
                        <a class="btn btn-forest" href="services.php">Back to Explore Gear</a>
                    </div>
                <?php else: ?>
                    <?php $inStock = (int) $product['stock'] > 0; ?>
                    <a class="product-detail-back" href="services.php">
                        <i class="fa-solid fa-arrow-left"></i> Back to Explore Gear
                    </a>
                    <div class="product-detail-layout">
                        <div class="product-detail-image">
                            <img
                                src="<?= e($product['image'] ?: 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=900') ?>"
                                alt="<?= e($product['name']) ?>">
                            <?php if (!$inStock): ?>
                                <span class="explore-out-of-stock">OUT OF STOCK</span>
                            <?php endif; ?>
                        </div>

                        <div class="product-detail-content">
                            <div class="product-category">
                                <?= e($product['category_name'] ?: 'Outdoor gear') ?>
                            </div>
                            <h1><?= e($product['name']) ?></h1>
                            <div class="product-detail-price"><?= money($product['daily_price']) ?>
                                <small>/ day</small>
                            </div>
                            <p><?= e($product['description'] ?: 'Quality outdoor equipment ready for your next adventure.') ?></p>

                            <?php if (!empty($product['location'])): ?>
                                <div class="product-detail-meta">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <span><?= e($product['location']) ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="product-detail-stock <?= $inStock ? '' : 'is-unavailable' ?>">
                                <?= $inStock ? (int) $product['stock'] . ' available' : 'Currently out of stock' ?>
                            </div>

                            <form method="post" action="services.php" class="product-detail-cart">
                                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                                <input type="number" name="quantity" class="form-control"
                                    min="1" max="<?= max(1, (int) $product['stock']) ?>" value="1"
                                    <?= $inStock ? '' : 'disabled' ?> aria-label="Quantity">
                                <button class="btn btn-forest" name="add_to_cart"
                                    <?= $inStock ? '' : 'disabled' ?>>
                                    <?= $inStock ? 'RENT NOW' : 'UNAVAILABLE' ?>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php include __DIR__.'/footer.php'; ?>
</body>
</html>
