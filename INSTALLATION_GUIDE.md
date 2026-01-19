# 🚀 HƯỚNG DẪN CÀI ĐẶT DỰ ÁN ZENSTYLE SALON

## 📋 Yêu cầu hệ thống

Trước khi bắt đầu, đảm bảo máy tính đã cài đặt:

### Windows
- **XAMPP** (hoặc tương tự):
  - PHP >= 8.2
  - MySQL >= 5.7
  - Apache Server
- **Composer** (PHP Dependency Manager)
- **Git** (optional - để clone dự án)
- **Postman** (optional - để test API)

### macOS / Linux
- **PHP** >= 8.2
- **MySQL** >= 5.7 hoặc **MariaDB**
- **Composer**
- **Web Server** (Apache/Nginx)

---

## 📥 BƯỚC 1: Sao chép dự án

### Cách 1: Clone từ Git (nếu có repository)
```bash
cd D:\XAMPP\htdocs
git clone https://github.com/your-username/ZenStyleSalon.git
cd ZenStyleSalon
```

### Cách 2: Copy thủ công
1. Copy toàn bộ folder **ZenStyleSalon**
2. Paste vào thư mục `D:\XAMPP\htdocs\` (Windows) hoặc `/Applications/XAMPP/htdocs/` (Mac)

---

## 📦 BƯỚC 2: Cài đặt Dependencies

Mở **Command Prompt** hoặc **PowerShell** và chạy:

```bash
cd D:\XAMPP\htdocs\ZenStyleSalon
composer install
```

**Lưu ý:** 
- Nếu chưa có Composer, tải tại: https://getcomposer.org/download/
- Quá trình cài đặt có thể mất 2-5 phút

---

## ⚙️ BƯỚC 3: Cấu hình file môi trường (.env)

### 3.1. Copy file .env.example
```bash
copy .env.example .env
```

Hoặc trên Mac/Linux:
```bash
cp .env.example .env
```

### 3.2. Chỉnh sửa file `.env`

Mở file `.env` bằng **Notepad++** hoặc **VS Code** và cấu hình:

```env
APP_NAME="ZenStyle Salon"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=Asia/Ho_Chi_Minh
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zenstyle_db
DB_USERNAME=root
DB_PASSWORD=

# Session & Cache
SESSION_DRIVER=database
CACHE_STORE=database

# Sanctum (API Authentication)
SANCTUM_STATEFUL_DOMAINS=localhost:8000,127.0.0.1:8000
```

**Quan trọng:**
- `DB_DATABASE`: Tên database (tạo ở bước 4)
- `DB_USERNAME`: Thường là `root` (XAMPP mặc định)
- `DB_PASSWORD`: Để trống nếu dùng XAMPP (hoặc nhập password nếu có)

---

## 🗄️ BƯỚC 4: Tạo Database

### 4.1. Khởi động XAMPP
1. Mở **XAMPP Control Panel**
2. Start **Apache**
3. Start **MySQL**

### 4.2. Tạo Database
**Cách 1: Qua phpMyAdmin**
1. Truy cập: http://localhost/phpmyadmin
2. Click tab **"New"** (Tạo mới)
3. Nhập tên database: `zenstyle_db`
4. Collation: `utf8mb4_unicode_ci`
5. Click **"Create"**

**Cách 2: Qua Command Line**
```bash
mysql -u root -p
CREATE DATABASE zenstyle_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

---

## 🔑 BƯỚC 5: Generate Application Key

```bash
php artisan key:generate
```

Output:
```
Application key set successfully.
```

---

## 🏗️ BƯỚC 6: Chạy Migrations (Tạo bảng)

```bash
php artisan migrate
```

**Migrations sẽ tạo các bảng:**
- ✅ `users` (Người dùng: Admin, Stylist, Client)
- ✅ `services` (Dịch vụ)
- ✅ `products` (Sản phẩm)
- ✅ `appointments` (Lịch hẹn)
- ✅ `orders` (Đơn hàng)
- ✅ `order_details` (Chi tiết đơn hàng)
- ✅ `blogs` (Tin tức)
- ✅ `feedbacks` (Đánh giá)
- ✅ `sessions` (Phiên làm việc)
- ✅ `personal_access_tokens` (API Tokens)

**Nếu gặp lỗi:**
```bash
# Reset lại database (XÓA toàn bộ dữ liệu cũ)
php artisan migrate:fresh
```

---

