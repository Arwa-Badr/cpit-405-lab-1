<?php
// ID: 2106071
// Name: Arwa Badr

// Ajax controller for trips: reads the request, calls the model,
// converts the resulting array to JSON and prints it.
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../models/trip_model.php';

// Protected: no session -> 401 (the JS then redirects to the login page)
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Not logged in"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "POST only"]);
    exit;
}

$userId = (int)$_SESSION['user_id'];   // always from the session, never from JS
$action = $_POST['action'] ?? 'list';

function fail(string $message): void {
    echo json_encode(["success" => false, "message" => $message]);
    exit;
}

try {
    if ($action === 'list') {
        echo json_encode(["success" => true, "data" => getTripsByUser($userId)]);

    } elseif ($action === 'add' || $action === 'update') {
        $name  = trim($_POST['name'] ?? '');
        $dest  = trim($_POST['destination'] ?? '');
        $start = $_POST['start_date'] ?? '';
        $end   = $_POST['end_date'] ?? '';

        if ($name === '' || $dest === '' || strlen($name) > 100 || strlen($dest) > 100) {
            fail("Please fill in the trip name and destination");
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $start) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $end)) {
            fail("Please choose valid dates");
        }
        if ($end < $start) {
            fail("End date cannot be before start date");
        }

        if ($action === 'add') {
            $trip = addTrip($userId, $name, $dest, $start, $end);
            echo json_encode(["success" => $trip !== null, "data" => $trip]);
        } else {
            $id = (int)($_POST['id'] ?? 0);
            if (!getTripById($id, $userId)) {
                fail("Trip not found");
            }
            updateTrip($id, $userId, $name, $dest, $start, $end);
            echo json_encode(["success" => true]);
        }

    } elseif ($action === 'delete') {
        $ok = deleteTrip((int)($_POST['id'] ?? 0), $userId);
        echo json_encode(["success" => $ok]);

    } else {
        fail("Unknown action");
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Server error"]);
}
