<?php require_once "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Lost & Found</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Campus Lost &amp; Found</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="lost.php">Lost Items</a>
        <a href="found.php">Found Items</a>
        <a href="claims.php">Claims</a>
    </nav>
</header>
<main>
    <section class="hero">
        <h2>Lost something on campus?</h2>
        <p>Post photos of lost or found belongings, browse item pictures, and submit a claim with an optional supporting photo.</p>
        <a class="button" href="lost.php">Report Lost Item</a>
        <a class="button" href="found.php">Report Found Item</a>
    </section>
    <section class="cards">
        <div class="card">
            <h3>Lost Item Management</h3>
            <p>Add, view, edit, and delete reports about items you have lost.</p>
            <a href="lost.php">Open module →</a>
        </div>
        <div class="card">
            <h3>Found Item Management</h3>
            <p>Record items found around campus, upload a photo, and update their status.</p>
            <a href="found.php">Open module →</a>
        </div>
        <div class="card">
            <h3>Claim Management</h3>
            <p>Claim a found item with an ownership explanation and optional proof photo.</p>
            <a href="claims.php">Open module →</a>
        </div>
    </section>
    <section class="panel">
        <h3>How it works</h3>
        <ol>
            <li>Report a lost item or add a found item.</li>
            <li>Check the Found Items page for a matching item.</li>
            <li>Submit a claim with a contact number and ownership explanation.</li>
            <li>Submit a claim and optionally attach a supporting photo; review and update claim status on the Claims page.</li>
        </ol>
        <p class="small">Demo project for DBMS Lab. Do not enter sensitive personal information.</p>
    </section>
</main>
<footer>Campus Lost &amp; Found System · DBMS Lab Mini Project</footer>
</body>
</html>