## 🌱 BƯỚC 7: Seed dữ liệu mẫu (Optional)

### 7.1. Tạo tài khoản Admin
Chạy PHP code để tạo admin:

```bash
php artisan tinker
```

Sau đó paste đoạn code này:

```php
\App\Models\User::create([
    'name' => 'Admin ZenStyle',
    'username' => 'admin',
    'email' => 'admin@zenstyle.com',
    'password' => bcrypt('admin123'),
    'role' => 'Admin',
    'phone_number' => '0901234567',
    'is_active' => true
]);

\App\Models\User::create([
    'name' => 'Stylist Minh',
    'username' => 'stylist_minh',
    'email' => 'minh@zenstyle.com',
    'password' => bcrypt('123456'),
    'role' => 'Stylist',
    'phone_number' => '0912345678',
    'is_active' => true
]);

\App\Models\User::create([
    'name' => 'Nguyễn Văn A',
    'username' => 'nguyenvana',
    'email' => 'client@example.com',
    'password' => bcrypt('123456'),
    'role' => 'Client',
    'phone_number' => '0923456789',
    'is_active' => true
]);
```

Nhấn **Ctrl + D** để thoát tinker.

### 7.2. Tạo dữ liệu mẫu Services

```bash
php artisan tinker
```

```php
\App\Models\Service::insert([
    ['service_name' => 'Cắt tóc Nam', 'price' => 150000, 'duration_minutes' => 30, 'category' => 'Haircut', 'image' => null],
    ['service_name' => 'Cắt + Gội + Sấy', 'price' => 200000, 'duration_minutes' => 45, 'category' => 'Combo', 'image' => null],
    ['service_name' => 'Nhuộm tóc', 'price' => 500000, 'duration_minutes' => 120, 'category' => 'Coloring', 'image' => null],
    ['service_name' => 'Uốn tóc', 'price' => 600000, 'duration_minutes' => 150, 'category' => 'Styling', 'image' => null],
    ['service_name' => 'Duỗi thẳng', 'price' => 700000, 'duration_minutes' => 180, 'category' => 'Styling', 'image' => null],
]);
```

### 7.3. Tạo dữ liệu mẫu Products

```php
\App\Models\Product::insert([
    ['product_name' => 'Dầu gội Tresemme', 'category' => 'Shampoo', 'stock_quantity' => 50, 'unit_price' => 150000, 'image' => null],
    ['product_name' => 'Dầu xả Dove', 'category' => 'Conditioner', 'stock_quantity' => 40, 'unit_price' => 120000, 'image' => null],
    ['product_name' => 'Sáp vuốt tóc Gatsby', 'category' => 'Styling', 'stock_quantity' => 30, 'unit_price' => 80000, 'image' => null],
    ['product_name' => 'Gel vuốt tóc', 'category' => 'Styling', 'stock_quantity' => 25, 'unit_price' => 60000, 'image' => null],
]);
```

Nhấn **Ctrl + D** để thoát.

---

## 🚀 BƯỚC 8: Khởi chạy Server

### Windows (PowerShell hoặc CMD)
```bash
php artisan serve
```

Hoặc chỉ định host và port:
```bash
php artisan serve --host=127.0.0.1 --port=8000
```

### Kết quả:
```
INFO  Server running on [http://127.0.0.1:8000].

Press Ctrl+C to stop the server
```

---

## 🧪 BƯỚC 9: Kiểm tra hoạt động

### 9.1. Test API Public
Mở trình duyệt hoặc Postman:

```http
GET http://localhost:8000/api/services
```

**Response mẫu:**
```json
{
    "message": "Services retrieved successfully",
    "data": [
        {
            "id": 1,
            "service_name": "Cắt tóc Nam",
            "price": "150000.00",
            "duration_minutes": 30,
            "category": "Haircut"
        }
    ]
}
```

### 9.2. Test Login API
```http
POST http://localhost:8000/api/login
Content-Type: application/json

{
    "email": "admin@zenstyle.com",
    "password": "admin123"
}
```

**Response mẫu:**
```json
{
    "message": "Login successful",
    "token": "1|abc123xyz...",
    "user": {
        "id": 1,
        "name": "Admin ZenStyle",
        "email": "admin@zenstyle.com",
        "role": "Admin"
    }
}
```

### 9.3. Test với Postman Collection
1. Import file: **`ZenStyle_Salon_RolesBased.postman_collection.json`**
2. Trong folder **"1. Auth"**, chạy request **"Login - Admin"**
3. Copy **token** từ response
4. Test các endpoints khác (đã tự động set Bearer Token)

