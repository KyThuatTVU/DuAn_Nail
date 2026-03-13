# Tài liệu Cơ sở Dữ liệu - Website Đặt Lịch Làm Nail

## Tổng quan
Database được thiết kế để quản lý website đặt lịch làm nail tại Úc, hỗ trợ cả phía khách hàng và quản trị viên.

---

## Các Bảng Dữ liệu

### 1. **stores** - Quản lý cửa hàng
| Trường | Kiểu | Mô tả |
|--------|------|-------|
| store_id | INT (PK) | ID cửa hàng |
| store_name | VARCHAR(255) | Tên cửa hàng |
| description | TEXT | Mô tả cửa hàng |
| phone | VARCHAR(20) | Số điện thoại |
| email | VARCHAR(100) | Email |
| address | VARCHAR(255) | Địa chỉ |
| facebook_url | VARCHAR(255) | Link Facebook |
| tiktok_url | VARCHAR(255) | Link TikTok |
| instagram_url | VARCHAR(255) | Link Instagram |
| opening_time | TIME | Giờ mở cửa |
| closing_time | TIME | Giờ đóng cửa |
| created_at | TIMESTAMP | Ngày tạo |
| updated_at | TIMESTAMP | Ngày cập nhật |

---

### 2. **admins** - Quản lý người dùng (Admin)
| Trường | Kiểu | Mô tả |
|--------|------|-------|
| admin_id | INT (PK) | ID admin |
| google_id | VARCHAR(255) | ID Google (đăng nhập Google) |
| email | VARCHAR(100) | Email |
| name | VARCHAR(100) | Tên admin |
| role | ENUM | Vai trò: 'admin' hoặc 'super_admin' |
| store_id | INT (FK) | ID cửa hàng quản lý |
| is_active | BOOLEAN | Trạng thái hoạt động |
| created_at | TIMESTAMP | Ngày tạo |
| updated_at | TIMESTAMP | Ngày cập nhật |

---

### 3. **services** - Dịch vụ/Sản phẩm
| Trường | Kiểu | Mô tả |
|--------|------|-------|
| service_id | INT (PK) | ID dịch vụ |
| store_id | INT (FK) | ID cửa hàng |
| service_name | VARCHAR(100) | Tên dịch vụ (VD: Nail gel, Nail acryl) |
| description | TEXT | Mô tả dịch vụ |
| price | DECIMAL(10,2) | Giá dịch vụ |
| duration_minutes | INT | Thời gian thực hiện (phút) |
| is_active | BOOLEAN | Trạng thái hoạt động |
| created_at | TIMESTAMP | Ngày tạo |
| updated_at | TIMESTAMP | Ngày cập nhật |

---

### 4. **customers** - Khách hàng
| Trường | Kiểu | Mô tả |
|--------|------|-------|
| customer_id | INT (PK) | ID khách hàng |
| phone | VARCHAR(20) | Số điện thoại (unique) |
| name | VARCHAR(100) | Tên khách hàng |
| email | VARCHAR(100) | Email |
| created_at | TIMESTAMP | Ngày tạo |
| updated_at | TIMESTAMP | Ngày cập nhật |

---

### 5. **bookings** - Đặt lịch
| Trường | Kiểu | Mô tả |
|--------|------|-------|
| booking_id | INT (PK) | ID đặt lịch |
| store_id | INT (FK) | ID cửa hàng |
| customer_id | INT (FK) | ID khách hàng |
| service_id | INT (FK) | ID dịch vụ |
| booking_date | DATE | Ngày đặt lịch |
| booking_time | TIME | Giờ đặt lịch |
| duration_minutes | INT | Thời gian thực hiện |
| status | ENUM | Trạng thái: 'pending', 'confirmed', 'completed', 'cancelled' |
| notes | TEXT | Ghi chú |
| created_at | TIMESTAMP | Ngày tạo |
| updated_at | TIMESTAMP | Ngày cập nhật |
| **UNIQUE** | | (store_id, booking_date, booking_time) - Không trùng lịch |

**Ràng buộc:**
- Không được phép đặt lịch trùng nhau (cùng cửa hàng, cùng ngày, cùng giờ)
- Không được chọn giờ hiện hành (kiểm tra ở application layer)

---

