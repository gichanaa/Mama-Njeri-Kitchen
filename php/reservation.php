<?php
require_once __DIR__ . '/connection.php';
date_default_timezone_set('Africa/Nairobi');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function respond(int $code, bool $success, string $message): void {
    http_response_code($code);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}
function field(string $key): string {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, false, 'Please submit the reservation form.');
}
$name = field('name');
$email = field('email');
$phone = field('phone');
$date = field('date');
$guests = filter_var(field('guests'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 30]]);
$meal = field('meal');
$requests = field('requests');
$parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
$digits = preg_replace('/\D/', '', $phone);
$meals = ['', 'Nyama Choma', 'Ugali & Beef', 'Chicken Pilau', 'Chapati & Beans', 'Other'];
if ($name === '' || strlen($name) > 120 || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($phone) > 25 || !preg_match('/^\+?[-0-9 ()]+$/D', $phone) || strlen($digits) < 7 || strlen($digits) > 15 ||
    !$parsedDate || $parsedDate->format('Y-m-d') !== $date || $date < date('Y-m-d') ||
    $guests === false || !in_array($meal, $meals, true) || strlen($requests) > 1000) {
    respond(422, false, 'Please enter valid reservation details. Dates cannot be in the past and guests must be between 1 and 30.');
}
try {
    $pdo = connectDatabase();
    $statement = $pdo->prepare('INSERT INTO reservations (full_name, email, phone, reservation_date, guests, preferred_meal, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $statement->execute([$name, $email, $phone, $date, $guests, $meal ?: null, $requests ?: null]);
    respond(201, true, 'Reservation request saved. Your reference is #' . $pdo->lastInsertId() . '. Please contact the restaurant to confirm.');
} catch (Throwable $error) {
    error_log('Reservation save failed: ' . $error->getMessage());
    respond(503, false, 'Reservation could not be saved. Check the database connection and try again.');
}