---

## 📂 Cấu trúc thư mục quan trọng

```
ZenStyleSalon/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php           # Đăng ký, đăng nhập
│   │   │   ├── UserController.php           # Quản lý user (Admin)
│   │   │   ├── StaffController.php          # Quản lý nhân viên
│   │   │   ├── CustomerController.php       # Quản lý khách hàng
│   │   │   ├── AppointmentController.php    # Quản lý lịch hẹn
│   │   │   ├── ProductController.php        # Quản lý sản phẩm
│   │   │   ├── ServiceController.php        # Quản lý dịch vụ
│   │   │   ├── OrderController.php          # Quản lý đơn hàng
│   │   │   ├── BlogController.php           # Quản lý tin tức
│   │   │   └── FeedbackController.php       # Quản lý đánh giá
│   │   └── Middleware/
│   │       └── CheckRole.php                # Phân quyền theo role
│   └── Models/
│       ├── User.php
│       ├── Service.php
│       ├── Product.php
│       ├── Appointment.php
│       ├── Order.php
│       ├── OrderDetail.php
│       ├── Blog.php
│       └── Feedback.php
├── database/
│   └── migrations/                          # File migrations
├── routes/
│   └── api.php                              # Định nghĩa API routes
├── .env                                     # Cấu hình môi trường
├── composer.json                            # PHP dependencies
├── README_ZENSTYLE.md                       # Tài liệu dự án
├── PHAN_QUYEN_HE_THONG.md                  # Hướng dẫn phân quyền
├── STAFF_MANAGEMENT_GUIDE.md               # Hướng dẫn quản lý nhân viên
├── CUSTOMER_MANAGEMENT_GUIDE.md            # Hướng dẫn quản lý khách hàng
└── ZenStyle_Salon_RolesBased.postman_collection.json
```

---

## 🔧 Các lệnh hữu ích

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Reset Database (XÓA toàn bộ dữ liệu)
```bash
php artisan migrate:fresh
```

### Xem danh sách Routes
```bash
php artisan route:list
```

### Tạo Controller mới
```bash
php artisan make:controller ExampleController
```

### Tạo Model mới
```bash
php artisan make:model Example -m
```

### Tạo Migration mới
```bash
php artisan make:migration create_examples_table
```

---

## ❓ Xử lý lỗi thường gặp

### Lỗi 1: "No application encryption key has been specified"
**Nguyên nhân:** Chưa generate app key

**Giải pháp:**
```bash
php artisan key:generate
```

---

### Lỗi 2: "SQLSTATE[HY000] [1049] Unknown database 'zenstyle_db'"
**Nguyên nhân:** Database chưa được tạo

**Giải pháp:**
1. Vào phpMyAdmin
2. Tạo database `zenstyle_db`
3. Chạy lại `php artisan migrate`

---

### Lỗi 3: "Class 'Composer\...' not found"
**Nguyên nhân:** Chưa cài đặt dependencies

**Giải pháp:**
```bash
composer install
```

---

### Lỗi 4: "Access denied for user 'root'@'localhost'"
**Nguyên nhân:** Sai username/password MySQL

**Giải pháp:**
1. Mở file `.env`
2. Kiểm tra `DB_USERNAME` và `DB_PASSWORD`
3. Với XAMPP mặc định:
   - `DB_USERNAME=root`
   - `DB_PASSWORD=` (để trống)

---

### Lỗi 5: "The stream or file ... could not be opened"
**Nguyên nhân:** Không có quyền ghi vào folder `storage`

**Giải pháp Windows:**
```bash
# Chạy CMD/PowerShell với quyền Administrator
cd D:\XAMPP\htdocs\ZenStyleSalon
icacls storage /grant Everyone:F /t
icacls bootstrap\cache /grant Everyone:F /t
```

**Giải pháp Mac/Linux:**
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

### Lỗi 6: "Route [login] not defined"
**Nguyên nhân:** Cache routes bị lỗi

**Giải pháp:**
```bash
php artisan route:clear
php artisan config:clear
```

---

### Lỗi 7: Port 8000 đã được sử dụng
**Nguyên nhân:** Có process PHP khác đang chạy

**Giải pháp Windows:**
```bash
# Tìm và kill process
netstat -ano | findstr :8000
taskkill /PID [PID_NUMBER] /F

# Hoặc dùng port khác
php artisan serve --port=8001
```

