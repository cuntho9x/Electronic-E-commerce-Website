create database `mvc_webstore`;
USE `mvc_webstore`;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255) DEFAULT NULL
);


INSERT INTO users (email, password) VALUES ('thang9a2004@gmail.com', '123');



CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    discount_percent INT DEFAULT 0,
    description TEXT,
    image_url VARCHAR(255),
    is_flash_sale TINYINT(1) DEFAULT 0,
    is_bestselling TINYINT(1) DEFAULT 0,
    is_new_arrival TINYINT(1) DEFAULT 0,
    reviews INT DEFAULT 0,
    quantity INT DEFAULT 0,   -- Add this column
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, category, price, discount_percent, description, image_url, is_flash_sale, is_bestselling, is_new_arrival, reviews, quantity)
VALUES
-- Điện thoại
('iPhone 15 Pro Max', 'Smartphone', 1199.00, 10, 'The latest iPhone with cutting-edge features.', 'public/images/iPhone 15 Pro Max.jpg', 1, 1, 0, 150, 100),
('Samsung Galaxy S23 Ultra', 'Smartphone', 1099.00, 15, 'Flagship smartphone from Samsung with an incredible camera.', 'public/images/Samsung Galaxy S23 Ultra.jpg', 1, 0, 0, 120, 150),
('Google Pixel 7 Pro', 'Smartphone', 899.00, 20, 'Google’s premium smartphone with clean Android experience.', 'public/images/Google Pixel 7 Pro.jpg', 0, 1, 0, 90, 200),

-- Máy tính bảng
('iPad Pro 11-inch', 'Tablet', 799.00, 12, 'Apple’s powerful tablet with M2 chip.', 'public/images/iPad Pro 11-inch.jpg', 0, 1, 1, 85, 50),
('Samsung Galaxy Tab S8+', 'Tablet', 749.00, 18, 'Large screen tablet for entertainment and productivity.', 'public/images/Samsung Galaxy Tab S8+.jpg', 1, 1, 0, 95, 75),
('Microsoft Surface Pro 9', 'Tablet', 999.00, 10, '2-in-1 tablet and laptop for professionals.', 'public/images/Microsoft Surface Pro 9.jpg', 0, 0, 1, 70, 30),

-- Máy tính xách tay
('MacBook Pro 14-inch', 'Laptop', 1999.00, 8, 'Apple’s M2 Pro-powered laptop for professionals.', 'public/images/MacBook Pro 14-inch.jpg', 0, 1, 0, 110, 40),
('Dell XPS 15', 'Laptop', 1499.00, 12, 'High-performance laptop with stunning 15-inch display.', 'public/images/Dell XPS 15.jpg', 1, 1, 0, 100, 60),
('Asus ROG Zephyrus G14', 'Laptop', 1599.00, 15, 'Gaming laptop with powerful performance.', 'public/images/Asus ROG Zephyrus G14.jpg', 0, 1, 0, 130, 50),

-- Tai nghe
('Sony WH-1000XM5', 'Headphones', 399.00, 25, 'Industry-leading noise-canceling headphones.', 'public/images/Sony WH-1000XM5.jpg', 1, 1, 0, 90, 120),
('Apple AirPods Pro 2', 'Headphones', 249.00, 20, 'Premium wireless earbuds with spatial audio.', 'public/images/Apple AirPods Pro 2.jpg', 1, 0, 0, 80, 150),
('Bose QuietComfort 45', 'Headphones', 329.00, 15, 'Comfortable and quiet headphones for audiophiles.', 'public/images/Bose QuietComfort 45.jpg', 0, 1, 0, 100, 100),

-- Phụ kiện khác
('Logitech MX Master 3', 'Mouse', 99.00, 10, 'High-precision wireless mouse for productivity.', 'public/images/Logitech MX Master 3.jpg', 0, 0, 1, 75, 200),
('Anker PowerCore 10000', 'Power Bank', 49.00, 18, 'Compact and fast-charging power bank.', 'public/images/Anker PowerCore 10000.jpg', 1, 0, 0, 60, 300),
('Samsung T7 Portable SSD', 'Storage', 129.00, 20, 'High-speed external SSD with compact design.', 'public/images/Samsung T7 Portable SSD.jpg', 0, 1, 0, 85, 120),

-- Tivi
('LG OLED C1 55-inch', 'TV', 1299.00, 15, '4K OLED TV with perfect blacks and vivid colors.', 'public/images/LG OLED C1 55-inch.jpg', 1, 1, 0, 70, 20),
('Samsung QN90A Neo QLED 65-inch', 'TV', 1599.00, 20, 'Premium 4K QLED TV with stunning brightness.', 'public/images/Samsung QN90A Neo QLED 65-inch.jpg', 0, 1, 0, 65, 10),
('Sony A90J OLED 55-inch', 'TV', 1899.00, 12, 'Flagship OLED TV with exceptional picture quality.', 'public/images/Sony A90J OLED 55-inch.jpg', 0, 1, 0, 90, 5);


CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id),
    UNIQUE KEY unique_user_product (user_id, product_id)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);



