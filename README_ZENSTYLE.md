# 💇 ZENSTYLE SALON - Hệ thống Quản lý Salon Tóc

![Laravel](https://img.shields.io/badge/Laravel-11.x-red?logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0-orange?logo=mysql)
![Status](https://img.shields.io/badge/Status-Production%20Ready-green)

## 📋 Giới thiệu

**ZenStyle Salon** là hệ thống quản lý salon tóc toàn diện với RESTful API, hỗ trợ:
- ✅ Đặt lịch hẹn dịch vụ
- ✅ Mua sắm sản phẩm làm đẹp
- ✅ Quản lý đơn hàng
- ✅ Đánh giá feedback
- ✅ Phân quyền Admin/Staff/Client

---

## 🎯 Tính năng chính

### 👑 **Admin** (Quản trị viên)
- ✅ CRUD đầy đủ: Dịch vụ, Sản phẩm, Blogs, Đơn hàng
- ✅ Quản lý người dùng: Tạo/Sửa/Xóa/Khóa/Mở khóa tài khoản
- ✅ Quản lý nhân viên và phân quyền
- ✅ Truy cập dashboard và cài đặt hệ thống

### 💼 **Staff/Stylist** (Nhân viên)
- ✅ Xem, Thêm, Cập nhật dữ liệu
- ✅ Quản lý lịch hẹn và đơn hàng
- ✅ Đăng tin tức và khuyến mãi
- ❌ KHÔNG được xóa dữ liệu
- ❌ KHÔNG quản lý users khác

### 🧑 **Client** (Khách hàng)
- ✅ Xem catalog (Dịch vụ, Sản phẩm, Tin tức)
- ✅ Đặt lịch hẹn & mua sản phẩm
- ✅ Quản lý lịch hẹn/đơn hàng của mình
- ✅ Gửi feedback sau khi sử dụng dịch vụ
- ✅ Cập nhật thông tin cá nhân

---

## 🛠️ Công nghệ sử dụng

- **Backend:** Laravel 11.x
- **Authentication:** Laravel Sanctum (Token-based API)
- **Database:** MySQL 8.0
- **Server:** PHP 8.2+
- **API Standard:** RESTful

---

## 📦 Cài đặt

### **Yêu cầu hệ thống:**
- PHP >= 8.2
- MySQL >= 8.0
- Composer
- XAMPP/WAMP hoặc tương đương

### **Các bước cài đặt:**

```bash
# 1. Clone repository
cd D:\XAMPP\htdocs
git clone <repository-url> ZenStyleSalon

# 2. Cài đặt dependencies
cd ZenStyleSalon
composer install

# 3. Cấu hình .env
cp .env.example .env
php artisan key:generate

# 4. Cấu hình database trong .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zenstyle_db
DB_USERNAME=root
DB_PASSWORD=

# 5. Tạo database
mysql -u root -e "CREATE DATABASE zenstyle_db"

# 6. Chạy migrations
php artisan migrate

# 7. Seed dữ liệu mẫu (nếu có)
php artisan db:seed

# 8. Chạy server
php artisan serve
```

Server sẽ chạy tại: **http://localhost:8000**

---

## 🧪 Testing với Postman

### **Import Collection:**
```
File: ZenStyle_Salon_RolesBased.postman_collection.json
```

1. Mở Postman
2. **Import** → Upload File
3. Chọn `ZenStyle_Salon_RolesBased.postman_collection.json`
4. Collection có **9 folders** với tất cả endpoints

### **Quick Test:**

**1. Login Admin:**
```http
POST http://localhost:8000/api/login
Content-Type: application/json

{
    "email": "admin@zenstyle.com",
    "password": "password123"
}
```

**2. Đăng ký Client:**
```http
POST http://localhost:8000/api/register

{
    "username": "client1",
    "email": "client1@gmail.com",
    "password": "password123"
}
```

**3. Xem dịch vụ (Public):**
```http
GET http://localhost:8000/api/services
```

---

## 📚 API Documentation

Xem tài liệu chi tiết tại:
- **[PHAN_QUYEN_HE_THONG.md](./PHAN_QUYEN_HE_THONG.md)** - Hướng dẫn phân quyền đầy đủ
- **[ROLE_BASED_SYSTEM_SUMMARY.md](./ROLE_BASED_SYSTEM_SUMMARY.md)** - Tổng kết hệ thống

### **Danh sách Endpoints chính:**

#### 🔓 **Public (Không cần đăng nhập):**
```
POST   /api/register              # Đăng ký
POST   /api/login                 # Đăng nhập
GET    /api/services              # Xem dịch vụ
GET    /api/products              # Xem sản phẩm
GET    /api/blogs                 # Xem tin tức
GET    /api/feedbacks             # Xem đánh giá
```

#### 🔒 **Client:**
```
POST   /api/booking               # Đặt lịch hẹn
GET    /api/my-appointments       # Xem lịch của mình
POST   /api/appointments/{id}/cancel  # Hủy lịch
POST   /api/orders                # Mua sản phẩm
POST   /api/feedbacks             # Gửi feedback
```

#### 💼 **Staff/Admin:**
```
GET    /api/appointments          # Xem tất cả lịch hẹn
PUT    /api/appointments/{id}/status  # Cập nhật trạng thái
POST   /api/products              # Thêm sản phẩm
PUT    /api/products/{id}         # Sửa sản phẩm
GET    /api/orders/all            # Xem tất cả đơn hàng
```

#### 👑 **Admin Only:**
```
GET    /api/users                 # Danh sách users
POST   /api/users                 # Tạo tài khoản
POST   /api/users/{id}/lock       # Khóa tài khoản
POST   /api/users/{id}/unlock     # Mở khóa
DELETE /api/products/{id}         # Xóa sản phẩm
DELETE /api/services/{id}         # Xóa dịch vụ
```

---

## 🔐 Authentication

Hệ thống sử dụng **Laravel Sanctum** (Token-based authentication).

### **Cách sử dụng:**

1. **Login để nhận token:**
```http
POST /api/login
Response: {
    "access_token": "1|abc123...",
    "token_type": "Bearer"
}
```

2. **Sử dụng token trong headers:**
```http
Authorization: Bearer 1|abc123...
Accept: application/json
Content-Type: application/json
```

3. **Logout (Thu hồi token):**
```http
POST /api/logout
Authorization: Bearer {token}
```

---

## 📊 Database Schema

### **Các bảng chính:**

- **users** - Người dùng (Admin/Staff/Client)
- **services** - Dịch vụ salon
- **products** - Sản phẩm bán
- **appointments** - Lịch hẹn
- **appointment_details** - Chi tiết lịch hẹn
- **orders** - Đơn hàng
- **order_details** - Chi tiết đơn hàng
- **blogs** - Tin tức/Blog
- **feedbacks** - Đánh giá từ khách hàng

---

## 🎓 Workflow ví dụ

### **Khách hàng đặt lịch và feedback:**

```
1. CLIENT Register/Login
   → Nhận token

2. CLIENT xem dịch vụ
   GET /api/services

3. CLIENT đặt lịch
   POST /api/booking
   → appointment_id = 1, status = "Pending"

4. STAFF xác nhận
   PUT /api/appointments/1/status
   Body: {"status": "Confirmed"}

5. STAFF hoàn thành dịch vụ
   PUT /api/appointments/1/status
   Body: {"status": "Completed"}

6. CLIENT gửi feedback
   POST /api/feedbacks
   Body: {
       "appointment_id": 1,
       "rating": 5,
       "comments": "Dịch vụ tuyệt vời!"
   }
```

---

## ⚡ Scripts hữu ích

### **Clear cache:**
```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

### **Test nhanh:**
```bash
# Windows
test_roles.bat

# Manual
curl -X GET http://localhost:8000/api/services
```

### **Xem routes:**
```bash
php artisan route:list --path=api
```

---

## 🐛 Troubleshooting

### ❌ **Lỗi 403 Unauthorized**
- **Nguyên nhân:** User không có quyền truy cập endpoint
- **Giải pháp:** Kiểm tra role và endpoint yêu cầu

### ❌ **Lỗi "Tài khoản đã bị khóa"**
- **Nguyên nhân:** Admin đã khóa tài khoản
- **Giải pháp:** Liên hệ Admin mở khóa

### ❌ **Lỗi 422 Validation**
- **Nguyên nhân:** Thiếu field bắt buộc hoặc sai format
- **Giải pháp:** Xem message lỗi, kiểm tra request body

### ❌ **Lỗi 500 Internal Server Error**
- **Nguyên nhân:** Lỗi code hoặc database
- **Giải pháp:** Xem logs tại `storage/logs/laravel.log`

---

## 📖 Tài liệu bổ sung

- [PHAN_QUYEN_HE_THONG.md](./PHAN_QUYEN_HE_THONG.md) - Chi tiết phân quyền
- [ROLE_BASED_SYSTEM_SUMMARY.md](./ROLE_BASED_SYSTEM_SUMMARY.md) - Tổng kết hệ thống
- [POSTMAN_TEST_GUIDE.md](./POSTMAN_TEST_GUIDE.md) - Hướng dẫn test API
- [FIX_500_ERROR.md](./FIX_500_ERROR.md) - Xử lý lỗi 500

---

## 🤝 Contributing

Nếu muốn đóng góp:
1. Fork repository
2. Tạo branch mới: `git checkout -b feature/AmazingFeature`
3. Commit changes: `git commit -m 'Add some AmazingFeature'`
4. Push to branch: `git push origin feature/AmazingFeature`
5. Mở Pull Request

---

## 📝 License

Dự án này được phát hành dưới [MIT License](https://opensource.org/licenses/MIT).

---

## 👥 Team

- **Project Manager:** [Tên PM]
- **Lead Developer:** [Tên Dev]
- **Backend Developer:** [Tên]
- **Database Designer:** [Tên]

---

## 📞 Liên hệ

- **Email:** support@zenstylesalon.com
- **Website:** https://zenstylesalon.com
- **GitHub:** [Repository URL]

---

**⭐ Nếu thấy hữu ích, hãy cho dự án một Star!**

---

**📅 Cập nhật lần cuối:** 15/01/2026  
**🏷️ Version:** 1.0.0  
**✅ Trạng thái:** Production Ready
