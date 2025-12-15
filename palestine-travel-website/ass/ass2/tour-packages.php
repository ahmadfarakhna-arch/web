<?php
// tour-packages.php - Display all trips in a table

include 'db_config.php';

try {
    $stmt = $pdo->query('SELECT trip_id, trip_name, destination, duration_days, price, start_date, available_seats FROM trips');
    $trips = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Error fetching trips: ' . htmlspecialchars($e->getMessage()));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tour Packages — Palestine Travel Company</title>
</head>
<body>
    <header>
        <h1>Tour Packages</h1>
        <nav aria-label="Main navigation">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="search-trips.php">Search Trips</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Available Tour Packages</h2>
        <table>
            <thead>
                <tr>
                    <th>Trip Name</th>
                    <th>Destination</th>
                    <th>Duration</th>
                    <th>Price</th>
                    <th>Start Date</th>
                    <th>Available Seats</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trips as $trip): ?>
                <tr>
                    <td><a href="trip-details.php?id=<?= htmlspecialchars($trip['trip_id']) ?>"><?= htmlspecialchars($trip['trip_name']) ?></a></td>
                    <td><?= htmlspecialchars($trip['destination']) ?></td>
                    <td><?= htmlspecialchars($trip['duration_days']) ?> days</td>
                    <td>$<?= htmlspecialchars($trip['price']) ?></td>
                    <td><?= htmlspecialchars($trip['start_date']) ?></td>
                    <td><?= htmlspecialchars($trip['available_seats']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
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