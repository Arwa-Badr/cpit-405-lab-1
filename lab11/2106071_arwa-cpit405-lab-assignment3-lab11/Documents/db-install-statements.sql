-- ID: 2106071
-- Name: Arwa Badr
-- Waqtaha - database creation and sample data

CREATE DATABASE IF NOT EXISTS waqtaha_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE waqtaha_db;

DROP TABLE IF EXISTS trips;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Sample user -> email: demo@waqtaha.com | password: password
INSERT INTO users (name, email, password_hash) VALUES
('Demo User', 'demo@waqtaha.com',
 '$2y$10$sD5n1QIvJ4TL.6qqs3Uy0.UxyV8jWQ3NHs8TWpZJJnwUwp3BXhNki');

INSERT INTO trips (user_id, name, destination, start_date, end_date) VALUES
(1, 'Beach weekend',    'Jeddah', '2026-12-18', '2026-12-20'),
(1, 'Photography trip', 'Abha',   '2027-01-05', '2027-01-08'),
(1, 'Morning runs',     'Riyadh', '2027-02-10', '2027-02-14');
