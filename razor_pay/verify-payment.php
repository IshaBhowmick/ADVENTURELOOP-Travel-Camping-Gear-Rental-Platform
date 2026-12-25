
<?php
include __DIR__ . '/../adventureloop_db/db.php';
include __DIR__ . '/../adventureloop_db/functions.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../INDEX/my-orders.php');
}

$paymentId = trim($_POST['razorpay_payment_id'] ?? '');
$orderId = trim($_POST['razorpay_order_id'] ?? '');
$signature = trim($_POST['razorpay_signature'] ?? '');

$bookingId = (int)($_SESSION['pending_booking_id'] ?? 0);

if (!$paymentId || !$orderId || !$signature || !$bookingId) {
    flash('danger', 'Payment details are missing. Please contact support if money was deducted.');
    redirect('../INDEX/my-orders.php');
}


$s = mysqli_prepare($conn,
    "SELECT * FROM bookings
     WHERE id = ? AND user_id = ?"
);
$userId = (int) current_user()['id'];
mysqli_stmt_bind_param($s, 'ii', $bookingId, $userId);
mysqli_stmt_execute($s);
$booking = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
mysqli_stmt_close($s);

if (!$booking || empty($booking['razorpay_order_id'])) {
    flash('danger', 'Booking not found.');
    redirect('../INDEX/my-orders.php');
}


$storedOrderId = $booking['razorpay_order_id'];

if (!hash_equals($storedOrderId, $orderId)) {
    flash('danger', 'Payment order does not match your booking.');
    redirect('../INDEX/my-orders.php');
}


$expectedSignature = hash_hmac(
    'sha256',
    $storedOrderId . '|' . $paymentId,
    RAZORPAY_KEY_SECRET
);

if (!hash_equals($expectedSignature, $signature)) {
    flash('danger', 'Payment signature verification failed.');
    redirect('../INDEX/my-orders.php');
}


$ch = curl_init(
    'https://api.razorpay.com/v1/payments/' . rawurlencode($paymentId)
);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERPWD => RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_CONNECTTIMEOUT => 15,
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);
$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

$payment = json_decode($response ?: '', true);

if ($response === false || $http < 200 || $http >= 300 ||
    empty($payment['id'])) {

    error_log('Razorpay payment fetch error: ' . $curlError);

    flash('warning', 'Unable to verify payment status right now. Please contact support.');
    redirect('../INDEX/my-orders.php');
}


$expectedAmount = (int)round((float)$booking['total_amount'] * 100);

if (
    ($payment['order_id'] ?? '') !== $storedOrderId ||
    (int)($payment['amount'] ?? 0) !== $expectedAmount ||
    ($payment['currency'] ?? '') !== 'INR'
) {
    flash('danger', 'Payment details do not match your booking.');
    redirect('../INDEX/my-orders.php');
}


if (($payment['status'] ?? '') !== 'captured') {
    flash(
        'warning',
        'Payment is not captured yet. Please contact support if money was deducted.'
    );
    redirect('../INDEX/my-orders.php');
}

if ($booking['payment_status'] === 'paid') {
    flash('success', 'This booking has already been confirmed.');
    redirect('../INDEX/my-orders.php');
}

if ($booking['payment_status'] !== 'pending') {
    flash('warning', 'This booking cannot be confirmed. Please contact support.');
    redirect('../INDEX/my-orders.php');
}

try {
    $transactionStarted = false;
    mysqli_begin_transaction($conn);
    $transactionStarted = true;

    
    $s = mysqli_prepare($conn,
        "SELECT * FROM bookings
         WHERE id = ? AND user_id = ?
         FOR UPDATE"
    );
    mysqli_stmt_bind_param($s, 'ii', $bookingId, $userId);
    mysqli_stmt_execute($s);
    $lockedBooking = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    mysqli_stmt_close($s);

    if (!$lockedBooking ||
        $lockedBooking['payment_status'] !== 'pending' ||
        $lockedBooking['razorpay_order_id'] !== $storedOrderId) {
        throw new Exception('Booking is no longer pending.');
    }

    $s = mysqli_prepare($conn,
        "SELECT bi.*, p.name
         FROM booking_items bi
         JOIN products p ON p.id = bi.product_id
         WHERE bi.booking_id = ?
         FOR UPDATE"
    );
    mysqli_stmt_bind_param($s, 'i', $bookingId);
    mysqli_stmt_execute($s);
    $result = mysqli_stmt_get_result($s);
    $items = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $items[] = $row;
    }
    mysqli_stmt_close($s);

    if (!$items) {
        throw new Exception('No booking items found.');
    }

    foreach ($items as $item) {
        if (!product_available(
            $conn,
            (int)$item['product_id'],
            $item['start_date'],
            $item['end_date'],
            (int)$item['quantity']
        )) {
            throw new Exception('Stock unavailable for ' . $item['name']);
        }
    }

    $s = mysqli_prepare($conn,
        "UPDATE bookings
         SET payment_id = ?,
             payment_status = 'paid',
             booking_status = 'confirmed'
         WHERE id = ? AND payment_status = 'pending'"
    );

    mysqli_stmt_bind_param($s, 'si', $paymentId, $bookingId);
    mysqli_stmt_execute($s);

    if (mysqli_stmt_affected_rows($s) !== 1) {
        throw new Exception('Booking could not be updated.');
    }
    mysqli_stmt_close($s);

    $s = mysqli_prepare($conn,
        "UPDATE booking_items
         SET item_status = 'confirmed'
         WHERE booking_id = ?"
    );
    mysqli_stmt_bind_param($s, 'i', $bookingId);
    mysqli_stmt_execute($s);
    mysqli_stmt_close($s);

    mysqli_commit($conn);
    $transactionStarted = false;

} catch (Throwable $e) {

    if ($transactionStarted) {
        mysqli_rollback($conn);
    }

    error_log('Booking confirmation error: ' . $e->getMessage());

    flash(
        'warning',
        'Payment was received but booking confirmation needs manual review. Please contact support.'
    );

    redirect('../INDEX/my-orders.php');
}


$emailBody = '
<h2>Booking confirmed!</h2>
<p>Your ADVENTURELOOP payment was verified successfully.</p>
<p>Booking reference: ' . e($booking['booking_code']) . '</p>
<p>Total: ' . money($booking['total_amount']) . '</p>
<p>Payment ID: ' . e($paymentId) . '</p>
';

$mailSent = send_mail(
    current_user()['email'],
    'Your ADVENTURELOOP booking is confirmed',
    $emailBody
);

unset(
    $_SESSION['cart'],
    $_SESSION['rental_quote'],
    $_SESSION['rental_quote_total'],
    $_SESSION['pending_booking_id'],
    $_SESSION['razorpay_order_id']
);

if ($mailSent) {
    flash('success', 'Payment verified! Your rental booking is confirmed. Confirmation email sent.');
} else {
    flash('success', 'Payment verified! Your rental booking is confirmed. Email notification could not be sent.');
}

redirect('../INDEX/my-orders.php');
