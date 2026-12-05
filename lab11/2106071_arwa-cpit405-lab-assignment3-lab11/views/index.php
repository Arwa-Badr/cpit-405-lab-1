<?php
// ID: 2106071
// Name: Arwa Badr
session_start();
header("Location: " . (isset($_SESSION['user_id']) ? "trips.php" : "login.php"));
exit;
