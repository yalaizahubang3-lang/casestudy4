CREATE DATABASE IF NOT EXISTS parking_permit_db;
USE parking_permit_db;
CREATE TABLE IF NOT EXISTS permits (
 id INT AUTO_INCREMENT PRIMARY KEY,
 owner_name VARCHAR(100) NOT NULL,
 vehicle_plate VARCHAR(20) NOT NULL,
 valid_from DATE NOT NULL,
 valid_until DATE NOT NULL
);
INSERT INTO permits (owner_name, vehicle_plate, valid_from, valid_until) VALUES
('Quinn Navarro','GHI-2468','2026-11-10','2026-11-12'),
('Avery Cruz','JKL-1357','2026-12-01','2026-12-03'),
('Morgan Dela Rosa','MNO-8642','2026-12-10','2026-12-15');
