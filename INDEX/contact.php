<?php
include dirname(__DIR__) . '/adventureloop_db/db.php';
include dirname(__DIR__) . '/adventureloop_db/functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $subject && $message) {
        $userId = current_user()['id'] ?? null;
        $s = mysqli_prepare($conn, "INSERT INTO contact_messages (user_id,name,email,subject,message,created_at) VALUES (?,?,?,?,?,NOW())");
        mysqli_stmt_bind_param($s, 'issss', $userId, $name, $email, $subject, $message);
        mysqli_stmt_execute($s);
        mysqli_stmt_close($s);
        send_mail($email, 'We received your message', '<p>Hi ' . e($name) . ',</p><p>Thanks for contacting ADVENTURELOOP. Our team has received your message.</p>');
        flash('success', 'Your message has been sent. We will get back to you soon.');
        redirect('contact.php');
    } else
        flash('danger', 'Please complete all fields with a valid email.');
}
$pageTitle = 'Contact Us';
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

<body class="contact-page">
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
        <section class="about-hero contact-hero">
            <div class="container">
                <div class="about-hero-content">
                    <div class="about-eyebrow">WE ARE HERE TO HELP</div>
                    <h1>Let’s plan your next<br><em>adventure.</em> </h1>
                    <p>
                        Need help with a booking, rental dates, or outdoor equipment?
                        Our team is ready to guide you every step of the way.
                    </p>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="content-card contact-info-card h-100">
                            <div class="eyebrow-dark">GET IN TOUCH</div>
                            <h2>We’re here to make your trip easier.</h2>
                            <p class="muted">Tell us what you need help with and our support team will reply by email.
                            </p>
                            <div class="contact-detail-list">
                                <a class="contact-detail" href="mailto:hello@adventureloop.in">
                                    <span class="contact-detail-icon" aria-hidden="true">✉</span>
                                    <span><small>Email us</small><strong>hello@adventureloop.in</strong></span>
                                </a>
                                <div class="contact-detail">
                                    <span class="contact-detail-icon" aria-hidden="true">⌖</span>
                                    <span><small>Location</small><strong>Kolkata, West Bengal, India</strong></span>
                                </div>
                                <div class="contact-detail">
                                    <span class="contact-detail-icon" aria-hidden="true">◷</span>
                                    <span><small>Support hours</small><strong>Monday – Saturday · 10 AM – 6
                                            PM</strong></span>
                                </div>
                                <div class="contact-detail">
                                    <span class="contact-detail-icon" aria-hidden="true">↻</span>
                                    <span><small>Typical response</small><strong>Within 24 hours on working
                                            days</strong></span>
                                </div>
                            </div>
                            <div class="contact-support-topics">
                                <span>We can help with</span>
                                <div>
                                    <span>Bookings</span>
                                    <span>Rental dates</span>
                                    <span>Equipment</span>
                                    <span>Payments</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="content-card contact-form-card"><?php show_flash(); ?>
                            <div class="contact-form-heading">
                                <div>
                                    <div class="eyebrow-dark">SEND A MESSAGE</div>
                                    <h2>How can we help?</h2>
                                </div>
                                <span class="contact-response-badge">Usually replies within 24 hours</span>
                            </div>
                            <form method="post">
                                <div class="row g-3">
                                    <div class="col-md-6"><label class="form-label">Your name</label><input
                                            class="form-control" name="name" required placeholder="Enter your full name"
                                            value="<?= e(current_user()['name'] ?? '') ?>"></div>
                                    <div class="col-md-6"><label class="form-label">Email address</label><input
                                            class="form-control" type="email" name="email" required
                                            placeholder="you@example.com"
                                            value="<?= e(current_user()['email'] ?? '') ?>"></div>
                                    <div class="col-12"><label class="form-label">What can we help you with?</label>
                                        <select class="form-select" name="subject" required>
                                            <option value="" selected disabled>Choose a topic</option>
                                            <option>Booking or rental support</option>
                                            <option>Equipment and availability</option>
                                            <option>Payment or refund question</option>
                                            <option>Account support</option>
                                            <option>Other enquiry</option>
                                        </select>
                                    </div>
                                    <div class="col-12"><label class="form-label">Message</label><textarea
                                            class="form-control" rows="6" name="message" required
                                            placeholder="Include your booking reference, preferred rental dates, or any details that can help us respond faster."></textarea>
                                        <div class="form-text">Please don’t include passwords or payment card details.
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button class="btn btn-forest contact-submit-btn">Send message <span
                                                aria-hidden="true">→</span></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
    <?php include __DIR__ . '/footer.php'; ?>
    <script src="<?= APP_URL ?>/INDEX/app.js"></script>
</body>

</html>