CREATE DATABASE Gcontacts;
USE Gcontacts;
CREATE TABLE users (
	id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)ENGINE = InnoDB;
CREATE TABLE contacts(
	firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100) NOT NULL,
    adresse VARCHAR(255),
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id)
)ENGINE = InnoDB;
USE gcontacts;
ALTER TABLE users ADD UNIQUE (username);