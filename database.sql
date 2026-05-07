-- Texcer Hot Database Schema
-- Run: CREATE DATABASE texcer_db; USE texcer_db;

SET FOREIGN_KEY_CHECKS = 0;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admin table
CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    level_options JSON, -- e.g. ["1","2","3","4","5"] for mie
    toppings JSON, -- e.g. ["Telur","Ayam","Sapi"]
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Carts table
CREATE TABLE carts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Cart items
CREATE TABLE cart_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cart_id INT,
    product_id INT,
    quantity INT DEFAULT 1,
    level VARCHAR(10),
    toppings JSON,
    drink_type ENUM('hangat', 'es', NULL),
    notes TEXT,
    FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Addresses table
CREATE TABLE addresses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    name VARCHAR(255),
    phone VARCHAR(20),
    address TEXT NOT NULL,
    lat DECIMAL(10,8),
    lng DECIMAL(11,8),
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Orders table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cart_id INT,
    user_id INT,
    address_id INT,
    subtotal DECIMAL(10,2) NOT NULL,
    shipping_cost DECIMAL(10,2) NOT NULL DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'preparing', 'shipping', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50),
    tracking_code VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (address_id) REFERENCES addresses(id) ON DELETE SET NULL
);

-- Order items
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10,2),
    level VARCHAR(10),
    toppings JSON,
    drink_type ENUM('hangat', 'es', NULL),
    notes TEXT,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Reviews table
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT,
    product_id INT,
    user_id INT,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Notifications table
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    title VARCHAR(255),
    message TEXT,
    type ENUM('order', 'promo', 'system'),
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Shipments table
CREATE TABLE shipments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT,
    tracking_code VARCHAR(100),
    status VARCHAR(100),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Vouchers table
CREATE TABLE vouchers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    code VARCHAR(50) UNIQUE,
    title VARCHAR(255),
    type ENUM('percent', 'fixed') DEFAULT 'percent',
    value DECIMAL(10,2) DEFAULT 0,
    min_order DECIMAL(10,2) DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Favorites table
CREATE TABLE favorites (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    product_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_fav (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

SET FOREIGN_KEY_CHECKS = 1;

-- Seed data

INSERT INTO admin (email, password, name) VALUES 
('texcerhot@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Texcer Hot Admin'); -- password: texcerhot

-- Seed user examples for profile/voucher/favorite (password: 123456)
INSERT INTO users (name, email, phone, password) VALUES
('Raka','raka@gmail.com','081234567890','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Siti','siti@gmail.com','081298765432','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Vouchers dummy for user_id=1,2
INSERT INTO vouchers (user_id, code, title, type, value, min_order, is_active) VALUES
(1,'HOT10','Diskon 10% untuk Pesanan','percent',10,25000,1),
(1,'PISA5','Potongan Rp 5K','fixed',5000,20000,1),
(2,'VIP15','Diskon VIP 15%','percent',15,30000,1);

-- Favorites dummy (user_id=1 favorite product 1 & 3)
INSERT INTO favorites (user_id, product_id) VALUES
(1,1),(1,3),(2,2);

-- 5 categories visible in UI
INSERT INTO categories (id, name, image, is_active) VALUES 
(1, 'Semua', 'https://via.placeholder.com/100?text=All', 1),
(2, 'Mie', 'https://via.placeholder.com/100?text=Mie', 1),
(3, 'Mercon', 'https://via.placeholder.com/100?text=Mercon', 1),
(4, 'Dimsum', 'https://via.placeholder.com/100?text=Dimsum', 1),
(5, 'Minuman', 'https://via.placeholder.com/100?text=Drink', 1);

-- Products seed (sesuai kebutuhan katalog UI)
-- Kategori: Mie (2 produk), Mercon (2 produk), Dimsum (3 produk), Minuman (5 produk)
INSERT INTO products (category_id, name, description, image, price, stock, level_options, toppings, is_active) VALUES

-- Mie (2)
(2, 'Mie Pedas Level 1', 'Pedas level 1 - gurih hot & fresh', 'https://images.unsplash.com/photo-1541599468178-0b560a229440?w=600', 25000, 50, '["1","2","3","4","5"]', '["Telur","Ayam"]', 1),
(2, 'Mie Pedas Level 4', 'Pedas level 4 - makin nendang!', 'https://images.unsplash.com/photo-1541599468178-0b560a229440?w=600', 33000, 35, '["1","2","3","4","5"]', '["Ayam","Sapi"]', 1),

-- Mercon (2)
(3, 'Mercon Ayam', 'Ayam pedas mercon - hot banget!', 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=600', 45000, 40, NULL, '["Telur","Ayam"]', 1),
(3, 'Mercon Sapi', 'Sapi pedas mercon - smoky & spicy', 'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=600', 52000, 25, NULL, '["Telur","Sapi"]', 1),

-- Dimsum (3)
(4, 'Dimsum Goreng', 'Dimsum crispy - renyah premium', 'https://images.unsplash.com/photo-1582613562532-7a2ea90eba54?w=600', 20000, 100, NULL, NULL, 1),
(4, 'Dimsum Ayam Keju', 'Dimsum creamy keju - meleleh!', 'https://images.unsplash.com/photo-1582613562532-7a2ea90eba54?w=600', 26000, 80, NULL, NULL, 1),
(4, 'Dimsum Udang', 'Dimsum udang gurih - juicy!', 'https://images.unsplash.com/photo-1582613562532-7a2ea90eba54?w=600', 30000, 60, NULL, NULL, 1),

-- Minuman (5)
(5, 'Es Teh', 'Teh manis dingin - segar dingin', 'https://images.unsplash.com/photo-1572497925046-8aa49626b6af?w=600', 8000, 200, NULL, NULL, 1),
(5, 'Teh Hangat', 'Teh hangat premium - cozy heat', 'https://images.unsplash.com/photo-1572497925046-8aa49626b6af?w=600', 7000, 200, NULL, NULL, 1),
(5, 'Es Jeruk', 'Jeruk segar dingin - citrus punch', 'https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?w=600', 12000, 150, NULL, NULL, 1),
(5, 'Es Milo', 'Coklat milo dingin - guilty pleasure', 'https://images.unsplash.com/photo-1511920170033-f8396924c348?w=600', 16000, 120, NULL, NULL, 1),
(5, 'Lemon Tea', 'Lemon tea segar - balance manis-asam', 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600', 14000, 100, NULL, NULL, 1);

-- Indexes for performance
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_products_category ON products(category_id);
CREATE INDEX idx_orders_user ON orders(user_id);
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_vouchers_user ON vouchers(user_id);
CREATE INDEX idx_favorites_user ON favorites(user_id);

