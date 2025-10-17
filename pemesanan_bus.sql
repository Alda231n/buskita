-- pemesanan_bus.sql (v2)
CREATE DATABASE IF NOT EXISTS pemesanan_bus;
USE pemesanan_bus;

-- tabel users
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- tabel buses
CREATE TABLE IF NOT EXISTS buses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  route_from VARCHAR(100) NOT NULL,
  route_to VARCHAR(100) NOT NULL,
  depart_time TIME NOT NULL,
  price INT NOT NULL,
  seats_total INT DEFAULT 40,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- tabel bookings (dengan payment_code dan payment_status)
CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  bus_id INT NOT NULL,
  seat_number VARCHAR(10),
  passenger_name VARCHAR(150) NOT NULL,
  phone VARCHAR(30),
  status ENUM('pending','confirmed','cancelled') DEFAULT 'pending',
  payment_code VARCHAR(100),
  payment_status ENUM('pending','success','failed') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE
);

-- sample users (passwords already hashed)
INSERT IGNORE INTO users (id, name, email, password, role) VALUES
(1,'Admin Bus', 'admin@bus.com', '$2y$10$M4D2xWv3bYI3PRl6VDcHZeIMWvvSyGxjFhFxMxQIZadIDhCklXRS6', 'admin'),
(2,'Rani User', 'rani@user.com', '$2y$10$POTl6gIzAvFjWkW3g6yiCeF8goM4qv4b2s8YdU7XvRfrE9bFSzLOK', 'user');

-- sample buses
INSERT IGNORE INTO buses (id, name, route_from, route_to, depart_time, price, seats_total) VALUES
(1,'Bus Maju Lancar', 'Bandung', 'Jakarta', '07:00:00', 120000, 40),
(2,'Bus Harapan Jaya', 'Surabaya', 'Yogyakarta', '09:30:00', 180000, 45),
(3,'Bus Gunung Harta', 'Jakarta', 'Semarang', '06:00:00', 150000, 40),
(4,'Bus Sinar Jaya', 'Bekasi', 'Bandung', '08:00:00', 130000, 40),
(5,'Bus Eka Cepat', 'Denpasar', 'Surabaya', '05:00:00', 200000, 42);

-- sample bookings (updated to include payment_code and payment_status)
INSERT IGNORE INTO bookings (id, user_id, bus_id, seat_number, passenger_name, phone, status, payment_code, payment_status)
VALUES
(1, 2, 1, 'A1', 'Rani', '081234567890', 'confirmed', 'INV-0001', 'success'),
(2, 2, 3, 'B2', 'Rani', '081234567890', 'pending', 'INV-0002', 'pending');