### 6. **gallery_images** - Album ảnh
| Trường | Kiểu | Mô tả |
|--------|------|-------|
| image_id | INT (PK) | ID ảnh |
| store_id | INT (FK) | ID cửa hàng |
| image_url | VARCHAR(500) | URL ảnh |
| image_title | VARCHAR(100) | Tiêu đề ảnh |
| description | TEXT | Mô tả ảnh |
| display_order | INT | Thứ tự hiển thị |
| is_active | BOOLEAN | Trạng thái hiển thị |
| created_at | TIMESTAMP | Ngày tạo |
| updated_at | TIMESTAMP | Ngày cập nhật |

---

### 7. **statistics** - Thống kê
| Trường | Kiểu | Mô tả |
|--------|------|-------|
| stat_id | INT (PK) | ID thống kê |
| store_id | INT (FK) | ID cửa hàng |
| stat_date | DATE | Ngày thống kê |
| total_bookings | INT | Tổng số đặt lịch |
| completed_bookings | INT | Số đặt lịch hoàn thành |
| cancelled_bookings | INT | Số đặt lịch bị hủy |
| total_revenue | DECIMAL(12,2) | Tổng doanh thu |
| stat_type | ENUM | Loại thống kê: 'daily', 'monthly', 'yearly' |
| created_at | TIMESTAMP | Ngày tạo |
| updated_at | TIMESTAMP | Ngày cập nhật |
| **UNIQUE** | | (store_id, stat_date, stat_type) |

---

### 8. **price_history** - Lịch sử thay đổi giá
| Trường | Kiểu | Mô tả |
|--------|------|-------|
| price_id | INT (PK) | ID lịch sử |
| service_id | INT (FK) | ID dịch vụ |
| old_price | DECIMAL(10,2) | Giá cũ |
| new_price | DECIMAL(10,2) | Giá mới |
| changed_by | INT (FK) | Admin thay đổi |
| changed_at | TIMESTAMP | Thời gian thay đổi |

---

### 9. **contacts** - Liên hệ
| Trường | Kiểu | Mô tả |
|--------|------|-------|
| contact_id | INT (PK) | ID liên hệ |
| store_id | INT (FK) | ID cửa hàng |
| name | VARCHAR(100) | Tên người liên hệ |
| email | VARCHAR(100) | Email |
| phone | VARCHAR(20) | Số điện thoại |
| message | TEXT | Nội dung tin nhắn |
| status | ENUM | Trạng thái: 'new', 'read', 'replied' |
| created_at | TIMESTAMP | Ngày tạo |
| updated_at | TIMESTAMP | Ngày cập nhật |

---

## Các Tính Năng Chính

### Phía Khách Hàng
✅ Xem thông tin cửa hàng (stores)
✅ Xem dịch vụ và giá (services)
✅ Xem album ảnh (gallery_images)
✅ Đặt lịch (bookings) - không trùng nhau
✅ Liên hệ cửa hàng (contacts)
✅ Xem thông tin liên lạc (Facebook, TikTok, số điện thoại)

### Phía Quản Trị Viên
✅ Đăng nhập bằng Google
✅ Xem và duyệt đơn đặt lịch (bookings)
✅ Sửa/Xóa đơn đặt lịch
✅ Quản lý hình ảnh (gallery_images)
✅ Chỉnh sửa giá dịch vụ (services, price_history)
✅ Xem thống kê theo ngày/tháng/năm (statistics)
✅ Quản lý liên hệ từ khách hàng (contacts)

---

## Các Trang Website
1. **Trang chủ** - Hiển thị thông tin cửa hàng, dịch vụ nổi bật
2. **Giới thiệu** - Mô tả chi tiết về cửa hàng
3. **Đặt lịch** - Form đặt lịch (bookings)
4. **Album ảnh** - Hiển thị gallery_images
5. **Liên hệ** - Form liên hệ (contacts) + thông tin liên lạc

---

## Hỗ Trợ Thiết Bị
✅ Responsive trên thiết bị di động
✅ Responsive trên laptop

---

## Các Index Tối Ưu Hiệu Suất
- `idx_bookings_store_date` - Tìm kiếm đặt lịch theo cửa hàng và ngày
- `idx_bookings_customer` - Tìm kiếm đặt lịch của khách hàng
- `idx_bookings_status` - Lọc theo trạng thái
- `idx_services_store` - Tìm dịch vụ của cửa hàng
- `idx_gallery_store` - Tìm ảnh của cửa hàng
- `idx_statistics_store_date` - Tìm thống kê
- `idx_contacts_store` - Tìm liên hệ của cửa hàng
