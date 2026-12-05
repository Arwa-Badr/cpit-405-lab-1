<?php
// ID: 2106071
// Name: Arwa Badr

// Handles register, login and logout forms.
session_start();
require_once __DIR__ . '/../models/user_model.php';

function go(string $page, string $key = '', string $text = ''): void {
    $url = "../views/" . $page;
    if ($key !== '') {
        $url .= "?" . $key . "=" . urlencode($text);
    }
    header("Location: " . $url);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    go('login.php');
}

$action = $_POST['action'] ?? '';

try {
    if ($action === 'register') {
        $name  = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $pass  = $_POST['password'] ?? '';

        if ($name === '' || strlen($name) > 100) {
            go('register.php', 'error', 'Please enter a valid name');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            go('register.php', 'error', 'Please enter a valid email');
        }
        if (strlen($pass) < 6) {
            go('register.php', 'error', 'Password must be at least 6 characters');
        }
        if (findUserByEmail($email)) {
            go('register.php', 'error', 'This email is already registered');
        }
        createUser($name, $email, $pass);
        go('login.php', 'msg', 'Account created, please log in');

    } elseif ($action === 'login') {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $user  = findUserByEmail($email);

        if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];

            // Return to the page the visitor originally asked for
            $allowed = ['trips.php', 'profile.php'];
            $target  = $_SESSION['redirect_to'] ?? 'trips.php';
            unset($_SESSION['redirect_to']);
            go(in_array($target, $allowed, true) ? $target : 'trips.php');
        }
        go('login.php', 'error', 'Wrong email or password');

    } elseif ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        go('login.php', 'msg', 'You have been logged out');

    } else {
        go('login.php');
    }
} catch (Exception $e) {
    go('login.php', 'error', 'Server error, please try again');
}
