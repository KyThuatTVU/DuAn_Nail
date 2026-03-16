# Hướng dẫn sử dụng chức năng CRUD trong Admin

## Tổng quan
Đã thêm đầy đủ các chức năng Thêm, Xóa, Sửa cho:
- ✅ Quản lý dịch vụ (Services)
- ✅ Quản lý thư viện ảnh (Gallery)
- ✅ Quản lý đặt lịch (Bookings)

## 1. Quản lý Dịch Vụ (/admin/services)

### Thêm dịch vụ mới
1. Nhấn nút "Thêm dịch vụ mới"
2. Điền thông tin:
   - Tên dịch vụ
   - Mô tả
   - Giá (A$)
   - Thời gian (phút)
3. Nhấn "Lưu"

### Sửa dịch vụ
1. Nhấn nút "Sửa" trên card dịch vụ
2. Cập nhật thông tin
3. Nhấn "Lưu"

### Xóa dịch vụ
1. Nhấn nút "Xóa" trên card dịch vụ
2. Xác nhận xóa
3. Dịch vụ sẽ bị ẩn (soft delete)

## 2. Quản lý Thư viện Ảnh (/admin/gallery)

### Thêm ảnh mới
1. Nhấn nút "Tải ảnh lên"
2. Điền thông tin:
   - URL ảnh
   - Tiêu đề
   - Mô tả
   - Thứ tự hiển thị
3. Nhấn "Lưu"

### Sửa ảnh
1. Nhấn nút "Sửa" trên card ảnh
2. Cập nhật thông tin
3. Nhấn "Lưu"

### Xóa ảnh
1. Nhấn nút "Xóa" trên card ảnh
2. Xác nhận xóa
3. Ảnh sẽ bị ẩn (soft delete)

## 3. Quản lý Đặt Lịch (/admin/bookings)

### Sửa lịch hẹn
1. Nhấn icon "Chỉnh sửa" (bút)
2. Cập nhật:
   - Ngày
   - Giờ
   - Ghi chú
3. Nhấn "Lưu"

### Xác nhận lịch hẹn
1. Nhấn icon "Xác nhận" (dấu tick)
2. Xác nhận thao tác
3. Trạng thái chuyển sang "Đã xác nhận"

### Hủy lịch hẹn
1. Nhấn icon "Hủy" (dấu X)
2. Xác nhận thao tác
3. Trạng thái chuyển sang "Đã hủy"

## API Endpoints

### Services
- `POST /admin/create-service` - Tạo dịch vụ mới
- `POST /admin/update-service` - Cập nhật dịch vụ
- `POST /admin/delete-service` - Xóa dịch vụ

### Gallery
- `POST /admin/create-gallery` - Thêm ảnh mới
- `POST /admin/update-gallery` - Cập nhật ảnh
- `POST /admin/delete-gallery` - Xóa ảnh

### Bookings
- `POST /admin/update-booking` - Cập nhật lịch hẹn
- `POST /admin/update-booking-status` - Cập nhật trạng thái
- `POST /admin/delete-booking` - Xóa lịch hẹn

## Các Model Methods đã thêm

### Service Model
```php
- create($data) // Tạo dịch vụ mới
- update($serviceId, $data) // Cập nhật dịch vụ
- delete($serviceId) // Xóa dịch vụ (soft delete)
```

### Gallery Model
```php
- getById($imageId) // Lấy ảnh theo ID
- create($data) // Thêm ảnh mới
- update($imageId, $data) // Cập nhật ảnh
- delete($imageId) // Xóa ảnh (soft delete)
```

### Booking Model
```php
- getById($bookingId) // Lấy lịch hẹn theo ID
- update($bookingId, $data) // Cập nhật lịch hẹn
- updateStatus($bookingId, $status) // Cập nhật trạng thái
- delete($bookingId) // Xóa lịch hẹn (hard delete)
```

## Lưu ý
- Tất cả thao tác đều có xác nhận trước khi thực hiện
- Dữ liệu được gửi qua AJAX, không reload trang khi thao tác
- Có thông báo kết quả sau mỗi thao tác
- Services và Gallery dùng soft delete (is_active = 0)
- Bookings dùng hard delete (xóa hẳn khỏi database)
