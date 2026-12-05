<?php
// ID: 2106071
// Name: Arwa Badr

$host = "127.0.0.1";
$user = "root";
$pass = "root";   // password in MAMP
$port = 8889;     // MySQL port in MAMP

$conn = new mysqli($host, $user, $pass, "", $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SHOW DATABASES;");

echo "<h3>Databases</h3><ul>";
while ($row = $result->fetch_assoc()) {
    echo "<li>" . htmlspecialchars($row['Database']) . "</li>";
}
echo "</ul>";

$conn->close();