**Giải pháp Mac/Linux:**
```bash
lsof -ti:8000 | xargs kill -9
```

---

## 📱 Test với Postman

### Import Collection
1. Mở **Postman**
2. Click **Import**
3. Chọn file `ZenStyle_Salon_RolesBased.postman_collection.json`
4. Click **Import**

### Cấu trúc Collection
```
📁 ZenStyle Salon - Role Based System
  📁 1. Auth
    - Register (Client)
    - Login - Admin
    - Login - Stylist
    - Login - Client
    - Logout
  📁 2. Admin - User Management
    - Get All Users
    - Create User (Staff)
    - Update User
    - Lock Account
    - Unlock Account
  📁 3. Admin - Staff Management
    - Staff Statistics
    - Staff Performance
    - Top Performers
  📁 4. Admin - Customer Management
    - Customer Statistics
    - Top Spenders
    - Loyalty Analysis
  📁 5. Services & Products
    - Get Services
    - Create Service (Admin)
    - Update Service
  📁 6. Appointments
    - Book Appointment
    - My Appointments
    - View All (Staff)
  📁 7. Orders
    - Create Order
    - My Orders
    - View All Orders (Admin)
```

### Workflow Testing
1. **Login Admin** → Lưu token
2. Test các endpoint Admin only
3. **Login Client** → Lưu token
4. Test book appointment, create order
5. **Login Stylist** → Test update appointment status

---

## 🔐 Thông tin đăng nhập mặc định

| Role | Email | Password | Quyền |
|------|-------|----------|-------|
| **Admin** | admin@zenstyle.com | admin123 | Toàn quyền CRUD |
| **Stylist** | minh@zenstyle.com | 123456 | View, Create, Update (không Delete) |
| **Client** | client@example.com | 123456 | Quản lý dữ liệu cá nhân |

---

## 📖 Tài liệu tham khảo

- **Tổng quan dự án:** [README_ZENSTYLE.md](README_ZENSTYLE.md)
- **Phân quyền hệ thống:** [PHAN_QUYEN_HE_THONG.md](PHAN_QUYEN_HE_THONG.md)
- **Quản lý nhân viên:** [STAFF_MANAGEMENT_GUIDE.md](STAFF_MANAGEMENT_GUIDE.md)
- **Quản lý khách hàng:** [CUSTOMER_MANAGEMENT_GUIDE.md](CUSTOMER_MANAGEMENT_GUIDE.md)
- **Laravel Documentation:** https://laravel.com/docs/11.x
- **Laravel Sanctum:** https://laravel.com/docs/11.x/sanctum

---

## 🎯 Checklist hoàn thành

Sau khi hoàn thành tất cả bước, kiểm tra:

- [ ] XAMPP đã start Apache + MySQL
- [ ] Database `zenstyle_db` đã được tạo
- [ ] File `.env` đã cấu hình đúng
- [ ] `composer install` chạy thành công
- [ ] `php artisan key:generate` đã chạy
- [ ] `php artisan migrate` tạo bảng thành công
- [ ] Đã tạo tài khoản Admin
- [ ] Đã có dữ liệu mẫu Services/Products
- [ ] Server chạy được tại http://localhost:8000
- [ ] Test API `/api/services` trả về dữ liệu
- [ ] Login API hoạt động và trả về token
- [ ] Postman collection import thành công

---

## 🆘 Hỗ trợ

Nếu gặp vấn đề:
1. Kiểm tra lại từng bước trong hướng dẫn
2. Đọc phần **"Xử lý lỗi thường gặp"**
3. Kiểm tra log tại `storage/logs/laravel.log`
4. Google với keyword: "Laravel [error message]"

---

## 📅 Cập nhật

**Ngày tạo:** 2026-01-15  
**Phiên bản:** 1.0  
**Laravel Version:** 11.x  
**PHP Version:** 8.2+

---

## ✅ Kết luận

Sau khi hoàn thành hướng dẫn này, bạn đã có một bản sao ZenStyle Salon hoàn chỉnh trên máy mới với:

✅ Database đầy đủ các bảng  
✅ API hoạt động tốt  
✅ Hệ thống phân quyền 3 role (Admin/Stylist/Client)  
✅ Tài khoản test sẵn sàng  
✅ Dữ liệu mẫu để demo  

**Chúc bạn phát triển dự án thành công! 🎉**
