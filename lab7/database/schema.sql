CREATE DATABASE IF NOT EXISTS windows_commands
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE windows_commands;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE commands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category_id INT NOT NULL,
    description VARCHAR(255) NOT NULL,
    syntax VARCHAR(255) NOT NULL,
    screenshot VARCHAR(255) NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE examples (
    id INT AUTO_INCREMENT PRIMARY KEY,
    command_id INT NOT NULL,
    description VARCHAR(255) NOT NULL,
    code VARCHAR(255) NOT NULL,
    FOREIGN KEY (command_id) REFERENCES commands(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
