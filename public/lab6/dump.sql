CREATE DATABASE IF NOT EXISTS users_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE users_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Тестовий користувач (логін: admin, пароль: 123456)
-- md5('123456') = e10adc3949ba59abbe56e057f20f883e
INSERT INTO users (username, email, password) VALUES 
('admin', 'admin@example.com', 'e10adc3949ba59abbe56e057f20f883e');