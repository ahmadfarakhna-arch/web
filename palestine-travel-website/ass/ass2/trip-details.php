<?php
// trip-details.php - Display trip details with itinerary, inclusions, etc.

include 'db_config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Invalid trip ID');
}

$trip_id = (int)$_GET['id'];

try {
    $stmt = $pdo->prepare('SELECT * FROM trips WHERE trip_id = ?');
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
    <title><?= htmlspecialchars($trip['trip_name']) ?> — Palestine Travel Company</title>
</head>
<body>
    <header>
        <h1>Trip Details</h1>
        <nav aria-label="Main navigation">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="tour-packages.php">Tour Packages</a></li>
                <li><a href="search-trips.php">Search Trips</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <article>
            <h2><?= htmlspecialchars($trip['trip_name']) ?></h2>
            <p><strong>Destination:</strong> <?= htmlspecialchars($trip['destination']) ?></p>
            <p><strong>Duration:</strong> <?= htmlspecialchars($trip['duration_days']) ?> days</p>
            <p><strong>Price:</strong> $<?= htmlspecialchars($trip['price']) ?></p>
            <p><strong>Dates:</strong> <?= htmlspecialchars($trip['start_date']) ?> to <?= htmlspecialchars($trip['end_date']) ?></p>
            <p><strong>Description:</strong> <?= htmlspecialchars($trip['description']) ?></p>
            <figure>
                <img src="<?= htmlspecialchars($trip['image_url']) ?>" alt="Trip image" width="400" height="250">
                <figcaption>Trip image</figcaption>
            </figure>
        </article>

        <details>
            <summary>Day-by-Day Itinerary</summary>
            <ul>
                <?php foreach (explode('|', $trip['itinerary']) as $item): ?>
                <li><?= htmlspecialchars($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </details>

        <details>
            <summary>Included Services</summary>
            <ul>
                <?php foreach (explode('|', $trip['inclusions']) as $item): ?>
                <li><?= htmlspecialchars($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </details>

        <details>
            <summary>Not Included</summary>
            <ul>
                <?php foreach (explode('|', $trip['exclusions']) as $item): ?>
                <li><?= htmlspecialchars($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </details>

        <details>
            <summary>Requirements</summary>
            <ul>
                <?php foreach (explode('|', $trip['requirements']) as $item): ?>
                <li><?= htmlspecialchars($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </details>

        <p><a href="booking.php?id=<?= htmlspecialchars($trip['trip_id']) ?>" target="_blank">Book This Trip</a></p>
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