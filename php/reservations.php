<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

date_default_timezone_set('Africa/Nairobi');
$secureCookie = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $secureCookie,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');

function respond(int $status, array $payload): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function posted_text(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action'] ?? '') === 'csrf') {
    if (empty($_SESSION['reservation_csrf'])) {
        $_SESSION['reservation_csrf'] = bin2hex(random_bytes(32));
    }
    respond(200, ['csrf_token' => $_SESSION['reservation_csrf']]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: GET, POST');
    respond(405, ['message' => 'Use the reservation form to send a request.']);
}

if (posted_text('website') !== '') {
    respond(202, ['message' => 'Your request has been received.']);
}

$submittedToken = posted_text('csrf_token');
$sessionToken = $_SESSION['reservation_csrf'] ?? '';
if (!is_string($sessionToken) || $sessionToken === '' || $submittedToken === '' || !hash_equals($sessionToken, $submittedToken)) {
    respond(403, ['message' => 'The form has expired. Refresh the page and try again.']);
}

$name = posted_text('customer_name');
$phone = posted_text('phone');
$email = posted_text('email');
$date = posted_text('reservation_date');
$time = posted_text('reservation_time');
$guestInput = posted_text('guests');
$notes = posted_text('special_requests');
$errors = [];

if ($name === '' || strlen($name) > 480) {
    $errors['customer_name'] = 'Please enter your name (up to 120 characters).';
}
if ($phone === '' || strlen($phone) > 24 || !preg_match('/^\+?[0-9][0-9\s().-]{6,22}$/', $phone)) {
    $errors['phone'] = 'Enter a valid phone number, including its country code.';
}
if ($email === '' || strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = 'Enter a valid email address.';
}
if (strlen($notes) > 4000) {
    $errors['special_requests'] = 'Please keep your note under 1,000 characters.';
}

$guestCount = filter_var($guestInput, FILTER_VALIDATE_INT);
if ($guestCount === false || $guestCount < 1 || $guestCount > 12) {
    $errors['guests'] = 'Choose a group size from 1 to 12.';
}

$timezone = new DateTimeZone('Africa/Nairobi');
$requestedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date, $timezone);
if ($requestedDate === false || $requestedDate->format('Y-m-d') !== $date) {
    $errors['reservation_date'] = 'Choose a valid reservation date.';
}
if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)) {
    $errors['reservation_time'] = 'Choose a valid reservation time.';
}
if ($requestedDate !== false && $requestedDate->format('Y-m-d') < (new DateTimeImmutable('today', $timezone))->format('Y-m-d')) {
    $errors['reservation_date'] = 'Choose today or a future date.';
}
if ($requestedDate !== false && preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)) {
    $requestedAt = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $date . ' ' . $time, $timezone);
    if ($requestedAt !== false && $requestedAt <= new DateTimeImmutable('now', $timezone)) {
        $errors['reservation_time'] = 'Choose a time that has not passed.';
    }
}

if ($errors !== []) {
    respond(422, ['message' => 'Please check the highlighted details.', 'errors' => $errors]);
}

try {
    $pdo = reservation_database();
    $statement = $pdo->prepare(
        'INSERT INTO reservations
            (customer_name, phone, email, reservation_date, reservation_time, guests, special_requests)
         VALUES
            (:customer_name, :phone, :email, :reservation_date, :reservation_time, :guests, :special_requests)'
    );
    $statement->execute([
        ':customer_name' => $name,
        ':phone' => $phone,
        ':email' => $email,
        ':reservation_date' => $date,
        ':reservation_time' => $time . ':00',
        ':guests' => $guestCount,
        ':special_requests' => $notes,
    ]);

    respond(201, [
        'message' => 'Your reservation request has been saved. We’ll be in touch to confirm it.',
    ]);
} catch (PDOException $exception) {
    error_log('Mama Njeri reservation database error: ' . $exception->getMessage());
    respond(503, ['message' => 'Reservations are temporarily unavailable. Please try again later.']);
}
