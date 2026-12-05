<?php
// ID: 2106071
// Name: Arwa Badr

// Handles the trip forms: add, update and delete.
session_start();
require_once __DIR__ . '/../models/trip_model.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit;
}

function back(string $key = '', string $text = ''): void {
    $url = "../views/trips.php";
    if ($key !== '') {
        $url .= "?" . $key . "=" . urlencode($text);
    }
    header("Location: " . $url);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    back();
}

$userId = (int)$_SESSION['user_id'];   // always taken from the session
$action = $_POST['action'] ?? '';

try {
    if ($action === 'delete') {
        deleteTrip((int)($_POST['id'] ?? 0), $userId);
        back('msg', 'Trip deleted');
    }

    if ($action === 'add' || $action === 'update') {
        $name  = trim($_POST['name'] ?? '');
        $dest  = trim($_POST['destination'] ?? '');
        $start = $_POST['start_date'] ?? '';
        $end   = $_POST['end_date'] ?? '';

        if ($name === '' || $dest === '' || strlen($name) > 100 || strlen($dest) > 100) {
            back('error', 'Please fill in the trip name and destination');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $start) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end)) {
            back('error', 'Please choose valid dates');
        }
        if ($end < $start) {
            back('error', 'End date cannot be before start date');
        }

        if ($action === 'add') {
            addTrip($userId, $name, $dest, $start, $end);
            back('msg', 'Trip added');
        }

        $id = (int)($_POST['id'] ?? 0);
        if (!getTripById($id, $userId)) {
            back('error', 'Trip not found');
        }
        updateTrip($id, $userId, $name, $dest, $start, $end);
        back('msg', 'Trip updated');
    }

    back('error', 'Unknown action');
} catch (Exception $e) {
    back('error', 'Server error, please try again');
}
