-- Student Information System
-- Database: student_db | Main table: students

CREATE DATABASE IF NOT EXISTS studentsys_db;
USE studentsys_db;

-- Lets you re-import this file to reset the table to the sample data.
DROP TABLE IF EXISTS students_sys_tb;

CREATE TABLE students_sys_tb (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(30) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    course VARCHAR(100) NOT NULL,
    year_level INT NOT NULL
);

-- Fictional sample records
INSERT INTO students_sys_tb (student_number, full_name, email, course, year_level) VALUES
    ('2026-002', 'Morgan Reyes', 'morgan@example.com', 'BS Information Technology', 1),
    ('2026-018', 'Jordan Bautista', 'jordan.bautista@example.com', 'BS Computer Science', 3),
    ('2026-031', 'Sam Villanueva', 'sam.v@example.com', 'BS Information Systems', 2);
