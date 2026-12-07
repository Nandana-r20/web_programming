CREATE DATABASE loginform;

USE loginform;

CREATE TABLE loginform (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uname VARCHAR(50) NOT NULL,
    pword VARCHAR(255) NOT NULL
);

INSERT INTO loginform (uname, pword)
VALUES
('admin', 'admin123'),
('student', 'student123');
