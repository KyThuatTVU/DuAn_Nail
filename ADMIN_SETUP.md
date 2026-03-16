# Hướng dẫn cài đặt Admin Dashboard

## 1. Cập nhật Database

Chạy file SQL để thêm cột zalo:

```bash
mysql -u root -p nail_booking_db < database_update_zalo.sql
```

Hoặc chạy trực tiếp trong phpMyAdmin/MySQL:

```sql
USE nail_booking_db;

ALTER TABLE stores 
ADD COLUMN zalo VARCHAR(20) AFTER phone;

UPDATE stores 
SET zalo = '0452369009', 
    phone = '0452369009',
    facebook_url = 'https://facebook.com/pntbeauty'
WHERE store_id = 1;
```

## 2. Đăng nhập Admin

### Đăng nhập thông thường:
- URL: `http://localhost/DuAnWebDatLichNail/admin/login`
- Username: `admin`
- Password: `admin123`

### Đăng nhập Google (tùy chọn):
- Cần cấu hình Google OAuth trong file `.env`
- Thêm `GOOGLE_CLIENT_ID` và `GOOGLE_CLIENT_SECRET`

## 3. Các trang Admin

Sau khi đăng nhập, bạn có thể truy cập:

- **Dashboard**: `/admin/dashboard` - Tổng quan thống kê
- **Quản lý đặt lịch**: `/admin/bookings` - Xem và quản lý lịch hẹn
- **Quản lý dịch vụ**: `/admin/services` - Thêm/sửa/xóa dịch vụ
- **Quản lý thư viện**: `/admin/gallery` - Upload và quản lý hình ảnh
- **Cài đặt liên hệ**: `/admin/contact-settings` - Cấu hình nút liên hệ nổi

## 4. Tính năng

### Dashboard
- Thống kê lịch hẹn hôm nay
- Doanh thu hôm nay
- Tổng số khách hàng
- Số dịch vụ đang hoạt động
- Lịch hẹn gần đây
- Thao tác nhanh

### Quản lý đặt lịch
- Xem danh sách tất cả lịch hẹn
- Filter theo trạng thái, ngày
- Tìm kiếm theo tên, số điện thoại
- Cập nhật trạng thái (chờ xác nhận, đã xác nhận, hoàn thành, hủy)

### Quản lý dịch vụ
- Thêm dịch vụ mới
- Chỉnh sửa thông tin dịch vụ
- Xóa dịch vụ
- Hiển thị giá và thời gian

### Quản lý thư viện
- Upload hình ảnh mới
- Chỉnh sửa tiêu đề và mô tả
- Xóa hình ảnh
- Preview hình ảnh

### Cài đặt liên hệ
- Cấu hình số điện thoại
- Cấu hình số Zalo
- Cấu hình Facebook page URL
- Preview các nút nổi

## 5. Giao diện

- **Responsive**: Hoạt động tốt trên mobile, tablet, desktop
- **Dark Mode**: Chuyển đổi sáng/tối
- **Sidebar Navigation**: Menu bên trái với icons
- **Modern Design**: Gradient, shadows, animations
- **Tiếng Việt**: Giao diện hoàn toàn tiếng Việt

## 6. Bảo mật

- Session-based authentication
- Protected routes (redirect to login nếu chưa đăng nhập)
- Prepared statements (SQL injection prevention)
- XSS protection với htmlspecialchars()

## 7. Troubleshooting

### Lỗi không thể cập nhật contact settings:
- Kiểm tra đã chạy file `database_update_zalo.sql` chưa
- Kiểm tra cột `zalo` đã tồn tại trong bảng `stores`

### Lỗi không hiển thị dữ liệu:
- Kiểm tra database đã có dữ liệu mẫu chưa
- Chạy file `database_seed.sql` để thêm dữ liệu mẫu

### Lỗi 404 Not Found:
- Kiểm tra file `.htaccess` đã được cấu hình đúng
- Kiểm tra mod_rewrite đã được bật trong Apache

## 8. Phát triển tiếp

Các tính năng có thể thêm:
- CRUD đầy đủ cho Services, Gallery, Bookings
- Upload hình ảnh thực tế
- Export báo cáo Excel/PDF
- Email notifications
- SMS notifications
- Multi-store support
- Role-based permissions
