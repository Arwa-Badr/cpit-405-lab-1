<?php
// ID: 2106071
// Name: Arwa Badr

// Handles the profile form (edit display name).
session_start();
require_once __DIR__ . '/../models/user_model.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit;
}

function back(string $key, string $text): void {
    header("Location: ../views/profile.php?" . $key . "=" . urlencode($text));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    back('error', 'Invalid request');
}

try {
    if (($_POST['action'] ?? '') === 'update_name') {
        $name = trim($_POST['name'] ?? '');
        if ($name === '' || strlen($name) > 100) {
            back('error', 'Please enter a valid name');
        }
        updateUserName((int)$_SESSION['user_id'], $name);
        $_SESSION['user_name'] = $name;
        back('msg', 'Name updated');
    }
    back('error', 'Unknown action');
} catch (Exception $e) {
    back('error', 'Server error, please try again');
}
