-- Sample data for J.Aesthetic nail salon

USE nail_booking_db;

-- Insert store information
INSERT INTO stores (store_name, description, phone, email, address, facebook_url, tiktok_url, instagram_url, opening_time, closing_time) VALUES
('J.Aesthetic', 'Premium nail salon in Gladesville, Sydney', '(02) 9879 1234', 'info@jaesthetic.com.au', '267 Victoria Rd, Gladesville NSW 2111', 'https://facebook.com/jaesthetic', 'https://tiktok.com/jaesthetic', 'https://instagram.com/jaesthetic', '09:00:00', '18:00:00');

-- Insert services
INSERT INTO services (store_id, service_name, description, price, duration_minutes, is_active) VALUES
(1, 'Classic Manicure', 'Professional manicure with polish application', 45.00, 30, 1),
(1, 'Gel Manicure', 'Long-lasting gel manicure with UV curing', 65.00, 45, 1),
(1, 'Acrylic Nails', 'Full acrylic nail extensions with design', 75.00, 60, 1),
(1, 'Nail Art Design', 'Custom nail art design on natural or artificial nails', 55.00, 45, 1),
(1, 'Russian Manicure', 'Premium Russian manicure with cuticle care', 85.00, 60, 1),
(1, 'BIAB Nails', 'Builder in a bottle nails for natural look', 70.00, 50, 1),
(1, 'Classic Pedicure', 'Professional pedicure with polish', 50.00, 40, 1),
(1, 'Gel Pedicure', 'Long-lasting gel pedicure', 70.00, 50, 1),
(1, 'Spa Pedicure', 'Luxurious spa pedicure with massage', 90.00, 60, 1),
(1, 'Foot Massage', 'Relaxing foot and leg massage', 40.00, 30, 1);

-- Insert sample gallery images
INSERT INTO gallery_images (store_id, image_url, image_title, description, display_order, is_active) VALUES
(1, 'https://via.placeholder.com/400x300?text=Nail+Design+1', 'Elegant Pink Nails', 'Classic pink manicure with French tips', 1, 1),
(1, 'https://via.placeholder.com/400x300?text=Nail+Design+2', 'Glitter Glamour', 'Sparkly glitter nail design', 2, 1),
(1, 'https://via.placeholder.com/400x300?text=Nail+Design+3', 'Floral Art', 'Beautiful floral nail art', 3, 1),
(1, 'https://via.placeholder.com/400x300?text=Nail+Design+4', 'Ombre Effect', 'Gradient ombre nail design', 4, 1),
(1, 'https://via.placeholder.com/400x300?text=Nail+Design+5', 'Geometric Patterns', 'Modern geometric nail patterns', 5, 1),
(1, 'https://via.placeholder.com/400x300?text=Nail+Design+6', 'Nude Elegance', 'Sophisticated nude nail design', 6, 1),
(1, 'https://via.placeholder.com/400x300?text=Nail+Design+7', 'Marble Effect', 'Trendy marble nail effect', 7, 1),
(1, 'https://via.placeholder.com/400x300?text=Nail+Design+8', 'Chrome Nails', 'Shiny chrome nail finish', 8, 1),
(1, 'https://via.placeholder.com/400x300?text=Nail+Design+9', 'Pastel Dreams', 'Soft pastel nail colors', 9, 1);

-- Insert sample customers
INSERT INTO customers (phone, name, email) VALUES
('0412345678', 'Sarah Johnson', 'sarah@example.com'),
('0487654321', 'Emma Wilson', 'emma@example.com'),
('0498765432', 'Jessica Brown', 'jessica@example.com'),
('0456789012', 'Michelle Davis', 'michelle@example.com'),
('0423456789', 'Lisa Anderson', 'lisa@example.com');

-- Insert sample bookings
INSERT INTO bookings (store_id, customer_id, service_id, booking_date, booking_time, duration_minutes, status, notes) VALUES
(1, 1, 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00', 30, 'confirmed', 'First time customer'),
(1, 2, 2, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '11:00:00', 45, 'confirmed', ''),
(1, 3, 3, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '14:00:00', 60, 'pending', 'Wants pink acrylic nails'),
(1, 4, 5, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '15:30:00', 60, 'confirmed', 'Regular customer'),
(1, 5, 7, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '09:30:00', 40, 'pending', '');
