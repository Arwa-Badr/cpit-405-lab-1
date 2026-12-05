<?php
// ID: 2106071
// Name: Arwa Badr

// Model for the "users" table only.
require_once __DIR__ . '/db.php';

function findUserByEmail(string $email): ?array {
    $stmt = getConnection()->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function findUserById(int $id): ?array {
    $stmt = getConnection()->prepare("SELECT id, name, email FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function createUser(string $name, string $email, string $password): bool {
    $stmt = getConnection()->prepare(
        "INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)"
    );
    return $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
}

function updateUserName(int $id, string $name): bool {
    $stmt = getConnection()->prepare("UPDATE users SET name = ? WHERE id = ?");
    return $stmt->execute([$name, $id]);
}
