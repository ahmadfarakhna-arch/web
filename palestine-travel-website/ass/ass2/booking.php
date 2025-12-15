<?php
// booking.php - Booking form for a trip

include 'db_config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid trip ID');
}

$trip_id = (int)$_GET['id'];

try {
    $stmt = $pdo->prepare('SELECT trip_name, destination, start_date, end_date, duration_days, price, available_seats FROM trips WHERE trip_id = ?');
    $stmt->execute([$trip_id]);
    $trip = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$trip) {
        die('Trip not found');
    }
} catch (PDOException $e) {
    die('Error fetching trip: ' . htmlspecialchars($e->getMessage()));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book Trip — Palestine Travel Company</title>
</head>
<body>
    <header>
        <h1>Book Your Trip</h1>
        <nav aria-label="Main navigation">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="tour-packages.php">Tour Packages</a></li>
                <li><a href="search-trips.php">Search Trips</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Booking Details</h2>
        <p><strong>Trip:</strong> <?= htmlspecialchars($trip['trip_name']) ?></p>
        <p><strong>Destination:</strong> <?= htmlspecialchars($trip['destination']) ?></p>
        <p><strong>Dates:</strong> <?= htmlspecialchars($trip['start_date']) ?> to <?= htmlspecialchars($trip['end_date']) ?></p>
        <p><strong>Duration:</strong> <?= htmlspecialchars($trip['duration_days']) ?> days</p>
        <p><strong>Price per person:</strong> $<?= htmlspecialchars($trip['price']) ?></p>
        <p><strong>Available seats:</strong> <?= htmlspecialchars($trip['available_seats']) ?></p>

        <form action="process-booking.php" method="post">
            <input type="hidden" name="trip_id" value="<?= htmlspecialchars($trip_id) ?>">
            <input type="hidden" name="trip_name" value="<?= htmlspecialchars($trip['trip_name']) ?>">
            <input type="hidden" name="trip_price" value="<?= htmlspecialchars($trip['price']) ?>">

            <label for="customer_name">Full Name:</label>
            <input type="text" id="customer_name" name="customer_name" required><br>

            <label for="customer_email">Email:</label>
            <input type="email" id="customer_email" name="customer_email" required><br>

            <label for="customer_phone">Phone:</label>
            <input type="tel" id="customer_phone" name="customer_phone"><br>

            <label for="num_travelers">Number of Travelers:</label>
            <input type="number" id="num_travelers" name="num_travelers" min="1" required><br>

            <label for="special_requests">Special Requests:</label>
            <textarea id="special_requests" name="special_requests"></textarea><br>

            <label for="payment_method">Payment Method:</label>
            <select id="payment_method" name="payment_method" required>
                <option value="Visa">Visa</option>
                <option value="MasterCard">MasterCard</option>
            </select><br>

            <label for="card_number">Card Number (16 digits):</label>
            <input type="text" id="card_number" name="card_number" pattern="\d{16}" required><br>

            <label for="cardholder_name">Cardholder Name:</label>
            <input type="text" id="cardholder_name" name="cardholder_name" pattern="[A-Za-z\s]+" required><br>

            <label for="expiry_date">Expiry Date (MM/YYYY):</label>
            <input type="text" id="expiry_date" name="expiry_date" pattern="\d{2}/\d{4}" required><br>

            <button type="submit">Submit Booking</button>
        </form>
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