<?php
// ID: 2106071
// Name: Arwa Badr
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: trips.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Waqtaha</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<main class="card narrow">
    <h1>Waqtaha</h1>
    <h2>Create account</h2>

    <?php if (isset($_GET['error'])): ?>
        <p class="error"><?= htmlspecialchars($_GET['error']) ?></p>
    <?php endif; ?>

    <form action="../controllers/auth_controller.php" method="post">
        <input type="hidden" name="action" value="register">
        <label>Name
            <input name="name" maxlength="100" required>
        </label>
        <label>Email
            <input name="email" type="email" required>
        </label>
        <label>Password (min 6 characters)
            <input name="password" type="password" minlength="6" required>
        </label>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
</main>
</body>
</html>
