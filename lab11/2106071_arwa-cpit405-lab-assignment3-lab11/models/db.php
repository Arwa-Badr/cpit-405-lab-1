<?php
// ID: 2106071
// Name: Arwa Badr

// Shared database connection (used by every model file).
// MAMP defaults: port 8889, user root, password root.
// If you use XAMPP change to: port 3306 and password "".
function getConnection(): PDO {
    $pdo = new PDO(
        "mysql:host=localhost;port=8889;dbname=waqtaha_db;charset=utf8mb4",
        "root",
        "root"
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
}
