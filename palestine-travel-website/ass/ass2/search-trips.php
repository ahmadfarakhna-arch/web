<?php
// search-trips.php - Search form and results

include 'db_config.php';

$results = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $destination = $_POST['destination'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $min_price = $_POST['min_price'] ?? '';
    $max_price = $_POST['max_price'] ?? '';
    $min_duration = $_POST['min_duration'] ?? '';

    $sql = 'SELECT trip_id, trip_name, destination, duration_days, price, start_date, available_seats FROM trips WHERE 1=1';
    $params = [];

    if ($destination) {
        $sql .= ' AND destination LIKE ?';
        $params[] = '%' . $destination . '%';
    }
    if ($start_date) {
        $sql .= ' AND start_date >= ?';
        $params[] = $start_date;
    }
    if ($end_date) {
        $sql .= ' AND end_date <= ?';
        $params[] = $end_date;
    }
    if ($min_price) {
        $sql .= ' AND price >= ?';
        $params[] = $min_price;
    }
    if ($max_price) {
        $sql .= ' AND price <= ?';
        $params[] = $max_price;
    }
    if ($min_duration) {
        $sql .= ' AND duration_days >= ?';
        $params[] = $min_duration;
    }

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die('Error searching trips: ' . htmlspecialchars($e->getMessage()));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Trips — Palestine Travel Company</title>
</head>
<body>
    <header>
        <h1>Search Trips</h1>
        <nav aria-label="Main navigation">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="tour-packages.php">Tour Packages</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Search for Trips</h2>
        <form method="post">
            <label for="destination">Destination:</label>
            <input type="text" id="destination" name="destination"><br>

            <label for="start_date">Start Date:</label>
            <input type="date" id="start_date" name="start_date"><br>

            <label for="end_date">End Date:</label>
            <input type="date" id="end_date" name="end_date"><br>

            <label for="min_price">Min Price:</label>
            <input type="number" id="min_price" name="min_price" step="0.01"><br>

            <label for="max_price">Max Price:</label>
            <input type="number" id="max_price" name="max_price" step="0.01"><br>

            <label for="min_duration">Min Duration (days):</label>
            <input type="number" id="min_duration" name="min_duration"><br>

            <button type="submit">Search</button>
        </form>

        <?php if ($results): ?>
        <h3>Search Results</h3>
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
                <?php foreach ($results as $trip): ?>
                <tr>
                    <td><a href="trip-details.php?id=<?= htmlspecialchars($trip['trip_id']) ?>" target="_blank"><?= htmlspecialchars($trip['trip_name']) ?></a></td>
                    <td><?= htmlspecialchars($trip['destination']) ?></td>
                    <td><?= htmlspecialchars($trip['duration_days']) ?> days</td>
                    <td>$<?= htmlspecialchars($trip['price']) ?></td>
                    <td><?= htmlspecialchars($trip['start_date']) ?></td>
                    <td><?= htmlspecialchars($trip['available_seats']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <p>No trips found matching your criteria.</p>
        <?php endif; ?>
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