CREATE DATABASE IF NOT EXISTS parcel_records
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE parcel_records;

DROP TABLE IF EXISTS records;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE records (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(20) NOT NULL,
  phone VARCHAR(15) NOT NULL,
  email VARCHAR(50) NOT NULL,
  state VARCHAR(50) NOT NULL,
  gender VARCHAR(10) NOT NULL
);

-- Login: admin / Admin@123
INSERT INTO users (username, password) VALUES
('admin', '$2y$10$MvejTV.a1pvSii/mnpl0ne2XezMR58.CcmR8ce.4ZKY3rouI9RPQG');

INSERT INTO records (name, phone, email, state, gender) VALUES
('Farah Nadia', '0123456781', 'farah@example.com', 'Terengganu', 'Female'),
('Ahmad Faiz', '0123456782', 'ahmad@example.com', 'Kelantan', 'Male'),
('Siti Aminah', '0123456783', 'siti@example.com', 'Pahang', 'Female'),
('Daniel Lee', '0123456784', 'daniel@example.com', 'Selangor', 'Male'),
('Kavitha Raj', '0123456785', 'kavitha@example.com', 'Perak', 'Female'),
('Zulkifli Omar', '0123456786', 'zul@example.com', 'Johor', 'Male');
