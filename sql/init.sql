CREATE DATABASE IF NOT EXISTS restaurant CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant;

DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS dishes;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(100) NOT NULL,
    role_id INT NOT NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE dishes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    description VARCHAR(255),
    price DECIMAL(10,2) NOT NULL
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    waiter_id INT DEFAULT NULL,
    dish_id INT NOT NULL,
    quantity INT NOT NULL,
    status ENUM('Pending','Preparing','Ready to serve','Served') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (waiter_id) REFERENCES users(id),
    FOREIGN KEY (dish_id) REFERENCES dishes(id)
);

INSERT INTO roles (name) VALUES ('Administrator'), ('Chef'), ('Waiter'), ('Client');

INSERT INTO users (username, email, password, role_id) VALUES
('Admin','admin@restaurant.local','admin123',1),
('Chef','chef@restaurant.local','chef123',2),
('Camarero','waiter@restaurant.local','waiter123',3),
('Cliente','client@restaurant.local','client123',4);

INSERT INTO dishes (name, description, price) VALUES
('Ensalada César','Lechuga, pollo, queso parmesano y aderezo César', 9.50),
('Spaghetti Bolognese','Pasta con salsa de carne y tomate', 12.00),
('Hamburguesa Clásica','Carne, queso, lechuga, tomate y salsa especial', 10.00),
('Pizza Margarita','Salsa de tomate, mozzarella y albahaca fresca', 11.50);
