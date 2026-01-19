# 🚀 QUICK REFERENCE - ZENSTYLE SALON API

## 🔑 TÀI KHOẢN MẶC ĐỊNH

```
ADMIN:
Email: admin@zenstyle.com
Password: password123

STAFF (sau khi tạo):
Email: stylist.a@zenstyle.com
Password: password123
```

---

## ⚡ ENDPOINTS THƯỜNG DÙNG

### 📌 **Authentication**
```http
# Đăng ký
POST /api/register
{"username":"client1","email":"client1@gmail.com","password":"password123"}

# Đăng nhập
POST /api/login
{"email":"admin@zenstyle.com","password":"password123"}

# Đăng xuất
POST /api/logout
Headers: Authorization: Bearer {token}
```

### 📌 **Admin - Quản lý Users**
```http
# Danh sách users
GET /api/users

# Tạo staff
POST /api/users
{
    "name": "Stylist A",
    "username": "stylist_a",
    "email": "stylist.a@zenstyle.com",
    "password": "password123",
    "role": "Stylist",
    "phone_number": "0901234567"
}

# Khóa tài khoản
POST /api/users/3/lock

# Mở khóa
POST /api/users/3/unlock

# Xóa user
DELETE /api/users/3
```

### 📌 **Client - Đặt lịch**
```http
# Đặt lịch hẹn
POST /api/booking
{
    "staff_id": 2,
    "appointment_date": "2026-01-20 10:00:00",
    "service_ids": [1, 2]
}

# Xem lịch của mình
GET /api/my-appointments

# Hủy lịch
POST /api/appointments/1/cancel
```

### 📌 **Client - Mua hàng**
```http
# Đặt đơn hàng
POST /api/orders
{
    "products": [
        {"product_id": 1, "quantity": 2, "unit_price": 150000},
        {"product_id": 2, "quantity": 1, "unit_price": 250000}
    ]
}

# Xem đơn hàng
GET /api/orders

# Hủy đơn
POST /api/orders/1/cancel
```

### 📌 **Client - Feedback**
```http
# Gửi đánh giá (sau khi dịch vụ Completed)
POST /api/feedbacks
{
    "appointment_id": 1,
    "rating": 5,
    "comments": "Dịch vụ tuyệt vời!"
}
```

### 📌 **Staff - Quản lý Lịch hẹn**
```http
# Xem tất cả lịch hẹn
GET /api/appointments

# Cập nhật trạng thái
PUT /api/appointments/1/status
{"status": "Confirmed"}  # hoặc Completed, Cancelled
```

### 📌 **Staff - Quản lý Sản phẩm**
```http
# Thêm sản phẩm
POST /api/products
{
    "product_name": "Dầu gội XYZ",
    "price": 150000,
    "stock_quantity": 50,
    "category": "Hair Care"
}

# Sửa sản phẩm
PUT /api/products/1
{"price": 160000}

# ❌ Không thể xóa (chỉ Admin)
DELETE /api/products/1  → 403 Unauthorized
```

---

## 🎯 WORKFLOW MẪU

### ✅ **Flow 1: Khách hàng đặt lịch và feedback**
```
1. POST /api/register → Đăng ký client
2. POST /api/login → Login, lưu token
3. GET /api/services → Xem dịch vụ
4. POST /api/booking → Đặt lịch (appointment_id=1, status=Pending)
5. [STAFF] PUT /api/appointments/1/status → {"status":"Confirmed"}
6. [STAFF] PUT /api/appointments/1/status → {"status":"Completed"}
7. POST /api/feedbacks → Gửi feedback cho appointment_id=1
```

### ✅ **Flow 2: Admin quản lý nhân viên**
```
1. POST /api/login → Login admin
2. POST /api/users → Tạo tài khoản Stylist
3. GET /api/users → Kiểm tra danh sách
4. POST /api/users/3/lock → Khóa tài khoản vi phạm
5. [User 3 cố login] → 403 "Tài khoản đã bị khóa"
6. POST /api/users/3/unlock → Mở khóa lại
```

