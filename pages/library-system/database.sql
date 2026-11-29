-- Library Information System
-- Database: library_db | Main table: books

CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

-- Lets you re-import this file to reset the table to the sample data.
DROP TABLE IF EXISTS books;

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    copies INT NOT NULL
);

-- Fictional sample records
INSERT INTO books (title, author, category, copies) VALUES
    ('Introduction to PHP', 'Alex Santos', 'Technology', 3),
    ('Basics of Database Design', 'Maria Dela Cruz', 'Technology', 5),
    ('Stories from the Archipelago', 'Jose Ramirez', 'Literature', 0);
