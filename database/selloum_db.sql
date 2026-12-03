-- =========================================================
--  Selloum Atbp. - Database setup
--  How to use:
--    1. Open phpMyAdmin (http://localhost/phpmyadmin)
--    2. Click "Import", choose this file, then click "Go"
--  This creates the "selloum_db" database with sample data.
-- =========================================================

CREATE DATABASE IF NOT EXISTS selloum_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE selloum_db;

-- ---------------------------------------------------------
--  Users (customers and admins)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100) NOT NULL,
    username    VARCHAR(50)  NOT NULL UNIQUE,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------
--  Products
--  size_options: one size per line (leave empty if none)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    category      VARCHAR(50)  NOT NULL,
    price         DECIMAL(10,2) NOT NULL,
    stock         INT NOT NULL DEFAULT 0,
    size_options  TEXT,
    description   TEXT,
    image         VARCHAR(255) NOT NULL,
    is_featured   TINYINT(1) NOT NULL DEFAULT 0,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------
--  Orders and the items inside each order
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NULL,
    full_name       VARCHAR(100) NOT NULL,
    email           VARCHAR(100) NOT NULL,
    phone           VARCHAR(30)  NOT NULL,
    address         VARCHAR(255) NOT NULL,
    city            VARCHAR(100) NOT NULL,
    province        VARCHAR(100) NOT NULL,
    zip_code        VARCHAR(10)  NOT NULL,
    payment_method  VARCHAR(30)  NOT NULL,
    notes           TEXT,
    subtotal        DECIMAL(10,2) NOT NULL,
    shipping_fee    DECIMAL(10,2) NOT NULL,
    total           DECIMAL(10,2) NOT NULL,
    status          ENUM('Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Pending',
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS order_items (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    order_id      INT NOT NULL,
    product_id    INT NULL,
    product_name  VARCHAR(100) NOT NULL,
    size          VARCHAR(100),
    price         DECIMAL(10,2) NOT NULL,
    quantity      INT NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- ---------------------------------------------------------
--  Messages sent from the Contact page
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS messages (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL,
    subject     VARCHAR(150) NOT NULL,
    message     TEXT NOT NULL,
    is_read     TINYINT(1) NOT NULL DEFAULT 0,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =========================================================
--  Sample data
-- =========================================================

-- Default admin account
--   Username: admin
--   Password: admin123   (change this after your first login!)
INSERT INTO users (full_name, username, email, password, role) VALUES
('Store Admin', 'admin', 'admin@selloum.local', '$2y$10$jD6Z7/I2cY/MxUAbcqjtA.utZQov8JFmBHFPs.p8xrNS.5eFM63Ca', 'admin');

INSERT INTO products (name, category, price, stock, size_options, description, image, is_featured) VALUES
('Set A-1', 'Plant Sets', 350.00, 15,
 '1.1 ft plant, 7" x 6.5" pot\n2.2 ft plant, 7" x 6.5" pot\n3.1 ft plant, 7" x 6.5" pot',
 'Tree philodendron (Selloum) is a tropical plant with large, showy leaves that is grown as a houseplant in temperate climates. Loves medium to bright indirect light.',
 'assets/images/products/set-a-1.jpg', 1),
('Set A-2', 'Plant Sets', 180.00, 20,
 '1.1 ft plant, 7" x 6.5" pot\n2.2 ft plant, 7" x 6.5" pot',
 'A compact potted set that fits nicely on desks, shelves and window sills. Easy to care for and perfect for beginners.',
 'assets/images/products/set-a-2.jpg', 1),
('Set A-3', 'Plant Sets', 650.00, 8,
 '2.2 ft plant, 7" x 6.5" pot\n3.6 ft plant, 7" x 6.5" pot',
 'A statement plant set that gives a dramatic accent to your living room or office corner.',
 'assets/images/products/set-a-3.jpg', 1),
('Set A-4', 'Plant Sets', 350.00, 12,
 '1.1 ft plant, 7" x 6.5" pot\n2.2 ft plant, 7" x 6.5" pot',
 'A lush, leafy set that helps purify the air and freshen up any space.',
 'assets/images/products/set-a-4.jpg', 1),
('Set B-1', 'Plant Sets', 150.00, 25, '1.1 ft plant, 7" x 6.5" pot',
 'An affordable starter set for new plant parents. Water once the top soil feels dry.',
 'assets/images/products/set-b-1.jpg', 0),
('Set B-2', 'Plant Sets', 250.00, 18, '1.1 ft plant, 7" x 6.5" pot\n2.2 ft plant, 7" x 6.5" pot',
 'A healthy, well-rooted set potted and ready for display.',
 'assets/images/products/set-b-2.jpg', 0),
('Set B-3', 'Plant Sets', 170.00, 22, '1.1 ft plant, 7" x 6.5" pot',
 'A low-maintenance set that thrives in shade or indirect light.',
 'assets/images/products/set-b-3.jpg', 0),
('Set B-4', 'Plant Sets', 250.00, 14, '1.1 ft plant, 7" x 6.5" pot\n2.2 ft plant, 7" x 6.5" pot',
 'A bright, cheerful set that brings life to your home or workspace.',
 'assets/images/products/set-b-4.jpg', 0),
('Plant A-1', 'Plants', 100.00, 30, '1.1 ft plant\n2.2 ft plant',
 'A hardy indoor plant that is easy to grow and forgiving if you forget to water it.',
 'assets/images/products/plant-a-1.png', 0),
('Plant A-2', 'Plants', 260.00, 10, '2.2 ft plant\n3.1 ft plant',
 'A tall, elegant plant with glossy leaves. Best placed near a bright window.',
 'assets/images/products/plant-a-2.png', 0),
('Plant A-3', 'Plants', 190.00, 16, '1.1 ft plant\n2.2 ft plant',
 'A leafy indoor favorite that adds texture and color to any room.',
 'assets/images/products/plant-a-3.png', 0),
('Plant A-4', 'Plants', 180.00, 19, '1.1 ft plant\n2.2 ft plant',
 'A shade-loving plant that does well in offices and bedrooms.',
 'assets/images/products/plant-a-4.png', 0),
('Plant B-1', 'Plants', 130.00, 24, '1.1 ft plant',
 'A trailing plant that looks great on shelves or in hanging pots.',
 'assets/images/products/plant-b-1.jpg', 0),
('Plant B-2', 'Plants', 180.00, 17, '1.1 ft plant\n2.2 ft plant',
 'A sun-loving plant that grows quickly with regular watering.',
 'assets/images/products/plant-b-2.jpg', 0),
('Plant B-3', 'Plants', 200.00, 11, '1.1 ft plant\n2.2 ft plant',
 'A bushy plant with full foliage, ideal for patios and balconies.',
 'assets/images/products/plant-b-3.jpg', 0),
('Plant B-4', 'Plants', 140.00, 21, '1.1 ft plant',
 'A small, sturdy plant that makes a great gift.',
 'assets/images/products/plant-b-4.jpg', 0),
('Ceramic Plant Pot', 'Pots', 250.00, 40,
 '7" x 6.5" pot\n7" x 6.9" pot\n8" x 6.5" pot\n8" x 6.9" pot\n9" x 6.5" pot',
 'Exclusively available at Selloum Atbp. These pots are fired at high temperature using traditional Chinese crafts and can withstand extreme temperatures.',
 'assets/images/products/ceramic-pot.png', 0);
