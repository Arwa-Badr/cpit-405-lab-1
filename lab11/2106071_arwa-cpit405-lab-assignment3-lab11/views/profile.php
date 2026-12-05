<?php
// ID: 2106071
// Name: Arwa Badr
session_start();

// Protected page
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_to'] = 'profile.php';
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/../models/user_model.php';

$error = $_GET['error'] ?? '';
$msg   = $_GET['msg'] ?? '';

try {
    $user = findUserById((int)$_SESSION['user_id']);
} catch (Exception $e) {
    $user  = null;
    $error = 'Could not load your profile';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Waqtaha</title>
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

<main class="card narrow">
    <h1>My profile</h1>

    <?php if ($error !== ''): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <?php if ($msg !== ''): ?><p class="ok"><?= htmlspecialchars($msg) ?></p><?php endif; ?>

    <?php if ($user): ?>
    <form action="../controllers/profile_controller.php" method="post">
        <input type="hidden" name="action" value="update_name">
        <label>Email (cannot be changed)
            <input value="<?= htmlspecialchars($user['email']) ?>" disabled>
        </label>
        <label>Name
            <input name="name" maxlength="100" required value="<?= htmlspecialchars($user['name']) ?>">
        </label>
        <button type="submit">Save name</button>
    </form>
    <?php endif; ?>
</main>
</body>
</html>
