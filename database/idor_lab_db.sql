CREATE DATABASE IF NOT EXISTS idor_lab_db DEFAULT CHARACTER SET utf8;

USE idor_lab_db;

DROP TABLE IF EXISTS profiles;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
id INT UNSIGNED NOT NULL AUTO_INCREMENT,
username VARCHAR(50) NOT NULL,
password VARCHAR(100) NOT NULL,
created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
PRIMARY KEY (id),
UNIQUE KEY uk_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE profiles (
id INT UNSIGNED NOT NULL AUTO_INCREMENT,
user_id INT UNSIGNED NOT NULL,
full_name VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL,
phone VARCHAR(30) NOT NULL,
address VARCHAR(255) NOT NULL,
order_no VARCHAR(50) NOT NULL,
created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
PRIMARY KEY (id),
UNIQUE KEY uk_profiles_user_id (user_id),
CONSTRAINT fk_profiles_user
FOREIGN KEY (user_id) REFERENCES users (id)
ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO users (id, username, password) VALUES
(1, 'alice', 'alice123'),
(2, 'bob', 'bob123');

INSERT INTO profiles
(user_id, full_name, email, phone, address, order_no)
VALUES
(1, 'Alice Zhang', 'alice@example.local', '13800000001', 'Shanghai Pudong New Area', 'ALICE-ORDER-2026-001'),
(2, 'Bob Li', 'bob@example.local', '13900000002', 'Beijing Haidian District', 'BOB-ORDER-2026-002');