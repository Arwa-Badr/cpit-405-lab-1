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
    <title>Login - Waqtaha</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<main class="card narrow">
    <h1>Waqtaha</h1>
    <p class="subtitle">Find the best time for your activity.</p>
    <h2>Login</h2>

    <?php if (isset($_GET['error'])): ?>
        <p class="error"><?= htmlspecialchars($_GET['error']) ?></p>
    <?php endif; ?>
    <?php if (isset($_GET['msg'])): ?>
        <p class="ok"><?= htmlspecialchars($_GET['msg']) ?></p>
    <?php endif; ?>

    <form action="../controllers/auth_controller.php" method="post">
        <input type="hidden" name="action" value="login">
        <label>Email
            <input name="email" type="email" required>
        </label>
        <label>Password
            <input name="password" type="password" required>
        </label>
        <button type="submit">Login</button>
    </form>
    <p>No account yet? <a href="register.php">Create one</a></p>
</main>
</body>
</html>
