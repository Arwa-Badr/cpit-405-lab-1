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

require_once __DIR__ . '/../models/trip_model.php';

$userId = (int)$_SESSION['user_id'];
$error  = $_GET['error'] ?? '';
$msg    = $_GET['msg'] ?? '';

try {
    $trips   = getTripsByUser($userId);
    $editing = isset($_GET['edit']) ? getTripById((int)$_GET['edit'], $userId) : null;
} catch (Exception $e) {
    $trips   = [];
    $editing = null;
    $error   = 'Could not load trips from the database';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Trips - Waqtaha</title>
    <link rel="stylesheet" href="../css/style.css">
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

    <?php if ($error !== ''): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <?php if ($msg !== ''): ?><p class="ok"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

    <h2><?= $editing ? 'Edit trip' : 'Add a trip' ?></h2>
    <form action="../controllers/trip_controller.php" method="post" class="row">
        <input type="hidden" name="action" value="<?= $editing ? 'update' : 'add' ?>">
        <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?= (int)$editing['id'] ?>">
        <?php endif; ?>
        <input name="name" placeholder="Trip name" maxlength="100" required
               value="<?= htmlspecialchars($editing['name'] ?? '') ?>">
        <input name="destination" placeholder="Destination" maxlength="100" required
               value="<?= htmlspecialchars($editing['destination'] ?? '') ?>">
        <input name="start_date" type="date" required value="<?= htmlspecialchars($editing['start_date'] ?? '') ?>">
        <input name="end_date" type="date" required value="<?= htmlspecialchars($editing['end_date'] ?? '') ?>">
        <button type="submit"><?= $editing ? 'Save' : 'Add' ?></button>
        <?php if ($editing): ?><a class="btn-link" href="trips.php">Cancel</a><?php endif; ?>
    </form>

    <h2>My trips</h2>
    <ul class="list">
    <?php foreach ($trips as $t): ?>
        <li>
            <div>
                <strong><?= htmlspecialchars($t['name']) ?></strong><br>
                <?= htmlspecialchars($t['destination']) ?> &middot;
                <?= htmlspecialchars($t['start_date']) ?> to <?= htmlspecialchars($t['end_date']) ?>
            </div>
            <div class="actions">
                <a class="btn-link" href="trips.php?edit=<?= (int)$t['id'] ?>">Edit</a>
                <form action="../controllers/trip_controller.php" method="post" class="inline"
                      onsubmit="return confirm('Delete this trip?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                    <button type="submit" class="danger">Delete</button>
                </form>
            </div>
        </li>
    <?php endforeach; ?>
    <?php if (count($trips) === 0): ?>
        <li>No trips yet. Add your first one above.</li>
    <?php endif; ?>
    </ul>
</main>
</body>
</html>
