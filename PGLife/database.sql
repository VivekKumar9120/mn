CREATE DATABASE pglife;

USE pglife;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255)
);

CREATE TABLE properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    city VARCHAR(50),
    price INT,
    image VARCHAR(255),
    description TEXT
);

CREATE TABLE interested_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    property_id INT
);