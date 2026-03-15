-- =====================================================
-- COMPLETE DATABASE SETUP FOR NAIL BOOKING SYSTEM
-- =====================================================

-- Create database
CREATE DATABASE IF NOT EXISTS nail_booking_db;
USE nail_booking_db;

-- =====================================================
-- 1. STORES TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS stores (
    store_id INT PRIMARY KEY AUTO_INCREMENT,
    store_name VARCHAR(255) NOT NULL,
    description TEXT,
    phone VARCHAR(20),
    zalo VARCHAR(20),
    facebook VARCHAR(255),
    email VARCHAR(100),
    address VARCHAR(255),
    facebook_url VARCHAR(255),
    tiktok_url VARCHAR(255),
    instagram_url VARCHAR(255),
    opening_time TIME,
    closing_time TIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- 2. SHOPS TABLE (3 locations)
-- =====================================================
CREATE TABLE IF NOT EXISTS shops (
    shop_id INT PRIMARY KEY AUTO_INCREMENT,
    shop_name VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    opening_time TIME,
    closing_time TIME,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- 3. ADMINS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS admins (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    google_id VARCHAR(255) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    name VARCHAR(100),
    role ENUM('admin', 'super_admin') DEFAULT 'admin',
    store_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (store_id) REFERENCES stores(store_id)
);

-- =====================================================
-- 4. SERVICES TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS services (
    service_id INT PRIMARY KEY AUTO_INCREMENT,
    store_id INT NOT NULL,
    service_name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    duration_minutes INT DEFAULT 30,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (store_id) REFERENCES stores(store_id)
);

-- =====================================================
-- 5. CUSTOMERS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS customers (
    customer_id INT PRIMARY KEY AUTO_INCREMENT,
    phone VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- 6. BOOKINGS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS bookings (
    booking_id INT PRIMARY KEY AUTO_INCREMENT,
    store_id INT NOT NULL,
    shop_id INT,
    customer_id INT NOT NULL,
    service_id INT NOT NULL,
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    duration_minutes INT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (store_id) REFERENCES stores(store_id),
    FOREIGN KEY (shop_id) REFERENCES shops(shop_id),
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id),
    FOREIGN KEY (service_id) REFERENCES services(service_id),
    UNIQUE KEY unique_booking (shop_id, booking_date, booking_time)
);

-- =====================================================
-- 7. GALLERY IMAGES TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS gallery_images (
    image_id INT PRIMARY KEY AUTO_INCREMENT,
    store_id INT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    image_title VARCHAR(100),
    description TEXT,
    display_order INT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (store_id) REFERENCES stores(store_id)
);

-- =====================================================
-- 8. STATISTICS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS statistics (
    stat_id INT PRIMARY KEY AUTO_INCREMENT,
    store_id INT NOT NULL,
    stat_date DATE NOT NULL,
    total_bookings INT DEFAULT 0,
    completed_bookings INT DEFAULT 0,
    cancelled_bookings INT DEFAULT 0,
    total_revenue DECIMAL(12, 2) DEFAULT 0,
    stat_type ENUM('daily', 'monthly', 'yearly') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (store_id) REFERENCES stores(store_id),
    UNIQUE KEY unique_stat (store_id, stat_date, stat_type)
);

-- =====================================================
-- 9. PRICE HISTORY TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS price_history (
    price_id INT PRIMARY KEY AUTO_INCREMENT,
    service_id INT NOT NULL,
    old_price DECIMAL(10, 2),
    new_price DECIMAL(10, 2) NOT NULL,
    changed_by INT,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES services(service_id),
    FOREIGN KEY (changed_by) REFERENCES admins(admin_id)
);

-- =====================================================
-- 10. CONTACTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS contacts (
    contact_id INT PRIMARY KEY AUTO_INCREMENT,
    store_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (store_id) REFERENCES stores(store_id)
);

-- =====================================================
-- CREATE INDEXES
-- =====================================================
CREATE INDEX idx_bookings_store_date ON bookings(store_id, booking_date);
CREATE INDEX idx_bookings_shop_date ON bookings(shop_id, booking_date);
CREATE INDEX idx_bookings_customer ON bookings(customer_id);
CREATE INDEX idx_bookings_status ON bookings(status);
CREATE INDEX idx_services_store ON services(store_id);
CREATE INDEX idx_gallery_store ON gallery_images(store_id);
CREATE INDEX idx_statistics_store_date ON statistics(store_id, stat_date);
CREATE INDEX idx_contacts_store ON contacts(store_id);

-- =====================================================
-- INSERT SAMPLE DATA
-- =====================================================

-- Insert main store
INSERT INTO stores (store_name, description, phone, zalo, facebook, email, address, opening_time, closing_time) VALUES
('Professional Nail Salons', 'Premium nail salon group with 3 locations across Sydney', '0452369009', '0452369009', 'https://facebook.com/pntbeauty', 'info@pntbeauty.com.au', 'Sydney, NSW', '09:00:00', '17:30:00')
ON DUPLICATE KEY UPDATE store_name = store_name;

-- Insert 3 shops
INSERT INTO shops (shop_name, address, phone, opening_time, closing_time, is_active) VALUES
('Professionals Shop', '19, 2 Olive Road, Baulkham Hill NSW 2153', '0452369009', '09:00:00', '17:30:00', TRUE),
('Ruby Nails Shop', '16, Lennox Village Shopping Centre, Cnr. Great Western Hwy & Pyramid St., Emu Plains NSW 2750', '0452369009', '09:00:00', '17:30:00', TRUE),
('Fresh Nails Shop', '10, Emerton Village Shopping Centre, Bnr Bunting St & Jersey Rd, Emerton NSW 2770', '0452369009', '09:00:00', '17:30:00', TRUE)
ON DUPLICATE KEY UPDATE shop_name = shop_name;

-- Insert sample services
INSERT INTO services (store_id, service_name, description, price, duration_minutes, is_active) VALUES
(1, 'Classic Manicure', 'Traditional manicure with polish', 45.00, 45, TRUE),
(1, 'Gel Manicure', 'Long-lasting gel polish manicure', 65.00, 60, TRUE),
(1, 'Acrylic Full Set', 'Full set of acrylic nails', 85.00, 90, TRUE),
(1, 'Nail Art Design', 'Custom nail art design', 15.00, 30, TRUE),
(1, 'Classic Pedicure', 'Traditional pedicure with polish', 55.00, 60, TRUE),
(1, 'Spa Pedicure', 'Luxurious spa pedicure treatment', 75.00, 75, TRUE),
(1, 'Russian Manicure', 'Precision Russian manicure technique', 80.00, 90, TRUE),
(1, 'BIAB Nails', 'Builder in a bottle nail treatment', 70.00, 75, TRUE)
ON DUPLICATE KEY UPDATE service_name = service_name;

-- =====================================================
-- COMPLETION MESSAGE
-- =====================================================
SELECT 'Database setup completed successfully!' AS Status;
SELECT COUNT(*) AS 'Total Shops' FROM shops;
SELECT COUNT(*) AS 'Total Services' FROM services;
