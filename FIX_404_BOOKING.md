# 🔴 FIX LỖI 404: Route api/appointments not found

## ❌ VẤN ĐỀ BẠN GẶP

```
POST http://localhost:8000/api/appointments
Response: 404 Not Found
Message: "The route api/appointments could not be found."
```

---

## ✅ GIẢI PHÁP

### **3 LỖI CẦN SỬA:**

#### **1. URL SAI ❌**
- Bạn gọi: `/api/appointments`
- Đúng phải là: `/api/booking`

#### **2. FIELD NAME SAI ❌**
- Bạn dùng: `"services": [1, 2]`
- Đúng phải là: `"service_ids": [1, 2]`

#### **3. THIẾU TOKEN ❌**
- Endpoint này yêu cầu **authentication** (chỉ Client đã login mới đặt được)

---

## 🚀 CÁCH SỬA ĐÚNG

### **Bước 1: Login để lấy Token**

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
```

**Hoặc đăng ký Client mới:**
```
POST http://localhost:8000/api/register

Body:
{
    "username": "testclient",
    "email": "testclient@example.com",
    "password": "password123",
    "phone_number": "0901234567"
}
```

**👉 COPY `access_token` từ response**

---

### **Bước 2: Sửa URL và Body**

#### **✅ URL ĐÚNG:**
```
POST http://localhost:8000/api/booking
```
**KHÔNG PHẢI** `/api/appointments`!

#### **✅ Headers:**
```
Accept: application/json
Content-Type: application/json
Authorization: Bearer {your_token_here}
```

#### **✅ Body ĐÚNG:**
```json
{
    "staff_id": 2,
    "appointment_date": "2026-01-20 09:00:00",
    "service_ids": [1, 2]
}
```

**Chú ý:** 
- Field là `service_ids` (có chữ **_ids**)
- Không phải `services`!

---

## 📋 POSTMAN SETUP HOÀN CHỈNH

### **Request Configuration:**

**Method:** `POST`

**URL:** 
```
http://localhost:8000/api/booking
```

**Headers Tab:**
| Key | Value |
|-----|-------|
| Accept | application/json |
| Content-Type | application/json |
| Authorization | Bearer 8\|eJoDbqD... (token từ login) |

**Body Tab:**
- Select: `raw`
- Type: `JSON`
```json
{
    "staff_id": 2,
    "appointment_date": "2026-01-20 09:00:00",
    "service_ids": [1, 2]
}
```

---

## 📊 EXPECTED RESPONSE (201 Created)

```json
{
    "message": "Booking successful!",
    "data": {
        "appointment_id": 1,
        "client_id": 3,
        "staff_id": 2,
        "appointment_date": "2026-01-20 09:00:00",
        "end_time": "2026-01-20 11:30:00",
        "status": "Pending",
        "total_amount": "650000.00",
        "notes": null,
        "created_at": "2026-01-15T01:00:00.000000Z",
        "updated_at": "2026-01-15T01:00:00.000000Z"
    },
    "debug_status": 201
}
```

---

## ❌ CÁC LỖI CÓ THỂ GẶP

### **Lỗi 401: Unauthenticated**
```json
{
    "message": "Unauthenticated. Please login first."
}
```
**Nguyên nhân:** Thiếu token hoặc token sai  
**Fix:** Login lại và copy token mới vào Authorization header

---

### **Lỗi 422: Validation Failed**

#### **Thiếu service_ids:**
```json
{
    "message": "The service ids field is required.",
    "errors": {
        "service_ids": ["The service ids field is required."]
    }
}
```
**Fix:** Đổi `"services"` thành `"service_ids"`

#### **Ngày trong quá khứ:**
```json
{
    "message": "The appointment date field must be a date after now."
}
```
**Fix:** Dùng ngày trong tương lai: `"2026-01-20 09:00:00"`

#### **Staff không tồn tại:**
```json
{
    "message": "The selected staff id is invalid."
}
```
**Fix:** Dùng staff_id = 1 hoặc 2 (Admin hoặc Kim Stylist)

#### **Service không tồn tại:**
```json
{
    "message": "The selected service_ids.0 is invalid."
}
```
**Fix:** Chỉ dùng service_ids có trong database (1, 2)

---

### **Lỗi 422: Stylist bận**
```json
{
    "message": "The selected stylist is busy at this time."
}
```
**Nguyên nhân:** Đã có appointment khác trùng giờ  
**Fix:** 
1. Dùng `/api/appointments/check` để xem lịch trống
2. Chọn khung giờ khác

---

### **Lỗi 422: Quá 3 booking**
```json
{
    "message": "Limit reached: You have 3 active bookings."
}
```
**Nguyên nhân:** Client đã có 3 appointment đang pending/confirmed  
**Fix:** Hủy bớt appointment cũ hoặc đợi chúng hoàn thành

---

## 🎯 WORKFLOW ĐẶT LỊCH ĐÚNG

### **Flow 1: Đặt lịch với Client mới**

```
1. POST /api/register
   → Đăng ký tài khoản Client
   → Nhận token

2. POST /api/appointments/check?date=2026-01-20&staff_id=2
   → Check stylist có rảnh không
   → Xem busy_slots

3. POST /api/booking
   Headers: Authorization: Bearer {token}
   Body: {
       "staff_id": 2,
       "appointment_date": "2026-01-20 09:00:00",
       "service_ids": [1, 2]
   }
   → Đặt lịch thành công!
```

### **Flow 2: Đặt lịch với Client đã có**

```
1. POST /api/login
   Body: {"email": "client@test.com", "password": "password123"}
   → Login
   → Nhận token

2. POST /api/appointments/check?date=2026-01-20&staff_id=2
   → Check availability

3. POST /api/booking
   → Book appointment
```

---

## 📝 CHECKLIST TRƯỚC KHI SEND

- [ ] URL là `/api/booking` (KHÔNG PHẢI `/api/appointments`)
- [ ] Body dùng `service_ids` (KHÔNG PHẢI `services`)
- [ ] Đã login và có token
- [ ] Token đã thêm vào Authorization header
- [ ] `appointment_date` là ngày trong tương lai
- [ ] `staff_id` tồn tại (1 hoặc 2)
- [ ] `service_ids` tồn tại (1, 2)
- [ ] Headers có `Accept: application/json`

---

## 🔧 QUICK FIX

**Copy paste config này vào Postman:**

```
Method: POST
URL: http://localhost:8000/api/booking

Headers:
Authorization: Bearer {LOGIN_ĐỂ_LẤY_TOKEN_TRƯỚC}
Accept: application/json
Content-Type: application/json

Body (raw JSON):
{
    "staff_id": 2,
    "appointment_date": "2026-01-20 10:00:00",
    "service_ids": [1, 2]
}
```

---

## 🆚 SO SÁNH SAI vs ĐÚNG

| Mục | ❌ SAI | ✅ ĐÚNG |
|-----|--------|---------|
| URL | `/api/appointments` | `/api/booking` |
| Field | `"services": [1, 2]` | `"service_ids": [1, 2]` |
| Auth | Không có token | `Authorization: Bearer token...` |

---

**Status:** ✅ Fixed  
**Correct Endpoint:** `POST /api/booking`  
**Last Updated:** 2026-01-15
