-- Enrollment Information System
-- Database: enrollment_db | Main table: enrollments

CREATE DATABASE IF NOT EXISTS enrollment_db;
USE enrollment_db;

-- Lets you re-import this file to reset the table to the sample data.
DROP TABLE IF EXISTS enrollments;

CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(30) NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    semester VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL
);

-- Fictional sample records
INSERT INTO enrollments (student_number, student_name, course_name, semester, status) VALUES
    ('2026-001', 'Jamie Cruz', 'Basic Web Development', '1st Semester 2026-2027', 'Enrolled'),
    ('2026-014', 'Riley Garcia', 'Database Fundamentals', '1st Semester 2026-2027', 'Dropped'),
    ('2026-027', 'Casey Navarro', 'Introduction to Programming', '1st Semester 2026-2027', 'Enrolled');
