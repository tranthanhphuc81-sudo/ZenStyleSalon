# ZenStyle Salon - API Testing Guide

## ✅ ĐÃ SỬA LỖI "Route [login] not defined"

Lỗi này xảy ra do Laravel middleware `auth:sanctum` cố redirect về route 'login' không tồn tại. 
**Đã sửa:** API giờ sẽ trả về JSON response thay vì redirect.

---

## 🧪 HƯỚNG DẪN TEST API TRONG POSTMAN

### 📌 **Quan trọng:**
- **Base URL:** `http://localhost:8000/api`
- **Tất cả endpoints đều phải có `/api/` prefix**
- **Headers bắt buộc cho mọi request:**
  ```
  Accept: application/json
  Content-Type: application/json
  ```

---

## 1️⃣ PUBLIC ENDPOINTS (Không cần login)

### 🔓 **Register (Đăng ký tài khoản mới)**
```
POST http://localhost:8000/api/register

Headers:
  Accept: application/json
  Content-Type: application/json

Body (JSON):
{
    "username": "newclient",
    "email": "newclient@example.com",
    "password": "password123",
    "phone_number": "0901234567"
}

Expected Response (201):
{
    "message": "Đăng ký thành công!",
    "access_token": "1|xxxxxxxxxxxx",
    "token_type": "Bearer",
    "user": {...}
}
```

### 🔓 **Login (Đăng nhập)**
```
POST http://localhost:8000/api/login

Headers:
  Accept: application/json
  Content-Type: application/json

Body (JSON):
{
    "email": "admin@zenstyle.com",
    "password": "password123"
}

Expected Response (200):
{
    "message": "Đăng nhập thành công admin",
    "access_token": "2|xxxxxxxxxxxx",
    "token_type": "Bearer",
    "role": "Admin"
}
```

**Tài khoản test có sẵn:**
- Admin: `admin@zenstyle.com` / `password123`
- Stylist: `kim@zenstyle.com` / `password123`

### 🔓 **Get Services (Xem danh sách dịch vụ)**
```
GET http://localhost:8000/api/services

Headers:
  Accept: application/json

Expected Response (200):
[
    {
        "id": 1,
        "service_name": "Cắt tóc nam",
        "price": "100000.00",
        "duration_minutes": 30,
        "category": "Hair Cut"
    },
    ...
]
```

### 🔓 **Get Products**
```
GET http://localhost:8000/api/products

Headers:
  Accept: application/json
```

### 🔓 **Get Blogs**
```
GET http://localhost:8000/api/blogs

Headers:
  Accept: application/json
```

### 🔓 **Get Feedbacks**
```
GET http://localhost:8000/api/feedbacks

Headers:
  Accept: application/json
```

---

## 2️⃣ PROTECTED ENDPOINTS (Cần login - Bearer Token)

**⚠️ Quan trọng:** Sau khi login thành công, copy `access_token` và thêm vào Headers:
```
Authorization: Bearer <access_token>
```

### 🔒 **Logout**
```
POST http://localhost:8000/api/logout

Headers:
  Accept: application/json
  Authorization: Bearer 2|xxxxxxxxxxxx
```

### 🔒 **Book Appointment (Client only)**
```
POST http://localhost:8000/api/booking

Headers:
  Accept: application/json
  Content-Type: application/json
  Authorization: Bearer <client_token>

Body (JSON):
{
    "staff_id": 2,
    "appointment_date": "2026-01-20 14:00:00",
    "service_ids": [1, 2]
}
```

### 🔒 **Write Feedback (Client only)**
```
POST http://localhost:8000/api/feedbacks

Headers:
  Accept: application/json
  Content-Type: application/json
  Authorization: Bearer <client_token>

Body (JSON):
{
    "appointment_id": 1,
    "rating": 5,
    "comments": "Excellent service!"
}
```

### 🔒 **Create Service (Staff/Admin only)**
```
POST http://localhost:8000/api/services

Headers:
  Accept: application/json
  Content-Type: application/json
  Authorization: Bearer <admin_token>

Body (JSON):
{
    "service_name": "Nhuộm màu thời trang",
    "price": 500000,
    "duration_minutes": 90,
    "category": "Hair Coloring"
}
```

