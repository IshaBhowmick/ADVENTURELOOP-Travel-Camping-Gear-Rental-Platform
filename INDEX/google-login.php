<?php
include dirname(__DIR__) . '/adventureloop_db/db.php';
include dirname(__DIR__) . '/adventureloop_db/functions.php';
header('Content-Type: application/json');
$credential = $_POST['credential'] ?? '';
if (!$credential) {
    echo json_encode(['success' => false, 'message' => 'Missing Google credential']);
    exit;
}
$ch = curl_init('https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($credential));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);
$info = json_decode($response, true);
if (!$info || ($info['aud'] ?? '') !== GOOGLE_CLIENT_ID || empty($info['email_verified'])) {
    echo json_encode(['success' => false, 'message' => 'Google account could not be verified']);
    exit;
}
$email = strtolower($info['email']);
$name = $info['name'] ?? 'Google User';
$googleId = $info['sub'] ?? '';
$s = mysqli_prepare($conn, "SELECT * FROM users WHERE email=?");
mysqli_stmt_bind_param($s, 's', $email);
mysqli_stmt_execute($s);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
mysqli_stmt_close($s);
if (!$user) {
    $passwordHash = password_hash(bin2hex(random_bytes(24)), PASSWORD_DEFAULT);
    $s = mysqli_prepare($conn, "INSERT INTO users (name,email,password,role,google_id,is_verified,created_at) VALUES (?,?,?,'user',?,1,NOW())");
    mysqli_stmt_bind_param($s, 'ssss', $name, $email, $passwordHash, $googleId);
    mysqli_stmt_execute($s);
    $id = (int) mysqli_insert_id($conn);
    mysqli_stmt_close($s);
    $role = 'user';
} else {
    $id = (int) $user['id'];
    $role = $user['role'];
    $s = mysqli_prepare($conn, "UPDATE users SET google_id=?,is_verified=1 WHERE id=?");
    mysqli_stmt_bind_param($s, 'si', $googleId, $id);
    mysqli_stmt_execute($s);
    mysqli_stmt_close($s);
}
session_regenerate_id(true);
$_SESSION['user'] = ['id' => $id, 'name' => $name, 'email' => $email, 'role' => $role];
echo json_encode(['success' => true]);
