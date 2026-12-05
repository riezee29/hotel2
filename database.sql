CREATE DATABASE IF NOT EXISTS hotel_reservation;
USE hotel_reservation;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    username VARCHAR(60) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer','moderator') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(10) NOT NULL UNIQUE,
    room_type ENUM('Single Bedroom','Double Bedroom','Triple Bedroom','Deluxe Room') NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS prices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_type ENUM('Single Bedroom','Double Bedroom','Triple Bedroom','Deluxe Room') NOT NULL UNIQUE,
    price_3_hours DECIMAL(10,2) NOT NULL,
    price_10_hours DECIMAL(10,2) NOT NULL,
    price_22_hours DECIMAL(10,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    room_id INT NOT NULL,
    check_in DATETIME NOT NULL,
    check_out DATETIME NOT NULL,
    duration_hours INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Approved','Cancelled','Completed') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_res_user FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT fk_res_room FOREIGN KEY (room_id) REFERENCES rooms(id),
    INDEX idx_room_dates (room_id, check_in, check_out),
    INDEX idx_res_status (status)
);

INSERT IGNORE INTO rooms (room_number, room_type) VALUES
('S01','Single Bedroom'),('S02','Single Bedroom'),('S03','Single Bedroom'),('S04','Single Bedroom'),('S05','Single Bedroom'),
('S06','Single Bedroom'),('S07','Single Bedroom'),('S08','Single Bedroom'),('S09','Single Bedroom'),('S10','Single Bedroom'),
('D01','Double Bedroom'),('D02','Double Bedroom'),('D03','Double Bedroom'),
('T01','Triple Bedroom'),('T02','Triple Bedroom'),('T03','Triple Bedroom'),('T04','Triple Bedroom'),('T05','Triple Bedroom'),
('DX01','Deluxe Room'),('DX02','Deluxe Room');

INSERT INTO prices (room_type, price_3_hours, price_10_hours, price_22_hours) VALUES
('Single Bedroom',525,1750,3850),
('Double Bedroom',600,2000,4400),
('Triple Bedroom',675,2250,4950),
('Deluxe Room',750,2500,5500)
ON DUPLICATE KEY UPDATE
price_3_hours=VALUES(price_3_hours),
price_10_hours=VALUES(price_10_hours),
price_22_hours=VALUES(price_22_hours);

-- Create a moderator account through setup_admin.php after importing this database.
