-- Run this in phpMyAdmin SQL tab
CREATE DATABASE IF NOT EXISTS distributed_db;
USE distributed_db;

CREATE TABLE IF NOT EXISTS students (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    name      VARCHAR(100) NOT NULL,
    reg_no    VARCHAR(50)  NOT NULL,
    course    VARCHAR(100) NOT NULL,
    email     VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data
INSERT INTO students (name, reg_no, course, email) VALUES
('Alice Kamau',  'KAB/001/2024', 'Computer Science', 'alice@kabarak.ac.ke'),
('Brian Otieno', 'KAB/002/2024', 'Information Technology', 'brian@kabarak.ac.ke'),
('Carol Wanjiku', 'KAB/003/2024', 'Computer Science', 'carol@kabarak.ac.ke');
