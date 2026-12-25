
<?php
include dirname(__DIR__) . '/adventureloop_db/db.php';
include dirname(__DIR__) . '/adventureloop_db/functions.php';

$pageTitle = 'Explore More. Own Less.';

$result = mysqli_query($conn, "
    SELECT p.*, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    WHERE p.status = 'active'
    ORDER BY p.created_at DESC
    LIMIT 3
");
$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

$role = current_user()['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="<?= APP_URL ?>/INDEX/style.css?v=20261225-site-theme">
</head>

<body>

   
    <header>
        <nav class="navbar navbar-expand-lg  site-nav home-nav">
            <div class="container">

                <a class="navbar-brand" href="<?= APP_URL ?>/INDEX/index.php">
                    <span class="brand-mark">A</span>
                    ADVENTURE<span class="brand-light">LOOP</span>
                </a>

                <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">

                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                        <?php if ($role === 'admin'): ?>

                            <li><a class="nav-link" href="index.php">Home</a></li>
                            <li><a class="nav-link" href="about.php">About</a></li>
                            <li><a class="nav-link" href="services.php">Services</a></li>
                            <li><a class="nav-link" href="<?= APP_URL ?>/adventureloop_db/dashboard.php">Dashboard</a></li>
                            <li><a class="nav-link" href="contact.php">Contact</a></li>

                        <?php elseif ($role === 'user'): ?>

                            <li><a class="nav-link" href="index.php">Home</a></li>
                            <li><a class="nav-link" href="about.php">About</a></li>
                            <li><a class="nav-link" href="services.php">Explore Gear</a></li>
                            <li><a class="nav-link" href="my-orders.php">My Orders</a></li>
                            <li><a class="nav-link" href="contact.php">Contact</a></li>

                        <?php else: ?>

                            <li><a class="nav-link" href="index.php">Home</a></li>
                            <li><a class="nav-link" href="about.php">About</a></li>
                            <li><a class="nav-link" href="services.php">Explore Gear</a></li>
                            <li><a class="nav-link" href="contact.php">Contact</a></li>

                        <?php endif; ?>

                        <?php if (is_logged_in()): ?>

                            <li>
                                <span class="nav-user">
                                    Hi, <?= e(current_user()['name']) ?>
                                </span>
                            </li>

                            <li>
                                <a class="btn btn-nav-outline" href="logout.php">Logout</a>
                            </li>

                        <?php else: ?>

                            <li>
                                <a class="btn btn-nav-outline" href="login.php">Login</a>
                            </li>

                            <li>
                                <a class="btn btn-lime" href="register.php">Get Started</a>
                            </li>

                        <?php endif; ?>

                    </ul>

                </div>
            </div>
        </nav>
    </header>


    
    <main>

        
        <section class="hero">

            <div class="container">
                <div class="row align-items-center">

                    <div class="col-lg-8">

                        <div class="eyebrow">
                            THE OUTDOOR GEAR COMMUNITY
                        </div>

                        <h1>
                            Adventure more.<br>
                            <span style="color:white; "><em>Pack lighter.</em></span>
                        </h1>

                        <p>
                            Rent the gear you need for your next escape.
                            From weekend camping to mountain trails,
                            discover quality equipment shared by people
                            who love the outdoors.
                        </p>

                        <div class="hero-actions">

                            <a class="btn btn-lg" href="services.php">
                                Explore Rental Gear 
                            </a>

                            <a class="btn btn-nav-outline btn-lg" href="about.php">
                                How It Works
                            </a>

                        </div>

                    </div>

                </div>
            </div>

        </section>


        
        <section class="section welcome-section">

            <div class="container">

                <div class="welcome-grid">

                    <div class="welcome-content">

                        <div class="section-heading">

                            <div class="eyebrow-dark">
                                MADE FOR EXPLORERS
                            </div>

                            <h2>
                               Explore<br> Beyond Boundaries
                                
                            </h2>

                            <p>
                                At ADVENTURELOOP, we believe every journey deserves the right preparation. Whether you're planning a peaceful camping escape, an exciting trekking trip, or a weekend getaway, we make it easier to find and rent the equipment you need. Explore more destinations, enjoy new experiences, and travel without the burden of owning everything.
                            </p>

                        </div>

                        <button class="welcome-button" type="button">Discover Our Story</button>

                    </div>

                    <div class="welcome-image-wrap">
                        <img
                            class="welcome-img"
                            src="<?= APP_URL ?>/image/intro.png"
                            alt=""
                        >
                    </div>

                </div>

            </div>

        </section>


        
        <section class="section section-soft popular-products-section">

            <div class="container">

                <div class="popular-products-layout">

                    <div class="section-heading">

                        <div class="eyebrow-dark">
                            POPULAR GEAR
                        </div>

                        <h2>Ready When You Are.</h2>

                        <p>
                            Explore a few picks from our rental collection.
                        </p>

                        <a href="services.php" class="btn popular-browse-link">
                            Browse All Equipment
                        </a>
                    </div>

                    <div class="popular-products-cards">

                        <?php foreach ($products as $p): ?>

                            <div class="popular-product-item">

                                <div class="product-card">

                                    <?php if ($p['name'] === 'Trekking Hydration Pack'): ?>
                                        <div
                                            class="product-img alpine-camping-tent"
                                            role="img"
                                            aria-label="<?= e($p['name']) ?>"
                                        ></div>
                                    <?php elseif ($p['name'] === 'TrailPro Trekking Poles'): ?>
                                        <div
                                            class="product-img trailpro-trekking-backpack"
                                            role="img"
                                            aria-label="<?= e($p['name']) ?>"
                                        ></div>

                                    <?php elseif ($p['name'] === 'Hiking Gaiters'): ?>
                                        <div
                                            class="product-img hiking-gaiters"
                                            role="img"
                                            aria-label="<?= e($p['name']) ?>"
                                        ></div>
                                    <?php else: ?>
                                        <img
                                            class="product-img"
                                            src="<?= e($p['image']) ?>"
                                            alt="<?= e($p['name']) ?>"
                                        >
                                    <?php endif; ?>

                                    <div class="product-body">

                                        <div class="product-category">
                                            <?= e($p['category_name'] ?? 'Outdoor gear') ?>
                                        </div>

                                        <h5>
                                            <?= e($p['name']) ?>
                                        </h5>

                                        <div class="price">
                                            <?= money($p['daily_price']) ?>
                                            <small>/ day</small>
                                        </div>

                                        <a class="btn btn-forest" href="services.php">
                                            View Details
                                        </a>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                        <?php if (!$products): ?>

                            

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </section>

        
        <section class="section explorer-section">

            <div class="container">

                <div class="explorer-layout">

                    <div class="explorer-image-wrap">
                        <img
                            class="explorer-image"
                            src="<?= APP_URL ?>../image/a33859b466d2c84998ced9eca790c97a.jpg"
                            alt="A beautiful destination ready for exploration"
                        >
                    </div>

                    <div class="explorer-content">

                        <div class="eyebrow-dark">MADE FOR EXPLORERS</div>

                        <h2>More Adventure.<br>A Mindset for Exploring.</h2>

                        <p>
                            ADVENTURELOOP makes it simple to gear up for every kind of journey.
                            Rent quality equipment, travel lighter, and spend more time
                            discovering places that stay with you.
                        </p>

                        <div class="explorer-benefits">

                            <div class="explorer-benefit">
                                <span class="explorer-icon"><i class="fa-solid fa-mountain-sun"></i></span>
                                <div>
                                    <h3>Explore Freely</h3>
                                    <p>Choose the gear that fits your trip without the baggage of ownership.</p>
                                </div>
                            </div>

                            <div class="explorer-benefit">
                                <span class="explorer-icon"><i class="fa-solid fa-shield-halved"></i></span>
                                <div>
                                    <h3>Ready for the Trail</h3>
                                    <p>Reliable equipment helps you focus on the experience, not the setup.</p>
                                </div>
                            </div>

                            <div class="explorer-benefit">
                                <span class="explorer-icon"><i class="fa-solid fa-leaf"></i></span>
                                <div>
                                    <h3>Rent Responsibly</h3>
                                    <p>Use what you need, share quality gear, and leave less behind.</p>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        
        <section class="section how-it-works-section">

            <div class="container">

                <div class="how-it-works-heading text-center">
                    <div class="eyebrow-dark">HOW IT WORKS</div>
                    <h2>A Few Clicks to Your Next Adventure</h2>
                    <p>From browsing to booking, every step is designed to be effortless.</p>
                </div>

                <div class="how-it-works-grid">

                    <article class="how-it-works-card">
                        <div class="how-it-works-card-top">
                            <span class="how-it-works-icon"><i class="fa-solid fa-compass"></i></span>
                            <span class="how-it-works-number">01</span>
                        </div>
                        <h3>Choose Your Gear</h3>
                        <p>Explore our collection and add the perfect equipment to your rental cart.</p>
                    </article>

                    <article class="how-it-works-card">
                        <div class="how-it-works-card-top">
                            <span class="how-it-works-icon"><i class="fa-solid fa-calendar-days"></i></span>
                            <span class="how-it-works-number">02</span>
                        </div>
                        <h3>Select Rental Dates</h3>
                        <p>Choose your dates and we will check availability for every selected item.</p>
                    </article>

                    <article class="how-it-works-card">
                        <div class="how-it-works-card-top">
                            <span class="how-it-works-icon"><i class="fa-solid fa-arrow-trend-up"></i></span>
                            <span class="how-it-works-number">03</span>
                        </div>
                        <h3>Pay and Get Going</h3>
                        <p>Complete one secure payment and get ready for your next adventure.</p>
                    </article>

                </div>

            </div>

        </section>


        
        <section class="section featured-gear-section">

            <div class="container">

                <div class="featured-gear-layout">

                    <div class="featured-gear-content">

                        <div class="eyebrow">
                            FEATURED GEAR
                        </div>

                        <h2>
                            Summit 35L<br>
                            Hiking Backpack
                        </h2>

                        <p>
                            A versatile, lightweight backpack made for
                            all-day hikes and weekend treks.
                        </p>

                        <a class="btn btn-lime" href="services.php">
                            Book Gear
                        </a>

                    </div>

                    <div class="featured-gear-details">

                        <div class="featured-gear-detail">
                            <span class="featured-gear-icon"><i class="fa-solid fa-bag-shopping"></i></span>
                            <div>
                                <strong>35L Capacity</strong>
                                <small>Made for a full day on the trail</small>
                            </div>
                        </div>

                        <div class="featured-gear-detail">
                            <span class="featured-gear-icon"><i class="fa-solid fa-cloud-rain"></i></span>
                            <div>
                                <strong>Weather Ready</strong>
                                <small>Weather-ready materials for rain and dust</small>
                            </div>
                        </div>

                        <div class="featured-gear-detail">
                            <span class="featured-gear-icon"><i class="fa-solid fa-person-hiking"></i></span>
                            <div>
                                <strong>All-Day Comfort</strong>
                                <small>Balanced support for long hikes</small>
                            </div>
                        </div>

                        <div class="featured-gear-detail">
                            <span class="featured-gear-icon"><i class="fa-solid fa-grip"></i></span>
                            <div>
                                <strong>Smart Storage</strong>
                                <small>Multiple compartments for easy access</small>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </section>


        
        <section class="section why-choose-section">

            <div class="container">

                <div class="why-choose-heading text-center">
                    <div class="eyebrow-dark">WHY CHOOSE ADVENTURELOOP</div>
                    <h2>Adventure Ready. Worry Free.</h2>
                    <p>Quality gear, simple rentals, and dependable support for every journey.</p>
                </div>

                <div class="why-choose-grid">

                    <article class="why-choose-card">
                        <span class="why-choose-icon"><i class="fa-solid fa-shield-halved"></i></span>
                        <h3>Reliable Gear</h3>
                        <p>Well-maintained equipment selected to keep you confident on every trip.</p>
                    </article>

                    <article class="why-choose-card">
                        <span class="why-choose-icon"><i class="fa-solid fa-wallet"></i></span>
                        <h3>Better Value</h3>
                        <p>Access premium outdoor equipment without the cost of buying it outright.</p>
                    </article>

                    <article class="why-choose-card">
                        <span class="why-choose-icon"><i class="fa-solid fa-calendar-check"></i></span>
                        <h3>Easy Booking</h3>
                        <p>Choose your gear, select your dates, and complete your booking in minutes.</p>
                    </article>

                    <article class="why-choose-card">
                        <span class="why-choose-icon"><i class="fa-solid fa-headset"></i></span>
                        <h3>Helpful Support</h3>
                        <p>Friendly guidance and support whenever you need help with your rental.</p>
                    </article>

                </div>

            </div>

        </section>


        

        
        <section class="section philosophy-cta-section">

            <div class="container">

                <div class="philosophy-cta-layout">

                    <div class="philosophy-cta-content">

                        <div class="eyebrow-dark">
                            LESS BUYING. MORE EXPLORING.
                        </div>

                        <h2>Your Next Adventure Starts Here.</h2>

                        <p>
                            Rent quality outdoor gear for the journey ahead.
                            Explore more, spend less, and leave the storage to us.
                        </p>

                    </div>

                    <div class="philosophy-cta-action">

                        <a class="philosophy-cta-button" href="services.php">
                            Browse Rental Gear
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>

        </section>


    </main>


    <?php include __DIR__.'/footer.php'; ?>

    <script src="<?= APP_URL ?>/INDEX/app.js"></script>

</body>
</html>
