CREATE DATABASE vuln;
USE vuln;
--create users table
CREATE TABLE users(
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100),
    password VARCHAR(255)
);

INSERT INTO users (username, password) VALUES 
('admin@example.com', 'Ddmin12344!'),
('john@example.com', 'Yass12345!' ),
('jane@example.com', 'Jane2024!');