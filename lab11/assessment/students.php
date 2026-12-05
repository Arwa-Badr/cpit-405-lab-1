<?php
// ID: 2106071
// Name: Arwa Badr
header('Content-Type: application/json');

// Table data stored as an array with keys
$students = [
    ["Name" => "Mohammad", "Total" => 4],
    ["Name" => "Fahad",    "Total" => 3.5]
];

echo json_encode($students);
