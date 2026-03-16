-- =====================================================
-- ADD IMAGE COLUMN TO SERVICES TABLE
-- =====================================================

USE nail_booking_db;

-- Add image_url column to services table
ALTER TABLE services 
ADD COLUMN image_url VARCHAR(500) NULL AFTER description;

-- Update existing services with placeholder images (optional)
UPDATE services SET image_url = 'https://images.unsplash.com/photo-1604654894610-df63bc536371?w=400' WHERE service_name LIKE '%Manicure%';
UPDATE services SET image_url = 'https://images.unsplash.com/photo-1519014816548-bf5fe059798b?w=400' WHERE service_name LIKE '%Pedicure%';
UPDATE services SET image_url = 'https://images.unsplash.com/photo-1610992015732-2449b76344bc?w=400' WHERE service_name LIKE '%Acrylic%';
UPDATE services SET image_url = 'https://images.unsplash.com/photo-1632345031435-8727f6897d53?w=400' WHERE service_name LIKE '%Art%';
UPDATE services SET image_url = 'https://images.unsplash.com/photo-1607779097040-26e80aa78e66?w=400' WHERE service_name LIKE '%Russian%';
UPDATE services SET image_url = 'https://images.unsplash.com/photo-1519014816548-bf5fe059798b?w=400' WHERE service_name LIKE '%BIAB%';
UPDATE services SET image_url = 'https://images.unsplash.com/photo-1604654894610-df63bc536371?w=400' WHERE service_name LIKE '%Gel%';

SELECT 'Image column added to services table successfully!' AS Status;