### ✅ **Flow 3: Client mua sản phẩm**
```
1. POST /api/login → Login client
2. GET /api/products → Xem catalog
3. POST /api/orders → Tạo đơn hàng
4. GET /api/orders → Kiểm tra đơn
5. POST /api/orders/1/cancel → Hủy nếu cần (trước khi Processing)
```

---

## 📊 BẢNG PHÂN QUYỀN NHANH

| Endpoint | Client | Staff | Admin |
|----------|--------|-------|-------|
| GET /api/services | ✅ | ✅ | ✅ |
| POST /api/products | ❌ | ✅ | ✅ |
| DELETE /api/products/{id} | ❌ | ❌ | ✅ |
| POST /api/booking | ✅ | ✅ | ✅ |
| GET /api/my-appointments | ✅ | ❌ | ❌ |
| GET /api/appointments | ❌ | ✅ | ✅ |
| POST /api/appointments/{id}/cancel | ✅* | ❌ | ❌ |
| PUT /api/appointments/{id}/status | ❌ | ✅ | ✅ |
| POST /api/orders | ✅ | ✅ | ✅ |
| GET /api/orders | ✅* | ❌ | ❌ |
| GET /api/orders/all | ❌ | ✅ | ✅ |
| DELETE /api/orders/{id} | ❌ | ❌ | ✅ |
| POST /api/feedbacks | ✅ | ❌ | ❌ |
| GET /api/users | ❌ | ❌ | ✅ |
| POST /api/users/{id}/lock | ❌ | ❌ | ✅ |

*Client chỉ thấy/thao tác dữ liệu của mình

---

## 🔒 HEADERS YÊU CẦU

```http
# Endpoint cần authentication
Authorization: Bearer {token}
Accept: application/json
Content-Type: application/json

# Public endpoint
Accept: application/json
```

---

## 🧪 TEST NHANH VỚI CURL

### Test Login:
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d "{\"email\":\"admin@zenstyle.com\",\"password\":\"password123\"}"
```

### Test Public View:
```bash
curl -X GET http://localhost:8000/api/services \
  -H "Accept: application/json"
```

### Test Protected Endpoint:
```bash
curl -X GET http://localhost:8000/api/my-appointments \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json"
```

---

## 🆘 LỖI THƯỜNG GẶP

### ❌ 401 Unauthenticated
**Nguyên nhân:** Thiếu token hoặc token hết hạn  
**Giải pháp:** Login lại, lấy token mới

### ❌ 403 Unauthorized
**Nguyên nhân:** User không có quyền truy cập  
**Giải pháp:** Kiểm tra role (Client/Staff/Admin)

### ❌ 422 Validation Error
**Nguyên nhân:** Thiếu field hoặc sai format  
**Giải pháp:** Đọc message lỗi, sửa request body

### ❌ 403 "Tài khoản đã bị khóa"
**Nguyên nhân:** Admin đã lock account  
**Giải pháp:** Liên hệ Admin unlock

---

## 📂 FILES QUAN TRỌNG

```
PHAN_QUYEN_HE_THONG.md           # Tài liệu chi tiết phân quyền
ROLE_BASED_SYSTEM_SUMMARY.md     # Tổng kết hệ thống
ZenStyle_Salon_RolesBased.postman_collection.json  # Postman tests
test_roles.bat                   # Test script
routes/api.php                   # Định nghĩa routes
```

---

## 🎓 TIPS

1. **Luôn gửi Accept: application/json** để nhận response dạng JSON
2. **Lưu token sau khi login** để dùng cho các request tiếp theo
3. **Kiểm tra role** trước khi test endpoint
4. **Import Postman Collection** để test nhanh hơn
5. **Đọc PHAN_QUYEN_HE_THONG.md** để hiểu đầy đủ permissions

---

**🔗 Base URL:** `http://localhost:8000/api`  
**📅 Updated:** 15/01/2026  
**✅ Status:** Production Ready
