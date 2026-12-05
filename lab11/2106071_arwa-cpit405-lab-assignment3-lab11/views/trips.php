<?php
// ID: 2106071
// Name: Arwa Badr
session_start();

// Protected page: visitors go to login, then come back here afterwards
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_to'] = 'trips.php';
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Trips - Waqtaha</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/trips.js" defer></script>
</head>
<body>
<nav class="topbar">
    <strong>Waqtaha</strong>
    <span class="spacer"></span>
    <a href="trips.php">Trips</a>
    <a href="profile.php">Profile</a>
    <form action="../controllers/auth_controller.php" method="post" class="inline">
        <input type="hidden" name="action" value="logout">
        <button type="submit" class="link">Logout</button>
    </form>
</nav>

<main class="card">
    <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h1>

    <h2 id="formTitle">Add a trip</h2>
    <div class="row" id="tripForm">
        <input type="hidden" id="tripId">
        <input id="name" placeholder="Trip name" maxlength="100">
        <input id="destination" placeholder="Destination" maxlength="100">
        <input id="start_date" type="date">
        <input id="end_date" type="date">
        <button id="saveBtn" type="button">Add</button>
        <button id="cancelBtn" type="button" hidden>Cancel</button>
    </div>

    <h2>My trips</h2>
    <button id="loadBtn" type="button">Refresh</button>
    <p id="message" class="error"></p>
    <p id="status" class="ok"></p>
    <ul id="tripList" class="list"></ul>
</main>
</body>
</html>
