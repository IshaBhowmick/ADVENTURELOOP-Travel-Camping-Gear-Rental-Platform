
<?php
include __DIR__ . '/../adventureloop_db/db.php';
include __DIR__ . '/../adventureloop_db/functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../INDEX/cart.php');
}

if (RAZORPAY_KEY_ID === '' || RAZORPAY_KEY_SECRET === '') {
    exit('Razorpay Test Mode keys are missing from your .env file.');
}

$rows = $_SESSION['rental_quote'] ?? [];

if (!$rows || !is_array($rows)) {
    flash('danger', 'Your rental cart is empty. Please try again.');
    redirect('../INDEX/cart.php');
}

$bookingId = 0;
$transactionStarted = false;
$receipt = 'AL' . date('ymdHis') . random_int(100, 999);
$total = 0;
$items = [];

try {
    
    foreach ($rows as $r) {
        $productId = (int)($r['product']['id'] ?? 0);
        $quantity = (int)($r['quantity'] ?? 0);
        $start = $r['start'] ?? '';
        $end = $r['end'] ?? '';

        if ($productId <= 0 || $quantity <= 0) {
            throw new Exception('Invalid rental item.');
        }

        $startDate = DateTime::createFromFormat('Y-m-d', $start);
        $endDate = DateTime::createFromFormat('Y-m-d', $end);

        if (!$startDate || !$endDate ||
            $startDate->format('Y-m-d') !== $start ||
            $endDate->format('Y-m-d') !== $end ||
            $endDate <= $startDate) {
            throw new Exception('Please select valid rental dates.');
        }

        $s = mysqli_prepare($conn,
            "SELECT id, name, daily_price, stock
             FROM products
             WHERE id = ? AND status = 'active'"
        );
        mysqli_stmt_bind_param($s, 'i', $productId);
        mysqli_stmt_execute($s);
        $product = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
        mysqli_stmt_close($s);

        if (!$product) {
            throw new Exception('A selected product is no longer available.');
        }

        if (!product_available($conn, $productId, $start, $end, $quantity)) {
            throw new Exception($product['name'] . ' is not available for those dates.');
        }

        $days = rental_days($start, $end);
        $dailyPrice = (float)$product['daily_price'];
        $lineTotal = round($dailyPrice * $days * $quantity, 2);

        $items[] = [
            'product_id' => $productId,
            'start' => $start,
            'end' => $end,
            'days' => $days,
            'daily_price' => $dailyPrice,
            'quantity' => $quantity,
            'line_total' => $lineTotal
        ];

        $total += $lineTotal;
    }

    $total = round($total, 2);

    if ($total <= 0) {
        throw new Exception('Invalid payment amount.');
    }

    $amountPaise = (int)round($total * 100);

    
    mysqli_begin_transaction($conn);
    $transactionStarted = true;

    $s = mysqli_prepare($conn,
        "INSERT INTO bookings
         (user_id, booking_code, total_amount, payment_id,
          payment_status, booking_status, created_at)
         VALUES (?, ?, ?, NULL, 'pending', 'pending', NOW())"
    );

    $userId = (int) current_user()['id'];
    mysqli_stmt_bind_param($s, 'isd', $userId, $receipt, $total);
    mysqli_stmt_execute($s);

    $bookingId = (int) mysqli_insert_id($conn);
    mysqli_stmt_close($s);

    $itemStmt = mysqli_prepare($conn,
        "INSERT INTO booking_items
         (booking_id, product_id, start_date, end_date, days,
          daily_price, quantity, line_total, item_status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')"
    );

    foreach ($items as $item) {
        $itemBookingId = $bookingId;
        $itemProductId = $item['product_id'];
        $itemStart = $item['start'];
        $itemEnd = $item['end'];
        $itemDays = $item['days'];
        $itemDailyPrice = $item['daily_price'];
        $itemQuantity = $item['quantity'];
        $itemLineTotal = $item['line_total'];
        mysqli_stmt_bind_param($itemStmt, 'iissdidi', $itemBookingId, $itemProductId, $itemStart, $itemEnd, $itemDays, $itemDailyPrice, $itemQuantity, $itemLineTotal);
        mysqli_stmt_execute($itemStmt);
    }

    mysqli_stmt_close($itemStmt);
    mysqli_commit($conn);
    $transactionStarted = false;

    
    $payload = json_encode([
        'amount' => $amountPaise,
        'currency' => 'INR',
        'receipt' => $receipt,
        'notes' => [
            'booking_id' => (string)$bookingId
        ]
    ]);

    $ch = curl_init('https://api.razorpay.com/v1/orders');

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_USERPWD => RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $order = json_decode($response ?: '', true);

    if ($response === false || $http < 200 || $http >= 300 ||
        empty($order['id'])) {

        $s = mysqli_prepare($conn,
            "UPDATE bookings
             SET payment_status = 'failed'
             WHERE id = ? AND user_id = ?"
        );
        $userId = (int) current_user()['id'];
        mysqli_stmt_bind_param($s, 'ii', $bookingId, $userId);
        mysqli_stmt_execute($s);
        mysqli_stmt_close($s);

        error_log('Razorpay order error: ' . $curlError . ' | ' . (string)$response);

        throw new Exception('Unable to create payment order. Please try again.');
    }

    
    $s = mysqli_prepare($conn,
        "UPDATE bookings
         SET razorpay_order_id = ?
         WHERE id = ? AND user_id = ?"
    );

    $razorpayOrderId = $order['id'];
    $userId = (int) current_user()['id'];
    mysqli_stmt_bind_param($s, 'sii', $razorpayOrderId, $bookingId, $userId);
    mysqli_stmt_execute($s);
    mysqli_stmt_close($s);

    $_SESSION['pending_booking_id'] = $bookingId;

} catch (Throwable $e) {

    if ($transactionStarted) {
        mysqli_rollback($conn);
    }

    error_log('Checkout error: ' . $e->getMessage());

    if ($bookingId > 0 && !empty($order['id'])) {
        $s = mysqli_prepare($conn,
            "UPDATE bookings SET payment_status='failed'
             WHERE id=? AND user_id=? AND payment_status='pending'"
        );
        $userId = (int) current_user()['id'];
        mysqli_stmt_bind_param($s, 'ii', $bookingId, $userId);
        mysqli_stmt_execute($s);
        mysqli_stmt_close($s);
    }

    flash('danger', $e->getMessage());
    redirect('../INDEX/cart.php');
}

$pageTitle = 'Secure Payment';
$role = current_user()['role'] ?? '';
$amountPaise = (int)$order['amount'];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= APP_URL ?>/INDEX/style.css?v=20261225-site-theme" rel="stylesheet">
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark site-nav">
    <div class="container">
        <a class="navbar-brand" href="<?= APP_URL ?>/INDEX/index.php">
            <span class="brand-mark">A</span>
            ADVENTURE<span class="brand-light">LOOP</span>
        </a>
    </div>
</nav>

<main>
<section class="section">
    <div class="container">
        <div class="auth-card text-center">
            <div class="eyebrow-dark">SECURE CHECKOUT</div>
            <h2 class="mt-2">Complete your rental</h2>

            <p class="muted">
                Booking <?= e($receipt) ?>
            </p>

            <h1 class="my-4"><?= money($total) ?></h1>

            <p class="muted">
                Pay securely using Razorpay.
            </p>

            <button id="payButton" class="btn btn-forest btn-lg w-100">
                Pay <?= money($total) ?> with Razorpay
            </button>

            <p id="payMessage" class="small muted mt-3"></p>
        </div>
    </div>
</section>
</main>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
const options = {
    key: <?= json_encode(RAZORPAY_KEY_ID) ?>,
    amount: <?= $amountPaise ?>,
    currency: "INR",
    name: "ADVENTURELOOP",
    description: "Equipment rental",
    order_id: <?= json_encode($order['id']) ?>,

    handler: function(response) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'verify-payment.php';

        for (const [key, value] of Object.entries(response)) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            form.appendChild(input);
        }

        document.body.appendChild(form);
        form.submit();
    },

    prefill: {
        name: <?= json_encode(current_user()['name']) ?>,
        email: <?= json_encode(current_user()['email']) ?>
    },

    theme: {
        color: "#285f49"
    },

    modal: {
        ondismiss: function() {
            document.getElementById('payMessage').textContent =
                "Payment window closed. Your booking is still pending.";
        }
    }
};

document.getElementById('payButton').addEventListener('click', function() {
    const checkout = new Razorpay(options);

    checkout.on('payment.failed', function(response) {
        document.getElementById('payMessage').textContent =
            response.error.description || "Payment failed. Please try again.";
    });

    checkout.open();
});
</script>

<?php include __DIR__ . '/../INDEX/footer.php'; ?>
</body>
</html>
