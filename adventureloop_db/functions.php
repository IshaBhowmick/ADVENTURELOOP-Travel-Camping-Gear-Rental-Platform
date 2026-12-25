<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $url): never { header("Location: $url"); exit; }
function is_logged_in(): bool { return !empty($_SESSION['user']); }
function current_user(): array { return $_SESSION['user'] ?? []; }
function require_login(): void { if (!is_logged_in()) redirect(APP_URL . '/INDEX/login.php'); }
function require_admin(): void {
    require_login();
    if ((current_user()['role'] ?? '') !== 'admin') redirect(APP_URL . '/INDEX/index.php');
}
function flash(string $type, string $message): void { $_SESSION['flash'] = ['type'=>$type, 'message'=>$message]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($f['type']) . '">' . e($f['message']) . '</div>';
    }
}
function rental_days(string $start, string $end): int {
    $a = new DateTime($start); $b = new DateTime($end);
    return max(1, (int)$a->diff($b)->days);
}
function product_available(mysqli $conn, int $productId, string $start, string $end, int $quantity = 1): bool {
    $stmt = mysqli_prepare($conn, "
        SELECT p.stock - COALESCE((
            SELECT SUM(bi.quantity)
            FROM booking_items bi
            JOIN bookings b ON b.id = bi.booking_id
            WHERE bi.product_id = p.id
              AND b.payment_status = 'paid'
              AND b.booking_status IN ('confirmed','pending')
              AND NOT (bi.end_date <= ? OR bi.start_date >= ?)
        ), 0) AS available_stock
        FROM products p WHERE p.id = ? AND p.status = 'active'
    ");
    mysqli_stmt_bind_param($stmt, 'ssi', $start, $end, $productId);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $row && (int)$row['available_stock'] >= $quantity;
}
function send_mail(string $to, string $subject, string $html): bool {
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = $_ENV['SMTP_HOST'] ?? '';
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['SMTP_USERNAME'] ?? '';
        $mail->Password = $_ENV['SMTP_PASSWORD'] ?? '';
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = (int)($_ENV['SMTP_PORT'] ?? 587);
        $mail->setFrom($_ENV['SMTP_FROM_EMAIL'] ?? '', $_ENV['SMTP_FROM_NAME'] ?? APP_NAME);
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $html;
        $mail->AltBody = strip_tags($html);
        $mail->send();
        return true;
    } catch (Throwable $e) { error_log('Mail error: ' . $e->getMessage()); return false; }
}
function money($amount): string { return '₹' . number_format((float)$amount, 2); }
