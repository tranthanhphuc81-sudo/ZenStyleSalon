# 🔥 ZenStyle Salon - HƯỚNG DẪN KHẮC PHỤC LỖI POSTMAN

## ✅ TÓM TẮT CÁC LỖI ĐÃ SỬA

### 1. ❌ Lỗi 500: "Route [login] not defined" → ✅ ĐÃ FIX
**Nguyên nhân:** Laravel middleware cố redirect về route 'login' không tồn tại  
**Đã sửa:** Thêm exception handler trong `bootstrap/app.php` để trả về JSON thay vì redirect

**File đã sửa:** `d:\XAMPP\htdocs\ZenStyleSalon\bootstrap\app.php`

### 2. ❌ Lỗi 500: Thiếu cột `staff_id` trong database → ✅ ĐÃ FIX
**Nguyên nhân:** Migration không đầy đủ  
**Đã sửa:** Cập nhật migration `create_appointments_table.php` với đầy đủ columns

**File đã sửa:** `d:\XAMPP\htdocs\ZenStyleSalon\database\migrations\2026_01_13_183924_create_appointments_table.php`

### 3. ❌ Lỗi 422: Validation failed → ✅ ĐÃ FIX
**Nguyên nhân:** Dữ liệu gửi lên sai format hoặc thiếu field  
**Giải pháp:** API giờ trả về chi tiết field nào bị lỗi

---

## 🚀 CÁCH KIỂM TRA HỆ THỐNG

### Bước 1: Verify Database & System
```bash
cd d:\XAMPP\htdocs\ZenStyleSalon
php verify_system.php
```

**Kết quả mong đợi:**
```
✅ Connected to database: zenstyle_db
✅ users
✅ services
✅ products
✅ appointments
✅ appointment_details
✅ blogs
✅ feedbacks
✅ Admin User: admin@zenstyle.com
✅ System is ready!
```

### Bước 2: Khởi động Server
```bash
php artisan serve
```

**Chờ xuất hiện:**
```
INFO  Server running on [http://127.0.0.1:8000]
```

### Bước 3: Test API (Optional - Automated)
**Mở terminal MỚI** (server phải đang chạy):
```bash
cd d:\XAMPP\htdocs\ZenStyleSalon
php test_api.php
```

---

## 📋 POSTMAN - HƯỚNG DẪN CHI TIẾT

### ⚙️ CẤU HÌNH POSTMAN

#### 1. Tạo Collection mới
- Name: `ZenStyle Salon API`
- Base URL Variable: `{{base_url}}` = `http://localhost:8000/api`

#### 2. Set Default Headers (cho tất cả requests)
Vào **Collection Settings** → **Headers**:
```
Accept: application/json
Content-Type: application/json
```

#### 3. Tạo Environment Variables
- `base_url`: `http://localhost:8000/api`
- `admin_token`: (sẽ lấy sau khi login)
- `client_token`: (sẽ lấy sau khi login)
- `stylist_token`: (sẽ lấy sau khi login)

---

## 🧪 TEST CASES CHO POSTMAN

### ✅ TEST 1: Login Admin (BẮT BUỘC LÀM TRƯỚC)

**Request:**
```
POST {{base_url}}/login
```

**Headers:**
```
Accept: application/json
Content-Type: application/json
```

**Body (raw JSON):**
```json
{
    "email": "admin@zenstyle.com",
    "password": "password123"
}
```

**Expected Response (200 OK):**
```json
{
    "message": "Đăng nhập thành công admin",
    "access_token": "3|xxxxxxxxxxxxxxxxx",
    "token_type": "Bearer",
    "role": "Admin"
}
```

**❗ SAU KHI THÀNH CÔNG:**
1. Copy giá trị `access_token` 
2. Lưu vào Environment variable: `admin_token`
3. Hoặc set trong **Collection** → **Authorization** → **Type: Bearer Token** → **Token: {{admin_token}}**

---

### ✅ TEST 2: Get Services (Public - không cần token)

