<?php
// ID: 2106071
// Name: Arwa Badr

// Model for the "trips" table only.
require_once __DIR__ . '/db.php';

function getTripsByUser(int $userId): array {
    $stmt = getConnection()->prepare(
        "SELECT * FROM trips WHERE user_id = ? ORDER BY start_date"
    );
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getTripById(int $id, int $userId): ?array {
    $stmt = getConnection()->prepare("SELECT * FROM trips WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function addTrip(int $userId, string $name, string $dest, string $start, string $end): ?array {
    $pdo = getConnection();
    $stmt = $pdo->prepare(
        "INSERT INTO trips (user_id, name, destination, start_date, end_date) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->execute([$userId, $name, $dest, $start, $end]);
    return getTripById((int)$pdo->lastInsertId(), $userId);
}

function updateTrip(int $id, int $userId, string $name, string $dest, string $start, string $end): bool {
    $stmt = getConnection()->prepare(
        "UPDATE trips SET name = ?, destination = ?, start_date = ?, end_date = ?
         WHERE id = ? AND user_id = ?"
    );
    return $stmt->execute([$name, $dest, $start, $end, $id, $userId]);
}

function deleteTrip(int $id, int $userId): bool {
    $stmt = getConnection()->prepare("DELETE FROM trips WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);
    return $stmt->rowCount() > 0;
}
