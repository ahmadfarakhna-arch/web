<?php
// process-booking.php - Process booking and update database

include 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request');
}

// Validate required fields
$required = ['trip_id', 'trip_name', 'trip_price', 'customer_name', 'customer_email', 'num_travelers', 'payment_method', 'card_number', 'cardholder_name', 'expiry_date'];
foreach ($required as $field) {
    if (empty($_POST[$field])) {
        die('Missing required field: ' . htmlspecialchars($field));
    }
}

$trip_id = (int)$_POST['trip_id'];
$trip_name = $_POST['trip_name'];
$trip_price = (float)$_POST['trip_price'];
$customer_name = $_POST['customer_name'];
$customer_email = $_POST['customer_email'];
$customer_phone = $_POST['customer_phone'] ?? '';
$num_travelers = (int)$_POST['num_travelers'];
$special_requests = $_POST['special_requests'] ?? '';
$payment_method = $_POST['payment_method'];
$card_number = $_POST['card_number'];
$cardholder_name = $_POST['cardholder_name'];
$expiry_date = $_POST['expiry_date'];

// Additional validations
if (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email format');
}
if (!preg_match('/^\d{16}$/', $card_number)) {
    die('Invalid card number');
}
if (!preg_match('/^[A-Za-z\s]+$/', $cardholder_name)) {
    die('Invalid cardholder name');
}
if (!preg_match('/^\d{2}\/\d{4}$/', $expiry_date)) {
    die('Invalid expiry date format');
}

// Check available seats
try {
    $stmt = $pdo->prepare('SELECT available_seats FROM trips WHERE trip_id = ?');
    $stmt->execute([$trip_id]);
    $trip = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$trip || $trip['available_seats'] < $num_travelers) {
        die('Not enough available seats');
    }
} catch (PDOException $e) {
    die('Error checking seats: ' . htmlspecialchars($e->getMessage()));
}

// Calculate total
$total_amount = $trip_price * $num_travelers;

// Insert booking
try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare('INSERT INTO bookings (trip_id, customer_name, customer_email, customer_phone, num_travelers, total_amount, payment_method, card_number, special_requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$trip_id, $customer_name, $customer_email, $customer_phone, $num_travelers, $total_amount, $payment_method, $card_number, $special_requests]);

    $booking_id = $pdo->lastInsertId();

    // Update available seats
    $stmt = $pdo->prepare('UPDATE trips SET available_seats = available_seats - ? WHERE trip_id = ?');
    $stmt->execute([$num_travelers, $trip_id]);

    $pdo->commit();
} catch (PDOException $e) {
    $pdo->rollBack();
    die('Error processing booking: ' . htmlspecialchars($e->getMessage()));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Confirmation — Palestine Travel Company</title>
</head>
<body>
    <header>
        <h1>Booking Confirmation</h1>
        <nav aria-label="Main navigation">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="tour-packages.php">Tour Packages</a></li>
                <li><a href="search-trips.php">Search Trips</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Thank you for your booking!</h2>
        <p><strong>Booking ID:</strong> <?= htmlspecialchars($booking_id) ?></p>
        <p><strong>Customer Name:</strong> <?= htmlspecialchars($customer_name) ?></p>
        <p><strong>Trip Name:</strong> <?= htmlspecialchars($trip_name) ?></p>
        <p><strong>Number of Travelers:</strong> <?= htmlspecialchars($num_travelers) ?></p>
        <p><strong>Total Amount:</strong> $<?= htmlspecialchars($total_amount) ?></p>
    </main>

    <footer>
        <address>
            Palestine Travel Company<br>
            Ramallah, Palestine<br>
            Phone: 059-000-0000<br>
            Email: <a href="mailto:info@palestinetravel.example">info@palestinetravel.example</a>
        </address>
        <nav aria-label="Footer links">
            <ul>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Gallery</a></li>
                <li><a href="#">FAQ</a></li>
            </ul>
        </nav>
    </footer>
</body>
</html>