**Request:**
```
GET {{base_url}}/services
```

**Headers:**
```
Accept: application/json
```

**Expected Response (200 OK):**
```json
[
    {
        "id": 1,
        "service_name": "Cắt tóc nam ZenStyle",
        "price": "150000.00",
        "duration_minutes": 30,
        "category": "Hair Cut"
    }
]
```

---

### ✅ TEST 3: Register New Client

**Request:**
```
POST {{base_url}}/register
```

**Body (raw JSON):**
```json
{
    "username": "testclient",
    "email": "testclient@example.com",
    "password": "password123",
    "phone_number": "0901234567"
}
```

**Expected Response (201 Created):**
```json
{
    "message": "Đăng ký thành công!",
    "access_token": "4|xxxxxxxxxxxxxxxxx",
    "token_type": "Bearer",
    "user": {...}
}
```

**❗ LƯU:** Copy `access_token` → Save vào `client_token`

---

### ✅ TEST 4: Book Appointment (Cần Client Token)

**Request:**
```
POST {{base_url}}/booking
```

**Headers:**
```
Accept: application/json
Content-Type: application/json
Authorization: Bearer {{client_token}}
```

**Body (raw JSON):**
```json
{
    "staff_id": 2,
    "appointment_date": "2026-01-20 14:00:00",
    "service_ids": [1, 2]
}
```

**⚠️ LƯU Ý:**
- `appointment_date` phải là ngày TƯƠNG LAI
- Format: `YYYY-MM-DD HH:MM:SS`
- `staff_id: 2` là Stylist (id=2 trong database)
- `service_ids` là mảng các ID dịch vụ (có thể check bằng GET /services)

**Expected Response (201 Created):**
```json
{
    "message": "Booking successful! Confirmation email sent.",
    "appointment": {
        "appointment_id": 1,
        "client_id": 3,
        "staff_id": 2,
        "appointment_date": "2026-01-20 14:00:00",
        "status": "Pending",
        "total_amount": "650000.00"
    }
}
```

---

### ✅ TEST 5: Create Service (Admin only)

**Request:**
```
POST {{base_url}}/services
```

**Headers:**
```
Accept: application/json
Content-Type: application/json
Authorization: Bearer {{admin_token}}
```

**Body (raw JSON):**
```json
{
    "service_name": "Uốn tóc Hàn Quốc",
    "price": 800000,
    "duration_minutes": 120,
    "category": "Hair Styling"
}
```

**Expected Response (201 Created):**
```json
{
    "message": "Service created successfully",
    "data": {
        "id": 3,
        "service_name": "Uốn tóc Hàn Quốc",
        "price": "800000.00",
        ...
    }
}
```

---

### ✅ TEST 6: Create Blog Post (Staff/Admin only)

**Request:**
```
POST {{base_url}}/blogs
```

**Headers:**
```
Authorization: Bearer {{admin_token}}
```

**Body (raw JSON):**
```json
{
    "title": "Xu hướng tóc nam 2026",
    "content": "Năm 2026, các xu hướng tóc nam sẽ..."
}
```

---

## ❌ CÁC LỖI THƯỜNG GẶP VÀ CÁCH FIX

### Lỗi 422: Unprocessable Content

**Nguyên nhân:** Validation failed

**Response mẫu:**
```json
{
    "message": "The email field is required.",
    "errors": {
        "email": ["The email field is required."]
    }
}
```

**Cách fix:**
- Kiểm tra Body có đúng format JSON không
- Kiểm tra tất cả field bắt buộc đã điền chưa
- Đọc message trong response để biết field nào bị lỗi

---

### Lỗi 401: Unauthenticated

**Response mẫu:**
```json
{
    "message": "Unauthenticated. Please login first."
}
```

**Cách fix:**
1. Login lại để lấy token mới
2. Copy token đúng cách
3. Kiểm tra Header `Authorization: Bearer <token>`
4. Chú ý: `Bearer` có khoảng trắng phía sau

---

