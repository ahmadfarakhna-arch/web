<?php
// index.php - Main landing page

include 'db_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Palestine Travel Company — Home</title>
</head>
<body>
    <header>
        <h1>Palestine Travel Company</h1>
        <figure>
            <img src="images/logo.svg" alt="Palestine Travel Company logo" width="120" height="60">
            <figcaption>Company logo</figcaption>
        </figure>
        <nav aria-label="Main navigation">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="tour-packages.php">Tour Packages</a></li>
                <li><a href="search-trips.php">Search Trips</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="hero">
            <h2>Welcome to Palestine Travel Company</h2>
            <p>This is a dynamic website for booking travel tours in Palestine. Explore our packages and book your trip.</p>
        </section>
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