/* ============================================================
   RESET + CREATE DATABASE
============================================================ */

DROP DATABASE IF EXISTS foodapp;
CREATE DATABASE foodapp;
USE foodapp;

/* ============================================================
   USERS TABLE (ADMIN + CUSTOMERS)
============================================================ */
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    bio TEXT,
    photo VARCHAR(255) DEFAULT 'default.jpg',
    role ENUM('customer','admin','delivery') DEFAULT 'customer',
    status ENUM('active','inactive','suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

/* ============================================================
   FOOD ITEMS TABLE
============================================================ */
CREATE TABLE food_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category VARCHAR(50),
    available BOOLEAN DEFAULT TRUE,
    stock INT DEFAULT 100,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

/* ============================================================
   ORDERS TABLE
============================================================ */
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,

    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,

    delivery_location VARCHAR(255),
    delivery_address TEXT NOT NULL,

    total_amount DECIMAL(10,2) NOT NULL,
    delivery_fee DECIMAL(10,2) DEFAULT 50.00,

    order_status ENUM(
        'pending','confirmed','preparing',
        'on_the_way','delivered','cancelled'
    ) DEFAULT 'pending',

    payment_method VARCHAR(50),
    payment_status ENUM('pending','completed','failed','refunded') DEFAULT 'pending',

    order_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    estimated_delivery DATETIME,
    notes TEXT,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

/* ============================================================
   ORDER ITEMS TABLE
============================================================ */
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    food_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id) REFERENCES food_items(id) ON DELETE CASCADE
) ENGINE=InnoDB;

/* ============================================================
   TRANSACTIONS TABLE
============================================================ */
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    transaction_uuid VARCHAR(100) UNIQUE,
    status ENUM('success','pending','failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

/* ============================================================
   FEEDBACK TABLE
============================================================ */
CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

/* ============================================================
   MESSAGES TABLE
============================================================ */
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    order_id INT,
    message_text TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL
) ENGINE=InnoDB;

/* ============================================================
   DEFAULT ADMIN ACCOUNT
============================================================ */
INSERT INTO users (name, email, username, password, phone, address, bio, role, photo) 
VALUES (
    'Laxmiputra',
    'admin@gmail.com',
    'admin',
    'admin@123',      -- NOTE: You MUST hash password in login
    '7483728388',
    'Bijapur, Karnataka',
    'Admin of FoodTime App',
    'admin',
    'default.jpg'
);

/* ============================================================
   SAMPLE FOOD ITEMS
============================================================ */
INSERT INTO food_items (name, description, price, image, category, stock, created_by) VALUES
('Pepperoni Pizza', 'Spicy pepperoni with cheese', 12.99, 'pizza.jpg', 'Pizza', 50, 1),
('Cheese Burger', 'Double patty with cheddar', 8.50, 'burger.jpg', 'Burger', 100, 1),
('Coke Zero', 'No sugar cola', 1.99, 'coke.jpg', 'Beverages', 200, 1);