### Lỗi 403: Unauthorized

**Response mẫu:**
```json
{
    "message": "Unauthorized: You do not have permission to access this resource.",
    "your_role": "Client",
    "required_roles": ["Admin", "Stylist"]
}
```

**Cách fix:**
- Endpoint này chỉ dành cho Admin/Staff
- Login bằng tài khoản có quyền phù hợp
- Client không thể tạo Service/Product/Blog

---

### Lỗi 404: Not Found

**Cách fix:**
- Kiểm tra URL có `/api/` prefix không
- Ví dụ SAI: `http://localhost:8000/services`
- Ví dụ ĐÚNG: `http://localhost:8000/api/services`

---

### Lỗi 500: Server Error

**Nếu còn gặp lỗi 500:**

1. Kiểm tra Laravel logs:
```bash
tail -f storage/logs/laravel.log
```

2. Check database connection trong `.env`

3. Chạy lại migration:
```bash
php artisan migrate:fresh --seed
```

4. Clear cache:
```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

---

## 📊 BẢNG TÓM TẮT ENDPOINTS

| Endpoint | Method | Auth | Role | Description |
|----------|--------|------|------|-------------|
| `/register` | POST | ❌ | - | Đăng ký tài khoản |
| `/login` | POST | ❌ | - | Đăng nhập |
| `/logout` | POST | ✅ | All | Đăng xuất |
| `/services` | GET | ❌ | - | Xem dịch vụ |
| `/services` | POST | ✅ | Staff/Admin | Tạo dịch vụ |
| `/services/{id}` | PUT | ✅ | Staff/Admin | Cập nhật dịch vụ |
| `/services/{id}` | DELETE | ✅ | Admin | Xóa dịch vụ |
| `/products` | GET | ❌ | - | Xem sản phẩm |
| `/products` | POST | ✅ | Staff/Admin | Tạo sản phẩm |
| `/products/{id}` | PUT | ✅ | Staff/Admin | Cập nhật sản phẩm |
| `/products/{id}` | DELETE | ✅ | Admin | Xóa sản phẩm |
| `/blogs` | GET | ❌ | - | Xem tin tức |
| `/blogs` | POST | ✅ | Staff/Admin | Đăng tin |
| `/feedbacks` | GET | ❌ | - | Xem đánh giá |
| `/feedbacks` | POST | ✅ | Client | Viết đánh giá |
| `/booking` | POST | ✅ | Client | Đặt lịch |

---

## 🎯 WORKFLOW ĐỀ XUẤT

### Flow 1: Test như Client
```
1. POST /register        → Đăng ký tài khoản mới
2. POST /login           → Đăng nhập (copy token)
3. GET /services         → Xem dịch vụ có gì
4. POST /booking         → Đặt lịch (dùng token)
5. POST /feedbacks       → Đánh giá sau khi hoàn thành
6. POST /logout          → Đăng xuất
```

### Flow 2: Test như Admin
```
1. POST /login           → Login admin@zenstyle.com
2. POST /services        → Thêm dịch vụ mới
3. PUT /services/1       → Cập nhật giá dịch vụ
4. POST /products        → Thêm sản phẩm mới
5. POST /blogs           → Đăng tin tức
6. DELETE /services/3    → Xóa dịch vụ không cần
```

---

## 💾 TÀI KHOẢN TEST CÓ SẴN

```
Admin:
  Email: admin@zenstyle.com
  Password: password123
  
Stylist:
  Email: kim@zenstyle.com
  Password: password123
```

---

## 🔧 TROUBLESHOOTING NHANH

**Server không chạy?**
```bash
php artisan serve
```

**Database bị lỗi?**
```bash
php artisan migrate:fresh --seed
```

**Cache làm phiền?**
```bash
php artisan config:clear
php artisan route:clear
```

**Kiểm tra hệ thống?**
```bash
php verify_system.php
```

---

**Last Updated:** 2026-01-15  
**Status:** ✅ All Issues Fixed - Ready for Testing
