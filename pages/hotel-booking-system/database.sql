-- Hotel Booking Information System
-- Database: hotel_booking_db | Main table: bookings

CREATE DATABASE IF NOT EXISTS hotel_booking_db;
USE hotel_booking_db;

-- Lets you re-import this file to reset the table to the sample data.
DROP TABLE IF EXISTS bookings;

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    guest_name VARCHAR(100) NOT NULL,
    room_number VARCHAR(20) NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL
);

-- Fictional sample records
INSERT INTO bookings (guest_name, room_number, check_in, check_out) VALUES
    ('Taylor Lim', '101', '2026-11-10', '2026-11-12'),
    ('Avery Mendoza', '204', '2026-11-15', '2026-11-18'),
    ('Quinn Delos Santos', '305', '2026-12-01', '2026-12-05');
