-- Thêm cột zalo vào bảng stores
USE nail_booking_db;

-- Thêm cột zalo nếu chưa có
ALTER TABLE stores 
ADD COLUMN IF NOT EXISTS zalo VARCHAR(20) AFTER phone;

-- Cập nhật dữ liệu mẫu cho store
UPDATE stores 
SET zalo = '0452369009', 
    phone = '0452369009',
    facebook_url = 'https://facebook.com/pntbeauty'
WHERE store_id = 1;

-- Nếu chưa có dữ liệu, insert mẫu
INSERT INTO stores (store_id, store_name, description, phone, zalo, email, address, facebook_url, opening_time, closing_time)
SELECT 1, 'J.Aesthetic Nail Salon', 'Premium nail salon in Gladesville, Sydney', '0452369009', '0452369009', 'info@jaesthetic.com.au', 'Gladesville, Sydney NSW', 'https://facebook.com/pntbeauty', '09:00:00', '18:00:00'
WHERE NOT EXISTS (SELECT 1 FROM stores WHERE store_id = 1);
