CREATE DATABASE complaint_system;
USE complaint_system;

-- USERS TABLE
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(100),
    role VARCHAR(20) DEFAULT 'user',
    created_at DATETIME
);

-- COMPLAINTS TABLE
CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    subject VARCHAR(200),
    category VARCHAR(100),
    description TEXT,
    status VARCHAR(50) DEFAULT 'Pending',
    created_at DATETIME
);

-- DEFAULT ADMIN USER
INSERT INTO users (name, email, password, role, created_at)
VALUES ('Administrator', 'admin@gmail.com', 'admin123', 'admin', NOW());