### 🔒 **Update Service (Staff/Admin only)**
```
PUT http://localhost:8000/api/services/1

Headers:
  Accept: application/json
  Content-Type: application/json
  Authorization: Bearer <admin_token>

Body (JSON):
{
    "price": 120000
}
```

### 🔒 **Delete Service (Admin only)**
```
DELETE http://localhost:8000/api/services/1

Headers:
  Accept: application/json
  Authorization: Bearer <admin_token>
```

### 🔒 **Create Product (Staff/Admin only)**
```
POST http://localhost:8000/api/products

Headers:
  Accept: application/json
  Content-Type: application/json
  Authorization: Bearer <admin_token>

Body (JSON):
{
    "product_name": "Dầu gội Organic",
    "category": "Hair Care",
    "stock_quantity": 50,
    "unit_price": 250000
}
```

### 🔒 **Post Blog (Staff/Admin only)**
```
POST http://localhost:8000/api/blogs

Headers:
  Accept: application/json
  Content-Type: application/json
  Authorization: Bearer <admin_token>

Body (JSON):
{
    "title": "Top 5 xu hướng tóc 2026",
    "content": "Nội dung bài viết..."
}
```

---

## 🔥 COMMON ERRORS & SOLUTIONS

### ❌ 422 Unprocessable Content
**Nguyên nhân:** Validation failed (dữ liệu gửi lên sai format)
**Giải pháp:** 
- Kiểm tra Body có đúng format JSON không
- Kiểm tra các field bắt buộc đã có đủ chưa
- Response sẽ trả về chi tiết field nào bị lỗi

### ❌ 401 Unauthenticated
**Nguyên nhân:** Chưa login hoặc token sai/hết hạn
**Giải pháp:** 
- Login lại để lấy token mới
- Kiểm tra header `Authorization: Bearer <token>` có đúng không

### ❌ 403 Unauthorized
**Nguyên nhân:** Không có quyền truy cập (role sai)
**Giải pháp:** 
- Endpoint này chỉ dành cho Admin/Staff
- Login bằng tài khoản có quyền phù hợp

### ❌ 404 Not Found
**Nguyên nhân:** URL sai hoặc resource không tồn tại
**Giải pháp:** 
- Kiểm tra URL có đúng `/api/` prefix không
- Kiểm tra ID của resource có tồn tại không

---

## 📊 TESTING WORKFLOW

### Test Flow 1: Client Journey
```
1. POST /api/register        → Đăng ký tài khoản
2. POST /api/login           → Đăng nhập (lấy token)
3. GET /api/services         → Xem dịch vụ
4. POST /api/booking         → Đặt lịch (với token)
5. POST /api/feedbacks       → Đánh giá (với token)
6. POST /api/logout          → Đăng xuất
```

### Test Flow 2: Admin Journey
```
1. POST /api/login           → Login admin@zenstyle.com
2. POST /api/services        → Thêm dịch vụ mới
3. PUT /api/services/1       → Cập nhật dịch vụ
4. POST /api/products        → Thêm sản phẩm
5. POST /api/blogs           → Đăng tin tức
6. DELETE /api/services/5    → Xóa dịch vụ
```

---

## 🎯 POSTMAN COLLECTION SETUP

1. **Tạo Environment:**
   - `base_url`: `http://localhost:8000/api`
   - `admin_token`: (copy từ login response)
   - `client_token`: (copy từ login response)

2. **Set Default Headers:**
   ```
   Accept: application/json
   Content-Type: application/json
   ```

3. **Authorization:**
   - Type: Bearer Token
   - Token: `{{admin_token}}` hoặc `{{client_token}}`

---

## 🚀 NEXT STEPS

Sau khi test xong các API cơ bản, bạn có thể:
1. Test edge cases (spam booking, invalid data, etc.)
2. Tạo Postman Collection để export/share
3. Viết unit tests với PHPUnit
4. Implement frontend (React/Vue) để consume API

---

**Last Updated:** 2026-01-15
