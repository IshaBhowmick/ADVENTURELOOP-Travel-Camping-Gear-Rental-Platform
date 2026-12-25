<?php
include dirname(__DIR__) . '/adventureloop_db/db.php';
include dirname(__DIR__) . '/adventureloop_db/functions.php';

$pageTitle = 'About Us';
$role = current_user()['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/INDEX/style.css?v=20261225-site-theme">
</head>

<body>

    <header>
        <nav class="navbar navbar-expand-lg site-nav home-nav">
            <div class="container">

                <a class="navbar-brand" href="<?= APP_URL ?>/INDEX/index.php">
                    <span class="brand-mark">A</span>
                    ADVENTURE<span class="brand-light">LOOP</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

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
                            <li class="nav-item">
                                <span class="nav-user">Hi, <?= e(current_user()['name']) ?></span>
                            </li>
                            <li><a class="btn btn-nav-outline" href="<?= APP_URL ?>/INDEX/logout.php">Logout</a></li>
                        <?php else: ?>
                            <li><a class="btn btn-nav-outline" href="<?= APP_URL ?>/INDEX/login.php">Login</a></li>
                            <li><a class="btn btn-lime" href="<?= APP_URL ?>/INDEX/register.php">Get Started</a></li>
                        <?php endif; ?>

                    </ul>
                </div>

            </div>
        </nav>
    </header>

    <main>

        <section class="about-hero">
            <div class="container">
                <div class="about-hero-content">
                    <div class="about-eyebrow">ABOUT ADVENTURELOOP</div>
                    <h1>Adventure is<br> <em>better shared.</em></h1>
                    <p>
                        We make outdoor experiences easier to access by connecting explorers
                        with quality gear, simple booking, and a community that loves the outdoors.
                    </p>
                    <div class="about-hero-actions">
                        <a class="about-button about-button-lime" href="services.php">
                            Explore Equipment
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a class="about-button about-button-outline" href="#our-story">Our Story</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section about-story-section" id="our-story">
            <div class="container">
                <div class="about-story-layout">

                    <div class="about-story-image">
                        <img src="<?= APP_URL ?>/image/01b31096178a8e9ef2e04f36b4f4a59c.jpg"
                            alt="Mountain lake at sunset">
                    </div>

                    <div class="about-story-content">
                        <div class="about-eyebrow about-eyebrow-dark">OUR STORY</div>
                        <h2>Own less.<br>Experience more.</h2>
                        <p>
                            Many travel and camping products are expensive and used only a few times a year.
                            ADVENTURELOOP brings equipment owners and explorers together so useful gear can
                            be enjoyed by more people.
                        </p>
                        <p>
                            Our goal is to make trip planning simple: discover equipment, choose dates,
                            check availability, and pay securely in one place.
                        </p>
                        <div class="about-story-note">
                            <i class="fa-solid fa-compass"></i>
                            <span>Built for people who would rather collect experiences than unused gear.</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="section about-purpose-section">
            <div class="container">
                <div class="about-purpose-layout">
                    <div class="about-purpose-heading">
                        <div class="about-eyebrow about-eyebrow-dark">OUR PURPOSE</div>
                        <h2>Two ideas guide everything we do.</h2>
                        <span class="about-purpose-heading-rule"></span>
                    </div>

                    <div class="about-purpose-editorial">
                        <article class="about-purpose-entry about-purpose-mission">
                            <div class="about-purpose-marker">
                                <span>01</span>
                                <i class="fa-solid fa-bullseye"></i>
                            </div>
                            <div class="about-purpose-copy">
                                <span class="about-purpose-label">OUR MISSION</span>
                                <h3>Make adventure easier to begin.</h3>
                                <p>
                                    Help every explorer find trusted outdoor equipment, plan with confidence,
                                    and get on the trail without the cost or clutter of buying everything.
                                </p>
                            </div>
                        </article>

                        <article class="about-purpose-entry about-purpose-vision">
                            <div class="about-purpose-marker">
                                <span>02</span>
                                <i class="fa-solid fa-binoculars"></i>
                            </div>
                            <div class="about-purpose-copy">
                                <span class="about-purpose-label">OUR VISION</span>
                                <h3>A world where gear keeps moving.</h3>
                                <p>
                                    Create a community where quality equipment is shared, experiences are
                                    accessible, and every journey leaves a lighter footprint.
                                </p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="section about-choose-section">
            <div class="container">
                <div class="about-choose-layout">

                    <div class="about-choose-image">
                        <img src="<?= APP_URL ?>/image/08c0a165e803e0ae0d35895006c1f09d.jpg"
                            alt="Explorers enjoying a mountain sunrise">
                    </div>

                    <div class="about-choose-content">
                        <div class="about-eyebrow about-eyebrow-dark">WHY CHOOSE US</div>
                        <h2>Made for the way explorers travel.</h2>
                        <p>
                            From first-time campers to seasoned trekkers, ADVENTURELOOP keeps every
                            rental clear, reliable, and easy to manage.
                        </p>

                        <div class="about-choose-list">
                            <div class="about-choose-item">
                                <span><i class="fa-solid fa-shield-halved"></i></span>
                                <div>
                                    <h3>Reliable Equipment</h3>
                                    <p>Quality gear selected to support confident, comfortable trips.</p>
                                </div>
                            </div>

                            <div class="about-choose-item">
                                <span><i class="fa-solid fa-calendar-check"></i></span>
                                <div>
                                    <h3>Simple Planning</h3>
                                    <p>Choose your dates, check availability, and complete one secure booking.</p>
                                </div>
                            </div>

                            <div class="about-choose-item">
                                <span><i class="fa-solid fa-headset"></i></span>
                                <div>
                                    <h3>Helpful Support</h3>
                                    <p>Clear information and friendly guidance whenever you need assistance.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="section about-values-section">
            <div class="container">

                <div class="about-values-heading">
                    <div class="about-eyebrow">OUR VALUES</div>
                    <h2>What we stand for.</h2>
                    <p>Simple principles that keep ADVENTURELOOP useful, human, and ready for the outdoors.</p>
                </div>

                <div class="about-values-grid">

                    <article class="about-value">
                        <span><i class="fa-solid fa-leaf"></i></span>
                        <h3>Share More</h3>
                        <p>Give useful equipment more journeys instead of letting it sit unused.</p>
                    </article>

                    <article class="about-value">
                        <span><i class="fa-solid fa-users"></i></span>
                        <h3>Community First</h3>
                        <p>Connect gear owners and explorers through trust and shared experiences.</p>
                    </article>

                    <article class="about-value">
                        <span><i class="fa-solid fa-route"></i></span>
                        <h3>Plan Simply</h3>
                        <p>Make availability, pricing, and booking details easy to understand.</p>
                    </article>

                    <article class="about-value">
                        <span><i class="fa-solid fa-heart"></i></span>
                        <h3>Explore Kindly</h3>
                        <p>Respect nature, local places, and every person we meet along the way.</p>
                    </article>

                </div>

            </div>
        </section>

        <section class="section about-promise-section">
            <div class="container">
                <div class="about-promise-layout">
                    <div>
                        <div class="about-eyebrow about-eyebrow-dark">OUR PROMISE</div>
                        <h2>More time outside.<br>Less gear sitting around.</h2>
                    </div>
                    <div>
                        <p>
                            We want every explorer to find the right equipment, understand the cost,
                            and know the status of their booking.
                        </p>
                        <a class="about-button about-button-forest" href="services.php">
                            Explore Equipment
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <?php include __DIR__.'/footer.php'; ?>
    <script src="<?= APP_URL ?>/INDEX/app.js?v=20261221-purpose-flat"></script>

</body>

</html>