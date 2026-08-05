CREATE DATABASE IF NOT EXISTS minishop_cse485
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE minishop_cse485;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO categories (name, description) VALUES
    ('Laptop', 'May tinh xach tay'),
    ('Chuot', 'Thiet bi tro chuot'),
    ('Ban phim', 'Ban phim co / thuong');
